---
layout: home

hero:
  name: ThinkPaginate
  text: ThinkPHP 8 分页扩展
  tagline: 让 Model::paginate() 直接输出 Layui 与 Bootstrap 6 分页结构，无需改动业务代码
  actions:
    - theme: brand
      text: 快速开始
      link: /guide/getting-started
    - theme: alt
      text: 查看配置
      link: /guide/configuration
    - theme: alt
      text: GitHub
      link: https://github.com/initearth/think-paginate

features:
  - title: 零侵入接入
    details: 通过服务重新绑定 think\Paginator，Model::paginate() 与 Paginator::make() 自动使用配置的驱动。
  - title: 强类型架构
    details: 基于 PHP 8.3 枚举与只读配置对象，统一渲染流程与 HTML 片段钩子，扩展驱动只需实现 4 个方法。
  - title: 安全与可控
    details: 所有 URL 与文本统一转义，主题和尺寸白名单校验，页码窗口自动合并无重复页码。
  - title: 开箱即用
    details: 自带默认配置与 Layui、Bootstrap 6 两套驱动，安装后无需复制配置文件即可使用。
---
