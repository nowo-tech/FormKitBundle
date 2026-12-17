# Form Kit Bundle

[![CI](https://github.com/nowo-tech/FormKitBundle/actions/workflows/ci.yml/badge.svg)](https://github.com/nowo-tech/FormKitBundle/actions/workflows/ci.yml) [![Packagist Version](https://img.shields.io/packagist/v/nowo-tech/form-kit-bundle.svg?style=flat)](https://packagist.org/packages/nowo-tech/form-kit-bundle) [![Packagist Downloads](https://img.shields.io/packagist/dt/nowo-tech/form-kit-bundle.svg)](https://packagist.org/packages/nowo-tech/form-kit-bundle) [![License](https://img.shields.io/badge/license-MIT-blue.svg)](LICENSE) [![PHP](https://img.shields.io/badge/PHP-8.2%2B-777BB4?logo=php)](https://php.net) [![Symfony](<https://img.shields.io/badge/Symfony-7.4%20%7C%208.0%20%7C%208.1-000000?logo=symfony>)](https://symfony.com) [![GitHub stars](https://img.shields.io/github/stars/nowo-tech/FormKitBundle.svg?style=social&label=Star)](https://github.com/nowo-tech/FormKitBundle) [![Coverage](https://img.shields.io/badge/Coverage-99.58%25-brightgreen)](#tests-and-coverage)

> ⭐ **Found this useful?** Install from [Packagist](https://packagist.org/packages/nowo-tech/form-kit-bundle) and give the repo a star on GitHub.

Symfony bundle to reduce repetitive form field options: convention-based translation keys (`form_snake.field_snake.label`, `.placeholder`, `.help`), configurable defaults and multiple profiles via YAML, and cascading option merge (global → field type → form → field).

**Minimum requirements: PHP 8.2 and Symfony 7.4.** Also compatible with Symfony 8.0 and 8.1 (require PHP 8.4+).

![FrankenPHP Friendly Worker Mode](docs/images/frankenphp-friendly.png)

This bundle is **FrankenPHP worker mode friendly** (kernel reused / `FRANKENPHP_RESET_KERNEL` unset or `0`). See [docs/FRANKENPHP-WORKER-AUDIT.md](docs/FRANKENPHP-WORKER-AUDIT.md).

<table>
  <tr>
    <td align="center" width="50%">
      <img src="docs/images/demo/multistep.webp" alt="Form Kit multi-step wizard on the address step, labels and placeholders resolved from convention translation keys" />
      <br /><sub>Multi-step wizard — labels and placeholders from convention keys</sub>
    </td>
    <td align="center" width="50%">
      <img src="docs/images/demo/locale-tabs.webp" alt="Form Kit per-locale tabs with the invalid languages flagged and validation errors shown" />
      <br /><sub>Per-locale tabs — invalid languages flagged with validation errors</sub>
    </td>
  </tr>
</table>

## Features

- **Usage strategies:** **Options** (`FormOptionsTrait` + FQCN), **Kit** (`FormKitTrait` / `FormKitAbstractType` + snake_case), **Controller** (`FormKitControllerTrait`), **Wrapped** (`AbstractFormKitWrappedType`). See [Usage — strategies](docs/USAGE.md#usage-strategies).
- **Convention-based labels, placeholder and help:** Default translation keys are `{form_snake}.{field_snake}.label`, `.placeholder`, `.help`. Set any to `false` in field options to disable. Opt in to `convention_requires_translation` to apply the help / placeholder keys only when they are translated ([Configuration](docs/CONFIGURATION.md#convention-keys-only-when-translated-convention_requires_translation)).
- **Multiple profiles:** Define named profiles (e.g. `default`, `bootstrap`) with `translation_domain`, `defaults.attr`, `defaults.row_attr`, `by_form`, and per-field-type options. Choose the active profile per form via `#[FormKitConfig('bootstrap')]` or `setFormKitConfigName()` (**named-config** technique).
- **Cascading merge:** Options are merged in order: profile defaults → field type → `by_form` → field options. Explicit field options override.
- **Options strategy helpers:** `addText()`, `addEmail()`, … Prefer **`withBuilder($builder, …)` + `addTextField()`** (**bound-builder**). Or **array-build** with `buildFormFromArray()`.
- **Choice presets:** `addSelect()`, `addMultiSelect()`, `addChoiceRadios()`, `addChoiceCheckboxes()`, plus `addMultiSelectSelectAll()` when **nowo-tech/select-all-choice-bundle** is installed (optional Composer **suggest**).
- **FQCN helpers:** `addAutocompleteField()` for Symfony UX Autocomplete types, `addCKEditorField()` when **friendsofsymfony/ckeditor-bundle** is installed; `addDropzone()` / `addCropper()` when the UX packages are installed.
- **Nowo-tech widgets (optional):** `addOtp()`, `addPhone()`, `addPasswordToggle()`, `addPasswordStrength()`, `addIconSelector()`, `addCkeditor5Editor()`, `addTiptapEditor()`, `addMilkdownEditor()`, `addTagInput()`, `addSlideToConfirm()`, `addAltcha()`, `addBarcode()`, `addDateRange()` — Composer **suggest** only; `LogicException` if the package is missing.
- **Model transformers:** `addSwitchType()`, `addJsonType()`, `addBoolType()`, `addMoneyType()`, `addCsvType()` (same helpers on **FormKitControllerTrait** with `*Type` suffix).
- **Optional types:** FormTypeMap includes core Symfony types (including `search`) plus optional UX (Dropzone, Cropper), A2lix, and nowo-tech widgets when installed. Extend via `type_map`.
- **Multi-step wizard:** `MultiStepFormBuilder` for stepped forms (see the Symfony 8 demo).
- **Constraint message convention:** `constraint_message_convention` plus `#[FormKitConfig]` / static field types (`StaticAlertType`, …).
- **CSRF-only / GET filters:** `CsrfOnlyFormFactory`, `AbstractGetFilterType`, `GetFilterFormFactory`, `SearchQueryType`, plus the `csrf_action_form()` Twig function (2.11.0; `nowo_form_kit.twig.csrf_action_form`, default on). See [docs/CSRF.md](docs/CSRF.md#twig-function-csrf_action_form).
- **Stateless CSRF for public forms (opt-in):** `nowo_form_kit.stateless_csrf` gives listed form types a stateless `csrf_token_id` (default `submit`) so rendering anonymous forms does not start a session. See [docs/CSRF.md](docs/CSRF.md#stateless-csrf-for-public-forms).
- **Accessible label-less selects (on by default):** choice fields rendered with `label: false` get `aria-label` from their help / placeholder (`nowo_form_kit.accessibility.unlabelled_choice_aria_label`). See [Configuration — Accessibility](docs/CONFIGURATION.md#accessibility-accessibility).
- **Per-locale tabs:** form theme `locale_tabs_theme.html.twig` + `locale_tabs` option (or the `_locale_tabs.html.twig` partial) renders a compound field keyed by locale as one ARIA tab per language; works with a Stimulus `tabs` controller or the UiKit `nowo-ui-tabs.js` IIFE, no inline JS. See [Usage — Locale tabs](docs/USAGE.md#locale-tabs-one-tab-per-language).
- **Image crop on file inputs (2.20):** `crop` option on `FileType` prints UiKit 2.43's image crop attributes on the `<input type="file">` (delegates to UiKit's `ImageCrop` when UiKit ^2.43 is installed and `NowoUiKitBundle` is registered; prints them itself otherwise). See [Usage — Image crop](docs/USAGE.md#image-crop-on-file-inputs).
- **Field widgets (opt-in, 2.22):** `choice_cards` (expanded choices as selectable cards), `switch` (framework-neutral on/off switch on checkboxes) and `char_counter` ("42 / 160" from the `Length` constraint, live with the optional `char-counter.js`) — the same markup on Bootstrap, Tailwind, plain and UiKit themes, no-JS fallback, CSP-safe, UiKit tokens. See [Usage — Field widgets](docs/USAGE.md#field-widgets-choice-cards-switch-character-counter-222).
- **Combobox Stimulus peer (opt-in, 2.12.0):** `stimulus-peers/combobox_controller.ts` (identifier `combobox`) — ARIA 1.2 searchable picker with keyboard support for hosts that run Stimulus. See [Usage — Combobox](docs/USAGE.md#combobox-stimulus-peer-optional).
- **Form type extensions:** **InputGroupExtension**, **RequiredLabelSuffixExtension**, **HelpModalExtension**, **LocaleTabsExtension**, **ChoiceCardsExtension** / **SwitchExtension** / **CharCounterExtension** (2.22), opt-in **StatelessCsrfTokenIdExtension**, **UnlabelledChoiceAriaLabelExtension** (on by default). See [Configuration](docs/CONFIGURATION.md) and [Usage](docs/USAGE.md#help-modal-optional).

## Installation

```bash
composer require nowo-tech/form-kit-bundle
```

With Flex, the recipe creates `config/packages/nowo_form_kit.yaml`. Otherwise register the bundle in `config/bundles.php` and add the config file manually. See [docs/INSTALLATION.md](docs/INSTALLATION.md).

## Quick usage (**Options** strategy)

1. **Configure** (optional) — edit `config/packages/nowo_form_kit.yaml`: set `default_profile`, `profiles` (each with `alias`, `translation_domain`, `defaults`, `field_types`), and optionally `type_map` for custom or UX types.
2. **Register your form as a service** and inject **FormOptionsMerger**:

```yaml
# config/services.yaml
App\Form\UserProfileType:
  tags: ['form.type']
  calls:
    - setFormOptionsMerger: ['@Nowo\FormKitBundle\Form\FormOptionsMerger']
```

3. **Use `FormOptionsTrait`** (**bound-builder** or **array-build**):

```php
use Nowo\FormKitBundle\Form\FormOptionsTrait;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;

class UserProfileType extends AbstractType
{
  use FormOptionsTrait;

  public function buildForm(FormBuilderInterface $builder, array $options): void
  {
    $this->withBuilder($builder, function (): void {
      $this->addTextField('full_name');
      $this->addEmailField('email_address');
    });
    // Or: $this->buildFormFromArray($builder, ['full_name' => TextType::class, 'email_address' => EmailType::class]);
  }
}
```

4. **Add translations** for keys like `user_profile.full_name.label`, `user_profile.full_name.placeholder`, `user_profile.full_name.help` in your translation domain.

## Demos

The bundle includes a **Symfony 8** demo that runs with **FrankenPHP** (Caddy + PHP in Docker). Runtime mode is controlled by **`FRANKENPHP_MODE`** in the demo `.env` (**default `worker`**; set `classic` for per-request PHP / easier hot-reload). Change the value and recreate the container (`docker compose up -d`) — no image rebuild. See [docs/DEMO-FRANKENPHP.md](docs/DEMO-FRANKENPHP.md). The demo has:

- **Locale in the URL** — routes are under `/{locale}/…` (`en`, `es`, `fr`, `de`); `/` redirects to the default locale.
- **FormType** example (contact, `buildFormFromArray`), **help modal** sample (`help-modal.js` + `assets:install`; include `@NowoFormKitBundle/help_modal/shells.html.twig` for overridable modal shells).
- Form built in the **controller** (`FormKitControllerTrait` / `FormOptionsMerger::resolve()`).
- **Search**, **example**, **Dropzone**, **Cropper**, **translations** (A2lix), **nested**, **data transformers**, **choice fields**, **conditional fields** (incl. Live Component), **Kit API patterns** (snake_case `FormKitAbstractType` + named config), **Nowo special fields** (OTP, phone, password, icon selector, tags, Tiptap, CKEditor 5, slide-to-confirm — see [demo/README.md](demo/README.md)), **CKEditor** (FOSCKEditorBundle), **UX Autocomplete**, **multi-step** wizard.

Run a demo via Docker/Make from the bundle root; see [demo/README.md](demo/README.md) and [docs/CONTRIBUTING.md](docs/CONTRIBUTING.md).

Playwright e2e: `make -C demo/symfony8 test-e2e`; refresh the README screenshots with `make -C demo/symfony8 demo-screenshots` (see [CONTRIBUTING](docs/CONTRIBUTING.md#end-to-end-tests-and-screenshots-req-demo-013)).

For CSS frameworks, see [docs/USAGE.md](docs/USAGE.md) for ready-to-use configuration examples for **Bootstrap 5** and **Tailwind CSS**.

## Documentation

Developer-facing docs and comments (Markdown, PHPDoc, JSDoc) are **English only**; see [Contributing — Language policy](docs/CONTRIBUTING.md#language-policy).

- [Installation](docs/INSTALLATION.md)
- [Configuration](docs/CONFIGURATION.md)
- [Usage](docs/USAGE.md)
- [Contributing](docs/CONTRIBUTING.md)
- [Code of Conduct](CODE_OF_CONDUCT.md)
- [Changelog](docs/CHANGELOG.md)
- [Upgrading](docs/UPGRADING.md)
- [Release](docs/RELEASE.md)
- [Security](docs/SECURITY.md)
- [Engram](docs/ENGRAM.md)
- [Spec-driven development](docs/SPEC-DRIVEN-DEVELOPMENT.md)
- [GitHub Spec Kit](docs/SPEC-KIT.md)
- [Roadmap](docs/ROADMAP.md)

### Additional documentation

- [PSR evaluation (REQ-CS-007)](docs/PSR.md)
- [Flex recipe](docs/RECIPE.md)
- [GitHub Actions CI requirements](docs/GITHUB_CI.md)
- [PHPStan](docs/PHPSTAN.md)
- [CSRF action forms](docs/CSRF.md)
- [Demo with FrankenPHP (development and production)](docs/DEMO-FRANKENPHP.md)
- [FrankenPHP worker audit (`FRANKENPHP_RESET_KERNEL` unset/false)](docs/FRANKENPHP-WORKER-AUDIT.md)
- [Help modal (field option + frontend script)](docs/USAGE.md#help-modal-optional)
- [Overriding bundle templates](docs/USAGE.md#overriding-bundle-templates)
- [Combobox Stimulus peer (opt-in)](docs/USAGE.md#combobox-stimulus-peer-optional)

## Tests and coverage

- Tests: PHPUnit (PHP), Vitest (TypeScript)
- PHP: 99.58% (lines, 3046/3059, CI run 49878848424 on `main`; gate ≥ 99% via `make coverage-check`)
- TS/JS: 100% (local Vitest gate via `make test-ts`; not run in CI)
- Python: N/A

## License

MIT. See [LICENSE](LICENSE).
