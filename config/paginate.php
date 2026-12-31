<?php

declare(strict_types=1);

/**
 * 分页默认配置。
 * 应用 config/paginate.php 只需填写需要覆盖的键，会自动与此处合并。
 * url_formatter 为回调，只能在查询时通过 paginate(['url_formatter' => ...]) 传入，不要写入配置文件。
 */
return [
    /**
     * 分页驱动：layui 或 bootstrap6，也可填写自定义驱动完整类名（须继承 Driver）。
     * 查询时可通过 paginate(['type' => 'bootstrap6']) 临时覆盖。
     */
    'type' => 'layui',

    /** 上一页按钮文本，false / null / '' 表示隐藏 */
    'prev_text' => '上一页',

    /** 下一页按钮文本，false / null / '' 表示隐藏 */
    'next_text' => '下一页',

    /** 首页按钮文本，null 表示不显示 */
    'first_text' => null,

    /** 尾页按钮文本，null 表示不显示 */
    'last_text' => null,

    /** 页码省略号文本 */
    'dots_text' => '…',

    /** 当前页左右两侧各显示的连续页码数（至少为 1） */
    'side' => 3,

    /** Layui 主题，对应 layui-laypage-{theme}，非法值回退为 default */
    'theme' => 'default',

    /** Layui 是否显示总记录数，简洁分页模式下自动忽略 */
    'show_total' => false,

    /** Bootstrap 6 分页尺寸：''、sm 或 lg，非法值忽略 */
    'size' => '',
];
