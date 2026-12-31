# 工作原理

ThinkPHP 8 在 `PaginatorService` 中把 `think\Paginator` 绑定到官方 Bootstrap 驱动，并通过 `Paginator::maker()` 调用容器解析实例。本组件的 `PaginateService` 在 `register()` 阶段合并默认配置并重新绑定 `think\Paginator` 为工厂闭包。

## 驱动解析优先级

1. `paginate()` 传入的 `type`
2. `config/paginate.php` 中的 `type`
3. 默认 `layui`

因此切换驱动不需要修改业务查询代码。

## 核心组件

| 类 | 职责 |
| --- | --- |
| `PaginateService` | 合并默认配置，绑定 `think\Paginator` 工厂闭包 |
| `DriverResolver` | 将 `DriverType`、名称或自定义类名解析为 `class-string<Driver>` |
| `DriverType` | 内置驱动枚举：`Layui`、`Bootstrap6` |
| `Options` | 只读配置对象，一次性完成配置归一化 |
| `NavButton` | 导航按钮枚举，提供文本、禁用状态与目标页码 |
| `Driver` | 抽象基类，统一渲染流程、页码窗口与区间合并 |
| `Layui` / `Bootstrap6` | 实现 4 个 HTML 片段方法的具体驱动 |

## 渲染流程

```
render()
 ├─ hasPages() === false → 返回 ''
 ├─ renderLinks()
 │   ├─ 简洁模式：Previous + Next
 │   └─ 完整模式：First + Previous + renderPages() + Next + Last
 │       └─ renderPages()：pageRanges() 合并首尾页与滑动窗口，区间之间插入 renderDots()
 └─ wrap($html)
```

`DriverResolver` 使用反射校验目标必须是具体（非抽象）且继承自 `Driver` 的类，避免在运行期实例化无效驱动。`Driver` 在调用 HTML 片段钩子前统一完成转义，确保任何驱动都不会遗漏转义处理。
