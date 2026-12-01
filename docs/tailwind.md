# Tailwind

This bundle provide some templates based on the tailwindcss framework sush as :
- The `ui_banner` macro from `templates/macros/ui_banner.html.twig` which can nicely display the current server environment base on a twig global var

So to used thoses templates you must enable tailwind on your project.

## Tailwind installation steps

This bundle requires **Tailwind CSS 4** (CSS-first configuration, there is no more `tailwind.config.js`).
If you come from Tailwind 3, check the [UPGRADE-3.0.md](../UPGRADE-3.0.md) file.

- Add front packages :
```bash
yarn add tailwindcss@^4 @tailwindcss/typography@^0.5.16
yarn add --dev @tailwindcss/postcss@^4 postcss@^8.4.19 postcss-loader@^7.0.2
```
`autoprefixer` is no longer needed, Tailwind 4 handles vendor prefixes itself.

- Add the following file `postcss.config.js` at the root of your project
```js
module.exports = {
  plugins: {
    '@tailwindcss/postcss': {},
  }
};
```

- Add the following file `assets/admin/styles/tailwind.css` (plain CSS, **not** SCSS: Tailwind 4 must not be processed through Sass)
```css
/* Theme only, no preflight to avoid conflicts with Bootstrap / Sonata (replaces the v3 `preflight: false`) */
@import "tailwindcss/theme.css" layer(theme) source(none);

/* Smartbooster components (`.sb-tailwind`, `.sb-documentation`, `.sb-history-comment`...) based on `@apply`, it uses the theme, plugins and colors defined below */
@import "../../../vendor/smartbooster/sonata-bundle/assets/styles/sb-tailwind.css";

/* Templates scanned by Tailwind, paths are relative to this file (replaces the v3 `content`) */
@source "../../../templates";
@source "../../../vendor/smartbooster/sonata-bundle/templates";

@plugin "@tailwindcss/typography";

/* Custom colors based on the CSS variables defined below */
@theme inline {
  --color-primary-transparent: var(--primary-transparent);
  --color-primary-lighter: var(--primary-lighter);
  --color-primary-light: var(--primary-light);
  --color-primary: var(--primary-default);
  --color-primary-dark: var(--primary-dark);
  --color-primary-darker: var(--primary-darker);

  --color-neutral-transparent: var(--neutral-transparent);
  --color-neutral-lighter: var(--neutral-lighter);
  --color-neutral-light: var(--neutral-light);
  --color-neutral: var(--neutral-default);
  --color-neutral-dark: var(--neutral-dark);
  --color-neutral-darker: var(--neutral-darker);

  --color-success-light: var(--success-light-color);
  --color-success: var(--success-color);
  --color-success-dark: var(--success-dark-color);

  --color-warning-light: var(--warning-light-color);
  --color-warning: var(--warning-color);
  --color-warning-dark: var(--warning-dark-color);

  --color-danger-light: var(--danger-light-color);
  --color-danger: var(--danger-color);
  --color-danger-dark: var(--danger-dark-color);

  --color-info-light: var(--info-light-color);
  --color-info: var(--info-color);
  --color-info-dark: var(--info-dark-color);
}

/* Classes built dynamically in the bundle templates such as macros/badge.html.twig (replaces the v3 `safelist`) */
@source inline("bg-{primary,neutral}-{transparent,lighter,light,dark,darker}");
@source inline("bg-{success,warning,danger,info}{,-light,-dark}");

/* Scope every utility under `.sb-tailwind` (replaces the v3 `important: '.sb-tailwind'`) */
.sb-tailwind {
  @tailwind utilities;
}

/* color palette from custom UI chart with customer prefix */
/* https://tailwindcss.com/docs/colors */
:root {
  --primary-transparent: var(--color-blue-50);
  --primary-lighter: var(--color-blue-200);
  --primary-light: var(--color-blue-300);
  --primary-default: var(--color-blue-600);
  --primary-dark: var(--color-blue-700);
  --primary-darker: var(--color-blue-900);

  /* Neutral color used for borders, shadows, contrasts ... */
  --neutral-transparent: var(--color-neutral-50);
  --neutral-lighter: var(--color-neutral-300);
  --neutral-light: var(--color-neutral-500);
  --neutral-default: var(--color-neutral-700);
  --neutral-dark: var(--color-neutral-800);
  --neutral-darker: var(--color-neutral-900);

  /* Alert, callout, card */
  --success-color: var(--color-green-500);
  --success-light-color: var(--color-green-300);
  --success-dark-color: var(--color-green-700);
  --warning-color: var(--color-yellow-500);
  --warning-light-color: var(--color-yellow-300);
  --warning-dark-color: var(--color-yellow-700);
  --danger-color: var(--color-red-600);
  --danger-light-color: var(--color-red-300);
  --danger-dark-color: var(--color-red-700);
  --info-color: var(--color-blue-500);
  --info-light-color: var(--color-blue-400);
  --info-dark-color: var(--color-blue-700);

  /* semantic color variables for this project */
  /* Button */
  --primary-background-color: var(--primary-default);
  --primary-hover-background-color: var(--primary-dark);
}
```

- Add the following lines to your `webpack.config.js`
```js
Encore
  // Existing content ...

  // Tailwind entry, automatically loaded by the bundle layouts (build/admin/tailwind.css) after build/admin/main.css
  .addStyleEntry('admin/tailwind', './assets/admin/styles/tailwind.css')

  // Enable postcss for Tailwind
  .enablePostCssLoader((options) => {
    options.postcssOptions = {
      config: './postcss.config.js'
    }
  })
```

- The `standard_layout.html.twig` and `empty_layout.html.twig` of the bundle load `build/admin/tailwind.css` right after `build/admin/main.css` (so after your Bootstrap / Sonata styles), nothing to add in your layouts. The entry must be named `admin/tailwind` as shown above.

- The bundle `assets/styles/sb-tailwind.css` file uses `@apply` (`prose`, `text-info`...). It must be **imported from your `tailwind.css`** as shown above, never loaded on its own nor from Sass, so `@apply` can see your Tailwind theme.

- Remove the old `tailwind.config.js`, the `@tailwind base/components/utilities` directives and the `_tailwind_base.scss` file from your `admin/main.scss`.

## How to enable the ui_banner

To display the ui_banner add the following global var to your `config/packages/twig.yaml` config.

```yaml
twig:
    globals:
        smart_server_environment: '%env(default::ENVIRONMENT)%'
```

And define the `ENVIRONMENT` value in your .env according to your server environment.
