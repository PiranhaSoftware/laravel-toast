import { defineComponent, h } from "vue";
import DefaultTheme from "vitepress/theme";
import VersionSwitcherBase from "@viteplus/versions/components/version-switcher.component.vue";
import { installVersionFallback } from "@viteplus/versions/fallback";
import HeroToasts from "./components/HeroToasts.vue";
import "./style.css";

const VersionSwitcher = defineComponent({
  name: "VersionSwitcher",
  inheritAttrs: false,
  setup(_, { attrs }) {
    return () => {
      const { menu: _menu, ...rest } = attrs;
      return h(VersionSwitcherBase, rest);
    };
  },
});

export default {
  extends: DefaultTheme,
  Layout: () =>
    h(DefaultTheme.Layout, null, {
      "home-hero-image": () => h(HeroToasts),
    }),
  enhanceApp({ app, router, siteData }) {
    app.component("VersionSwitcher", VersionSwitcher);
    installVersionFallback(router, siteData);
  },
};
