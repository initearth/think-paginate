import { defineConfig } from 'vitepress'

export default defineConfig({
  lang: 'zh-CN',
  title: 'ThinkPaginate',
  description: '面向 ThinkPHP 8 的分页扩展，内置 Layui 与 Bootstrap 6 分页驱动',
  base: '/think-paginate/',
  cleanUrls: true,
  lastUpdated: true,

  themeConfig: {
    nav: [
      { text: '首页', link: '/' },
      { text: '指南', link: '/guide/getting-started' },
      { text: 'API 参考', link: '/reference/api' },
    ],

    sidebar: {
      '/guide/': [
        {
          text: '指南',
          items: [
            { text: '快速开始', link: '/guide/getting-started' },
            { text: '配置说明', link: '/guide/configuration' },
            { text: '内置驱动', link: '/guide/drivers' },
            { text: '自定义驱动', link: '/guide/custom-driver' },
            { text: '工作原理', link: '/guide/architecture' },
            { text: '常见问题', link: '/guide/faq' },
          ],
        },
      ],
      '/reference/': [
        {
          text: '参考',
          items: [{ text: 'API 参考', link: '/reference/api' }],
        },
      ],
    },

    socialLinks: [
      { icon: 'github', link: 'https://github.com/initearth/think-paginate' },
    ],

    search: { provider: 'local' },

    editLink: {
      pattern: 'https://github.com/initearth/think-paginate/edit/main/docs/:path',
      text: '在 GitHub 上编辑此页',
    },

    footer: {
      message: 'MIT License',
      copyright: 'Copyright © initearth',
    },
  },
})
