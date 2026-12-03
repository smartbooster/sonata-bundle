CHANGELOG
===================
## v3.0.0 - (2026-12-01)
### Changed
- Upgrade PHPUnit from 11.5 to **12.2** (`@dataProvider` annotations replaced by `#[DataProvider]` attributes in tests)
- Test `config/packages/doctrine.yaml` made compliant with Doctrine ORM 3 (removed `auto_generate_proxy_classes` and the `when@test` DBAL `use_savepoints` config)
- `LastLoginProcessor` now type-hints `Doctrine\ORM\EntityManagerInterface` instead of `Doctrine\ORM\EntityManager`
- Remove the legacy Doctrine / Validator docblock annotations (`@ORM`, `@Assert`, `@SmartAssert`) from `Parameter`, `UserTrait` and `PasswordSafeableTrait`, only PHP attributes are kept
- CI no longer restricts the Doctrine ORM version dynamically (`orm` matrix removed), `composer.json` already requires `doctrine/orm` `^3.0`
- Apply Rector `withPhpSets()` (PHP 8.4) on `config`, `public`, `src` and `tests` : constructor property promotion with `readonly` (`ActionExtension`, `EncodePasswordExtension`, `ParameterAdmin`, `ParameterLoadCommand`, `AbstractSecurityController`, `UserProcessor`, `ParameterLoader`, `BaseMailer`, ...), typed class constants (`const int`), arrow functions / first-class callables, short array syntax, non-capturing `catch`, `Parameter` now implements `\Stringable`
- Add `rector/rector` `^2.9` as a dev dependency and a `rector.php` config
- Enable Rector `withComposerBased(doctrine, phpunit, symfony)` : `ParameterLoadCommand` now uses the `#[AsCommand]` attribute (name, description and help) and returns `Command::SUCCESS`, `SecuritySubscriber` now uses `#[AsEventListener]` instead of `EventSubscriberInterface`, `FormatExtension` and `HistoryExtension` now use `#[AsTwigFunction]` instead of extending `AbstractExtension` (their services are now `autoconfigure: true` instead of manually tagged), `Configuration` drops the extra parentheses around `new TreeBuilder(...)` (PHP 8.4), tests call `ContainerBuilder::compile(true)`
- `SmartSonataExtension::load()` and `prepend()` now declare a `void` return type
- Add `symfony/dependency-injection` and `symfony/config` `^7.4` as explicit requirements in `composer.json`

### Deprecated
- `Admin\AbstractAdmin::get()` now triggers an `E_USER_DEPRECATED`, inject your services via the constructor instead (removal planned in 4.0)

### BC BREAK
- `Security\SmartUserInterface` now extends `Smart\CoreBundle\Entity\MailableInterface` and `Smart\CoreBundle\Entity\User\UserProfileInterface`, your User entity must implement their methods, see [UPGRADE-3.0.md](UPGRADE-3.0.md#security)
- Minimum PHP version raised from 8.1 to **8.4**
- Minimum Symfony version raised from 5.4 / 6.4 to **7.4**, `composer.json` now requires `^7.4` for every `symfony/*` package
- Remove deprecated history and batch elements, see [UPGRADE-3.0.md](UPGRADE-3.0.md#entity)
  - `Entity\Log\BatchLog`, `Admin\BatchLogAdmin`, `Repository\Log\BatchLogRepository` and `Logger\BatchLogger`, use `Smart\CoreBundle\Entity\ProcessTrait` / `ProcessInterface` and `Smart\CoreBundle\Monitor\ProcessMonitor` instead
  - `Entity\Log\HistorizableInterface`, `Entity\Log\HistorizableTrait` and `Logger\HistoryLogger`, use the `Smart\CoreBundle` equivalents instead
  - `templates/admin/base_field/timeline_history_field.html.twig` and `templates/admin/parameter_admin/timeline_history_field.html.twig`, use `show_history_field.html.twig` instead
- Dropped compatibility with older dependencies versions, see [UPGRADE-3.0.md](UPGRADE-3.0.md#requirements)
  - `sonata-project/intl-bundle` `^3.0` (was `^2.12 || ^3.0`)
  - `symfony/webpack-encore-bundle` `^2.0` (was `^1.15 || ^2.0`)
  - `vich/uploader-bundle` `^2.3` (was `^1.19 || ^2.3`)
  - `yokai/enum-bundle` `^5.0` (was `^4.1 || ^5.0`)
- The `batch_log` table has no more entity (`BatchLog` removed), generate a migration to drop it if you don't use it anymore, see [UPGRADE-3.0.md](UPGRADE-3.0.md#entity)
- Doctrine ORM 2 is no longer supported, `composer.json` now requires `doctrine/orm` `^3.0` and `doctrine/dbal` `^4.0`
- The `MYSQL_ADDON_VERSION` env variable (and the `mysql_addon_version` parameter) is no longer supported by the `HealthCheckController`, use `MYSQL_VERSION` instead, see [UPGRADE-3.0.md](UPGRADE-3.0.md#requirements)
- Upgrade from Tailwind CSS 3 to **Tailwind CSS 4**, see [UPGRADE-3.0.md](UPGRADE-3.0.md#front--tailwind) and [docs/tailwind.md](docs/tailwind.md)
  - `assets/styles/_tailwind.scss` and the `.sb-documentation` part of `_documentation.scss` moved to `assets/styles/sb-tailwind.css`, to be imported from your `tailwind.css`
  - Tailwind utilities renamed in templates (`shadow-sm`, `rounded-sm`, `text-xs!`, `lg:block!`, ...)
  - `standard_layout.html.twig` and `empty_layout.html.twig` now load `build/admin/tailwind.css` after `build/admin/main.css`, declare the `admin/tailwind` Encore entry (`.addStyleEntry('admin/tailwind', './assets/admin/styles/tailwind.css')`) otherwise it results in a 404

## v2.14.0 - (2026-10-16)
### Changed
- `HealthCheckController::getJsVulnerabilities` switch front package manager to audit javacscript CVE from yarn to npm.

## v2.13.0 - (2026-09-23)
### Added
- `smart_sonata.documentation` config
  - `process_twig` option to disable Twig processing in documentation Markdown files (default: true)
  - `markdown_template` option to override the template used to render Markdown documentation (default: `@SmartSonata/admin/documentation/markdown.html.twig`)
- Add mermaid to documentation template

### Changed
- `DocumentationController` extract `renderEmailView` and `renderDocumentationView` methods + make properties `protected` instead of `private` to ease overriding

## v2.12.3 - (2026-09-18)
### Fixed
- `templates/standard_layout.html.twig` Add missing `integrity`/`crossorigin` attributes on the Iconify CDN script to fix CWE-345 / CWE-693

## v2.12.2 - (2026-08-05)
### BC BREAK
- The login form now submits a CSRF token. You must enable `enable_csrf: true` on the `form_login` of the admin firewall in your `security.yaml` config, otherwise authentication will fail.

### Fixed
- `templates/security/login.html.twig` Add missing CSRF token on login form to fix CWE-352
- `templates/empty_layout.html.twig` Add missing `integrity`/`crossorigin` attributes on the Iconify CDN script to fix CWE-345
- `templates/admin/documentation/markdown.html.twig` Pin `marked` CDN script to a fixed version and add `integrity`/`crossorigin` attributes to fix CWE-345

## v2.12.1 - (2026-05-19)
### Removed
- Removed redundant Composer dependencies duplicated from `smartbooster/core-bundle`

### Fixed
- Fixed `SmartSonataExtension::load` `$configs` parameter type hint to `array<array<mixed>>` to comply with `ExtensionInterface::load` signature

## v2.12.0 - (2026-04-15)
### Added
- Allow orm v3
- Add composer require dev `symfony/var-exporter` to fix orm v3 qualimetry
- Add orm v2.19 like new `smartbooster/core-bundle` minimum orm version and v3 matrix to github actions

### Changed
- `HealthCheckController` Use `MYSQL_VERSION` or `MYSQL_ADDON_VERSION` env variable for mysql version

### Fixed
- `SecuritySubscriber` Use `$event->getRequest()->query->get()` instead of `$event->getRequest()->get(` to remove deprecated method

## v2.11.0 - (2026-02-25)
### Added
- Allow Symfony 7.4

## v2.10.1 - (2026-02-05)
### Fixed
- `HealthCheckController` Use minor version for status comparison instead of patch version + add missing target _blank in template
- `main.scss` direct node_modules import path mention for bootstrap-sass
### Added
- `.php-cs-fixer.dist.php` config + phpstan lvl 8, 9, 10 ignoreErrors to review

## v2.10.0 - (2025-12-22)
### Added
- `HealthCheckController` to check used versions on the project and if there are any CVE.

## v2.9.1 - (2025-07-29)
### Added
- `show_history_field.html.twig` add support for HTML rendering in history titles

### Fixed
- `confid/doctrine.yaml` add config to fix `LogicException: This bundle relies on savepoints for nested database transactions. You need to enable "use_savepoints" on the Doctrine DBAL config for connection "default".`

## v2.9.0 - (2025-07-28)
### Added
- `composer.json` Allow sentry/sentry-symfony ^5.1 for PHP 8.4 support

## v2.8.1 - (2024-09-24)
### Added
- `list_api_call_route_url.html.twig` template to reduce the size of the url on `AbstractApiCallAdmin`

### Fixed
- `show_history_field.html.twig` fix error "Impossible to access an attribute ("f") on a string variable ("label.empty")." on display empty collections history

## v2.8.0 - (2024-09-02)
### Removed
- Dropped support on `Parameter::historyLegacy` and also remove it from the `ParameterAdmin`

## v2.7.0 - (2024-08-28)
### Added
- `docs/tailwind.md` documentation
- `AbstractAdmin::getHistoryConfig` new method to impact on show_history_field rendering
- `show_history_field.html.twig` Add `render_diff` and `render_diff_label` block to ease template override
- Add common translations used on ApiCallAdmin and CronAdmin + history.context.sso

### Changed
- `show_history_field.html.twig` Adjust the template to translate when history config fields has the enum_prefix_label option
- `docs/mailer.md` update documentation on doc route import, documentation_help block, MailableInterface use and how to extend the BaseMailer

### Fixed
- `_documentation.scss` Fix tailwind sb-documentation style : max-width + table and image max-width/transform
- `BaseMailer::setRecipientToEmail` recipients reset for successive calls on the send method

## v2.6.0 - (2024-07-11)
### Added
- add vich_uploader translations
- add sonata templates for logo and vich download file
- `sonata_helper.html.twig` macro to centralize crud action rendering

## v2.5.0 - (2024-06-25)
### Added
- `show_history_field.html.twig` based on tailwind class + Twig `HistoryExtension` required to autocomplete some data of the history rows 
- `HistoryExtension` to automaticaly add the mentioned above template on the show view of every entity that implement the `Smart\CoreBundle\Entity\HistoryInterface`
- iconify cdn to use **iconify-icon Web Component** in `standard_layout.html.twig` and `empty_layout.html.twig `
- Twig `FormatExtension` to detect data type base on string value
- `templates/macros/badge.html.twig` to use in tailwind block
- `AbstractAdmin::showHistoryTemplate` property to ease the override of the show_history_template.html.twig per admin 

### Changed
- **BC Break** `SendAccountCreationEmailTrait::sendAccountCreationEmailAction` the user subject is now entirely passed to the `BaseMailer` to log the email sent in
his history.
  - You must add the `MailableInterface` to your User entity for `BaseMailer::setRecipientToEmail` to work properly
- `BaseMailer::setRecipientToEmail` advanced scenario to init the **to**, **cc** and **bcc** of the email based on the recipient type
- **BC Break** `AbstractApiCallAdmin` and `AbstractCronAdmin` now use **messages** for `choice_translation_domain` for their **type** properties
  - You must move your cron.my_command.label translations on the **messages.%lang%.%format%** file instead of using the **admin.%lang%.%format%** 
- `api_call_status.html.twig` now display null status code as "Ongoing" placeholder text
- `Parameter` entity now use `HistorizableInterface` from core-bundle
  - Impact on `ParameterAdmin` : HistoryLogger DI removed + all previous log mention removed  
  - No more need to declare the `list_value.html.twig` and `timeline_history_field.html.twig` on the project as they are handle by the Sonata-Bundle
  - **BC Break** database migration require to keep old history legacy :
  ```php
  <?php
  
  declare(strict_types=1);
  
  namespace DoctrineMigrations;
  
  use Doctrine\DBAL\Schema\Schema;
  use Doctrine\Migrations\AbstractMigration;
  
  final class Version20240619081425 extends AbstractMigration
  {
      public function getDescription(): string
      {
          return "Rename history field to historyLegacy for conversion and add new history field which is saved from the core-bundle";
      }
  
      public function up(Schema $schema): void
      {
          $this->addSql('ALTER TABLE smart_parameter CHANGE history history_legacy JSON DEFAULT NULL');
          $this->addSql('ALTER TABLE smart_parameter ADD history JSON DEFAULT NULL');
      }
  
      public function down(Schema $schema): void
      {
          $this->addSql('ALTER TABLE smart_parameter DROP history');
          $this->addSql('ALTER TABLE smart_parameter CHANGE history_legacy history JSON DEFAULT NULL');
      }
  }
  ```

### Flag as deprecated

In anticipation for the v3.0.0 (cf. [UPGRADE-3.0.md](UPGRADE-3.0.md)) we mark the following classes as deprecated :

- `Smart\SonataBundle\Entity\Log\BatchLog`
- `Smart\SonataBundle\Entity\Log\HistorizableInterface`
- `Smart\SonataBundle\Entity\Log\HistorizableTrait`
- `Smart\SonataBundle\Logger\BatchLogger`
- `Smart\SonataBundle\Logger\HistoryLogger`
- `templates\admin\base_field\timeline_history_field.html.twig`

## v2.4.0 - (2024-06-12)
### Added
- `DocumentationController::renderMarkdown` action to render markdown documentation files stored in the **/documentation** directory
  - `RouteLoader` + `RouteCompilerPass` to auto generate routing for each markdown files
  - `markdown.html.twig` template to render the markdown content as html
- `_documentation.scss` **.sb-documentation** class based on **@tailwindcss/typography** plugin
- `_tailwind.scss` dedicated smartbooster tailwind override or missing class from unalign tailwind version 

### Changed
- `services.yaml` reorder services declaration by alphabetical namespace subject

### Fixed
- `DocumentationController::email` use twig injected service to render the response content so no extra controller extending DocumentationController is
needed.
- `standard_layout.html.twig` add missing extra padding on **sonata_page_content_header** when there is an env_banner

### Removed
- `/config/routing.yaml` deleted in favor of route being available through the `RouteLoader` (so when updating to this version you no longer need to
import it)

## v2.3.0 - (2024-06-10)
### Added
- `AbstractApiCallAdmin::getOriginChoices` for api call origin filter
- `ui_banner.html.twig` macro to prompt a tailwind banner for usefull info (current environment, ...)
- `empty_layout.html.twig` add `ui_banner` on the **sonata_wrapper** block to show current server environment
- `standard_layout.html.twig` add `ui_banner` on the **sonata_header_noscript_warning** block to show current server environment
  - to unlock it add the following to your `twig.globals` config : `smart_server_environment: '%env(default::ENVIRONMENT)%'`
- `admin.en.xlf` add missing english translations
- `RestartApiCallTrait` controller action to recall already monitored api call
  - Dedicated `restart_api_call.html.twig` action template with special `ROLE_MONITORING_RESTART_API_CALL` role check
  - Dedicated admin.extension.action_restart_api_call sonata extension
- `AbstractApiCallAdmin` add `restartedAt` date show view + refresh icon on list to check which api has been recalled

## v2.2.0 - (2024-06-04)
### Changed
- `AbstractAdmin::__construct` params are now all optionnal as we must configure it through tags from what's ask on the next v5 of Sonata Admin
- Update minimal smartbooster/core-bundle requirements to have ProcessMonitor and ApiCallMonitor services

### Added
- Sonata abstract monitoring admin for CRON and ApiCall 
- Sonata admin template for generic fields :
  - `list_nl2br.html.twig`
  - `show_json.html.twig`
  - `show_process_logs.html.twig`
  - `process_status.html.twig`
  - `api_call_status_code.html.twig`

### Fixed
- `ParameterAdmin` fix remove useless translations options on the type enum field

### Removed
- Remove allowing version `^3.3` for `yokai/enum-bundle` bundle because `ParameterTypeEnum` extends `TranslatedEnum` and this is not present in version `^3.3`

## v2.1.1 - (2024-03-28)

### Added
- Add annotations for orm mapping in addition to attributes to be compatible with both implementation

### Fixed
- `BatchLog::date` type to `DATETIME_MUTABLE` (type error introduce in update v2.0.0)
- `UserTrait::lastLogin` type to `DATETIME_MUTABLE` (type error introduce in update v2.0.0)

## v2.1.0 - (2024-03-17)

### Uprade guide

**The upgrade to this version needs some extra steps from your part to work properly. Please do the following :**
- Run a doctrine migration for the new properties added to the Smart Parameter Entity if you use them.
- Also add the following templates on your project if you use our ParameterAdmin
```twig
{# templates/admin/parameter_admin/list_value.html.twig #}
{% extends '@SonataAdmin/CRUD/base_list_field.html.twig' %}
{% block field %}
    {% include '@SmartSonata/admin/parameter_admin/render_value.html.twig' %}
{% endblock %}

{# templates/admin/parameter_admin/timeline_history_field.html.twig #}
{% extends '@SmartSonata/admin/base_field/timeline_history_field.html.twig' %}
{% block render_value %}
    {% include '@SmartSonata/admin/parameter_admin/render_value.html.twig' %}
{% endblock %}
```
- Once this is done, the ParameterAmin should work back as before. Update your smart_sonata.parameters types if you need to and you are good to go.

_Now back to what have changes on this version ..._

### Added
- `ParameterInterface` for a better following on Parameter method and type evolution
  - It extends the `HistorizableInterface` which add the history field to the entity
  - So when upgrading to this version make sure to run a doctrine migration to have your updated values properly logged.
- `ParameterInterface::type` Parameter can now have a type (text by default) which impact the validation and the return type of the getValue
- `ParameterInterface::getArrayValue` for list values and email chain, this method return the value as a proper array type
- `ParameterInterface::regex` used for value validation for text and list parameter type
- Add `yokai/enum-bundle` composer requirement for the ParameterTypeEnum

### Changed
- `ParameterProvider::getValue` now handle every new type added to the `ParameterInterface`
- `ParameterAdmin` impact of new type and regex property added to the `ParameterInterface`
  - Changes made to the parameter value are now logged in the history of the Parameter
  - The help field is now visible on the show/form only if it's not null

## v2.0.1 - (2024-02-22)
### Fixed
- Fix clear cache error on `EmailProvider` locale -> can be nullable and check `$requestStack->getCurrentRequest()` is not null.

## v2.0.0 - (2024-02-19)
### Added
- **Add Symfony v6.4 support**
- Default `nelmio_alice` locale config to **fr_FR**
- `SmartAdminInterface` which is used on AdminCompilerPass to add the required extra services
- Missing admin and security trad added 

### Removed
- **Drop Symfony v4 support**
- Remove `doctrine/annotations` as we now use PHP8 attributes to define ORM properties
- User roles aren't stored in database anymore, each entity with UserInterface must just define the getRoles function

### Changed
- Use `Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface` service instead of `Symfony\Component\Security\Core\Encoder\UserPasswordEncoderInterface` to be compatible with
SF 6
- Reformat all the entity annotations with PHP8 attributes
- `AbstractAdmin::setTokenManager` is now preset by the new `AdminCompilerPass` (as the services.yaml abstract: true old way don't work properly with
SF 6 and the latest Sonata version)
- The `AbstractAdmin::get` function has been flagged as @deprecated and will be remove next major (instead inject service via construct DI)

### Fixed
- Fix auto margin of the login-box using display flex
 
## v1.5.1 - (2024-01-08)

### Changes

- Use namespace after use core bundle in `PasswordSafeableTrait.php`
- Use bundle `smartbooster/standard-bundle`, changes in :
  - /bin
  - Add configs
  - Deletes make files
  - Add Kernel
  - Add .gitignore content
  - Changes require dev
  - Changes config of phpcs, phpstan and phpunit
  - Comment base test because it doesn't work with the new `smartbooster/standard-bundle` implementation
- Fix some style because of the new `smartbooster/standard-bundle` implementation
- Change action phpunit and qa order and use make, delete cache steps
- Add install.mk instead of use command in Makefile
- Delete codecov scan sending

## v1.5.0 - (2024-01-04)

### Changes

- Stop support for php 7.4
- Add `smartbooster/core-bundle` bundle
- Remove `IniOverrideConfig.php` to use `smartbooster/core-bundle`
- Remove `IsPasswordSafe` validator to use `smartbooster/core-bundle`
- Remove `AbstractFixtures.php` validator to use `smartbooster/core-bundle`
- Remove php 7.4 matrix on action because it can't use `smartbooster/core-bundle` on php 7.4. Matrix implementation stay for future dev
- Change php version on composer for run with >= 8.1

## v1.4.9 - (2024-01-04)

### Changes

- Remove implement `\Serializable` in User
- Add magic method `__serialize` and `__unserialize` instead of `\Serializable` method
- Add class variable of `$databaseTool` and `$client` in `AbstractWebTestCase`
- Add `unset($this->databaseTool);` in `tearDown()` in `AbstractWebTestCase`
- Call controller method with `::` not `:` in routing config
- Add return types
- Change `ROLE_PREVIOUS_ADMIN` to `IS_IMPERSONATOR`
- `Configuration::getConfigTreeBuilder` must return type `TreeBuilder`
- Add `Symfony\Component\DependencyInjection\ContainerInterface` in service because use symfony service is deprecated
- Set token storage by injection in `AbstractAdmin`
- User must implement `PasswordAuthenticatedUserInterface`. Add implementation in `SmartUserInterface`
- Add missing method and update method in `UserTrait`
- Set dummy password by default in `UserProcessor`
- Add `symfony/property-info` into composer to fix compatibility issue
- Add `symfony/expression-language` into composer to fix compatibility issue
- Add `symfony/security-core` into composer to fix missing service `@security.user_password_encoder.generic`
- Remove `scrutinizer.yml` because we don't use it

## v1.4.8 - (2023-08-09)

### Added

- Service `IniOverrideConfig` for override php memory limit. If application use it, the env variable `PLATFORM_BATCH_MEMORY` must be set. ex : `PLATFORM_BATCH_MEMORY=1024M`

## v1.4.7 - (2023-07-28)

### Update

- Update composer php version to use ^8.2
- Add possibility to use version ^7.0 of `dama/doctrine-test-bundle`
- Restrict use maximal version `^5.4` of `symfony/security-http` because of changing on `UserPasswordEncoderInterface` in symfony 6
- Add `doctrine/annotations` in the require of composer
- Update codes for phpstan issues
- Update github workflow for run in 7.4 and 8.2

## v1.4.6 - (2023-07-13)

### Update

- Update bundle version and remove bundle require by other bundle.

### Fixed

- Change `json_array` into `json` orm type on roles attribute in `UserTrait`. Need migration on project.

## v1.4.5 - (2023-07-07)

### Fixed

- Encoder call with test on null password
- Sonata deprecated not use construct parameter in Admin

## v1.4.4 - (2023-03-01)

### Added

- Add new logic check when use HistoryLogger method
- Saving only different value on save diff in HistoryLogger
- Add overriding possibility of display value in diff show of history

## v1.4.3 - (2023-01-27)

### Fixed

- Fixed local in email layout if request is null

## v1.4.2 - (2022-11-10)

### Added

- Improve HistoryLogger with new methods for add diff log
- Add new methods for help to find the diff in HistorizableTrait and HistorizableInterface.

## v1.4.1 - (2022-11-07)

### Added

- [[#41](https://github.com/smartbooster/sonata-bundle/issues/41)] Add HistoryLogger for entity modification logs + default admin template timeline_history

## v1.4.0 - (2022-11-03)

### Added

- [[#41](https://github.com/smartbooster/sonata-bundle/issues/41)] Admin, model and logger for batch logging

## v1.3.3 - (2022-09-22)

### Fixed

- Fixed infinite loop in impersonate.html.twig because of not strict comparison

## v1.3.2 - (2022-08-30)

### Added

- Re add validate method on configureFormOption to ease form validation on the all object

### Fixed

- Fixed Namespace sonata admin extension for UserTrait 

## v1.3.1 - (2022-08-10)

### Fixed

- [[#37](https://github.com/smartbooster/sonata-bundle/issues/37)] Fix UserTrait name setter typping for Phpstan
- [[#31](https://github.com/smartbooster/sonata-bundle/issues/31)] Fix old namespace SmartAuthentication with SmartSonata on templates/email/{locale}
- Fixed missing typing on UserTrait that prevent creating user on Admin 
- Fixed missnaming of NAME_ACTIONS in ActionExtension to keep one column for it

## v1.3.0 - (2022-08-08)

### Added

- [[#32](https://github.com/smartbooster/sonata-bundle/issues/32)] Merge code from the [authentication-bundle](https://github.com/smartbooster/authentication-bundle) and the [parameter-bundle](https://github.com/smartbooster/parameter-bundle) because in practice all smartbooster/sonata project used them. So it will be easier to maintain in just one repo.  

### Changed

- [[#32](https://github.com/smartbooster/sonata-bundle/issues/32)] bumped major version of sonata-project/admin-bundle and doctrine-orm-admin-bundle to ^4.x to allow Symfony 5 compatibility

### Removed

- [[#32](https://github.com/smartbooster/sonata-bundle/issues/32)] the deprecated xxxAction formatted action from AbstractSecurityController have not been kept during the merge bundle migration. 

## v1.2.0 - (2022-05-27)

### Added

- [[#28](https://github.com/smartbooster/sonata-bundle/issues/28)] Automate Mailing management

### Removed

- Drop support for PHP 7.3

## v1.1.4 - (2021-05-04)

### Added

- [[#16](https://github.com/smartbooster/sonata-bundle/issues/16)] Enhance Security by not using Javascript on empty_layout

### Fixed

- [[#18](https://github.com/smartbooster/sonata-bundle/issues/18)] Fix default bundle config loading by using prependExtensionConfig

## v1.1.3 - (2021-04-20)

### Added 

- [[#15](https://github.com/smartbooster/sonata-bundle/issues/15)] Recurrent Config
- [[#14](https://github.com/smartbooster/sonata-bundle/issues/14)] Recurrent Sonata Template

### Changed

- [[#12](https://github.com/smartbooster/sonata-bundle/issues/12)] Migrate to github actions

## v1.1.2 - (2020-11-17)

### Added

- Add common admin bundles : DoctrineFixturesBundle, WebpackEncore, AliceDataFixtures
- Style for vichuploader form field

## v1.1.1 - (2020-01-13)

### Fixed

- Macro alert using raw filter for message translation

## v1.1.0 - (2020-01-06)

### Fixed

- Background display of login screen

### Changed

### Added

- QA tools and assets compilation for testing
