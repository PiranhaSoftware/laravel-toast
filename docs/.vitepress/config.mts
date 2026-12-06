import { defineVersionedConfig } from "@viteplus/versions";

export default defineVersionedConfig({
  title: "PiranhaToast",
  description: "Extra tasty notification toasts for Laravel",
  cleanUrls: true,
  appearance: "dark",
  head: [
    ["link", { rel: "icon", type: "image/svg+xml", href: "/favicon.svg" }],
    [
      "link",
      {
        rel: "icon",
        type: "image/png",
        sizes: "32x32",
        href: "/favicon-32.png",
      },
    ],
    [
      "link",
      {
        rel: "icon",
        type: "image/png",
        sizes: "16x16",
        href: "/favicon-16.png",
      },
    ],
  ],
  versionsConfig: {
    current: "master",
    latest: "v1.0",
    sources: "src",
    archive: "archive",
    versions: {
      "v1.0": { label: "v1.0" },
    },
    versionSwitcher: false,
  },
  themeConfig: {
    logo: { light: "/logo-light.svg", dark: "/logo.svg" },
    siteTitle: false,
    footer: {
      message:
        'Released under the <a href="https://github.com/PiranhaSoftware/laravel-toast/blob/master/LICENSE.md">MIT License</a>.',
      copyright: `Copyright © 2026 George Palmer`,
    },
    socialLinks: [
      {
        icon: "github",
        link: "https://github.com/PiranhaSoftware/laravel-toast",
      },
    ],
    search: { provider: "local" },
    nav: {
      root: [
        { text: "Home", link: "/" },
        { text: "Getting Started", link: "/getting-started/install" },
        { component: "VersionSwitcher" },
      ],
    },
    sidebar: [
      {
        text: "Getting Started",
        items: [
          { text: "Install", link: "/getting-started/install" },
          { text: "Upgrade", link: "/getting-started/upgrade" },
          { text: "Render", link: "/getting-started/render" },
        ],
      },
      {
        text: "Digging Deeper",
        items: [
          { text: "Toasts", link: "/digging-deeper/toasts" },
          { text: "Icons", link: "/digging-deeper/icons" },
          { text: "Themes", link: "/digging-deeper/themes" },
          { text: "Livewire", link: "/digging-deeper/livewire" },
        ],
      },
      {
        text: "Integrations",
        items: [
          { text: "Blade Icons", link: "/integrations/blade-icons" },
          { text: "PiranhaGrid", link: "/integrations/piranha-grid" },
        ],
      },
      {
        text: "Extending",
        items: [
          { text: "Toasts", link: "/extending/toasts" },
          { text: "Themes", link: "/extending/themes" },
        ],
      },
    ],
    outline: [2, 3],
  },
});
