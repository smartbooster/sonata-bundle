UPGRADE FROM 2.X to 3.0
===================

## BC Break

This section list all the changes that are considered BC Break and will node code adjustment from upgrading to version 3 (not released yet).

### Requirements
- The `MYSQL_ADDON_VERSION` env variable (and the `mysql_addon_version` parameter) is no longer supported, define `MYSQL_VERSION` instead (it was only a fallback used when `MYSQL_VERSION` was not set)
- Minimum PHP version is now **8.4** (it was 8.1)
- Minimum Symfony version is now **7.4** (it was 5.4 / 6.4), upgrade your application to Symfony 7.4 before updating the bundle
- Minimum versions of the following packages are raised, upgrade them in your application before updating the bundle:
  - `sonata-project/intl-bundle` `^3.0` (it was `^2.12 || ^3.0`)
  - `symfony/webpack-encore-bundle` `^2.0` (it was `^1.15 || ^2.0`)
  - `vich/uploader-bundle` `^2.3` (it was `^1.19 || ^2.3`)
  - `yokai/enum-bundle` `^5.0` (it was `^4.1 || ^5.0`)
- If you override `SmartSonataExtension`, its `load()` and `prepend()` methods now have a `void` return type
- Doctrine ORM 2 is no longer supported, `doctrine/orm` `^3.0` and `doctrine/dbal` `^4.0` are required

### Entity

- The `batch_log` table has no more entity, generate a migration to drop it if you don't use it anymore
- Remove `Smart\SonataBundle\Entity\Log\BatchLog`, use `Smart\CoreBundle\Entity\ProcessTrait` and `Smart\CoreBundle\Entity\ProcessInterface` instead
- Remove `Smart\SonataBundle\Entity\Log\HistorizableInterface`, use `Smart\CoreBundle\Entity\Log\HistorizableInterface` instead
- Remove `Smart\SonataBundle\Entity\Log\HistorizableTrait`, use `Smart\CoreBundle\Entity\Log\HistorizableTrait` instead

### Logger

- Remove `Smart\SonataBundle\Logger\BatchLogger`, use `Smart\CoreBundle\Monitor\ProcessMonitor` instead
- Remove `Smart\SonataBundle\Logger\HistoryLogger`, use `Smart\CoreBundle\Logger\HistoryLogger` instead

### Security

- `SmartUserInterface` now extends `Smart\CoreBundle\Entity\MailableInterface` and `Smart\CoreBundle\Entity\User\UserProfileInterface` so your User entity needs to define their methods (`getProfile(): string` for `UserProfileInterface`, which also implies `\Stringable`)
  - `getProfile()` is stored by the `HistoryLogger` and displayed in the history block as `('label.' ~ profile)|trans` (`admin` domain): return the name of the entity (e.g. `'user'`, `'administrator'`) and make sure the `label.<name>` translation exists in your project, create it otherwise

### Templates

- Remove `timeline_history_field.html.twig`, use `show_history_field.html.twig` instead

### Front / Tailwind

The bundle now requires **Tailwind CSS 4** (it was Tailwind 3). Tailwind 4 has a CSS-first configuration, and `@apply` only works in CSS files processed with your Tailwind theme (not in Sass files).

- Follow the new [Tailwind installation steps](docs/tailwind.md): upgrade `tailwindcss` to `^4`, add `@tailwindcss/postcss`, remove `autoprefixer`
- Remove `tailwind.config.js` and move its content into a plain CSS file (`@theme`, `@plugin`, `@source`)
  - `content` becomes `@source`
  - `safelist` becomes `@source inline(...)`
  - `important: '.sb-tailwind'` becomes `.sb-tailwind { @tailwind utilities; }`
  - `corePlugins.preflight: false` becomes importing only `tailwindcss/theme.css`
- In your `postcss.config.js` replace the `tailwindcss` and `autoprefixer` plugins by `@tailwindcss/postcss`
- Replace `theme(colors.blue.600)` by `var(--color-blue-600)` and remove `@tailwind base|components|utilities` from your SCSS
- The Tailwind styles (`.sb-tailwind`, `.sb-documentation`, `.sb-history-comment`, `.container-*`) moved from the SCSS files `_tailwind.scss` / `_documentation.scss` to `assets/styles/sb-tailwind.css` (plain CSS, still based on `@apply`). Tailwind 4 needs it to be processed with your theme, so import it from your `tailwind.css`: `@import "../../../vendor/smartbooster/sonata-bundle/assets/styles/sb-tailwind.css";`
- Templates now use the Tailwind 4 utilities names: `shadow` => `shadow-sm`, `rounded` => `rounded-sm`, `!text-xs` => `text-xs!`. Check your own overrides of those templates
- Check the official [Tailwind 4 upgrade guide](https://tailwindcss.com/docs/upgrade-guide) for the classes used in your own templates (the `npx @tailwindcss/upgrade` tool can help)
- Declare the `admin/tailwind` webpack entry (`.addStyleEntry('admin/tailwind', './assets/admin/styles/tailwind.css')`), `standard_layout.html.twig` and `empty_layout.html.twig` now load `build/admin/tailwind.css` after `build/admin/main.css`, otherwise this file results in a 404 (see [docs/tailwind.md](docs/tailwind.md))
- Check the workarounds you added for Tailwind 3 in your templates, some are no longer needed and can break the rendering with Tailwind 4. Example: with `preflight: false` the `divide-*` utilities did not set any border style, so `border-solid` was added on the children, but Tailwind 4 sets it by itself and `divide-*` now targets `:not(:last-child)` (instead of every child but the first one): a remaining `border-solid` displays a black border (default `medium` width) on the last child
- Tailwind 4 scans your project, in watch mode the files generated in `public/build` can trigger an infinite rebuild loop: ignore them in your `webpack.config.js`
  ```js
  config.watchOptions = { ...config.watchOptions, ignored: ['**/node_modules/**', '**/public/build/**', '**/var/**', '**/.git/**'] };
  ```
- `@tailwindcss/postcss` is applied to every Sass entry of your Encore config (including the front / pdf ones), check that they still compile
- Replace the `theme(colors.x.y)` of your own variables by `var(--color-x-y)` and remove your `_tailwind_base.scss` import (see above)
