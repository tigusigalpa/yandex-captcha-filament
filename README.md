# Yandex SmartCaptcha for Filament

![Yandex SmartCaptcha for Filament](https://i.postimg.cc/WbJTT36M/yandex-smartcaptcha-for-laravel-filament.jpg)

[![CI](https://github.com/tigusigalpa/yandex-captcha-filament/actions/workflows/ci.yml/badge.svg)](https://github.com/tigusigalpa/yandex-captcha-filament/actions/workflows/ci.yml)
[![CodeQL](https://github.com/tigusigalpa/yandex-captcha-filament/actions/workflows/codeql.yml/badge.svg)](https://github.com/tigusigalpa/yandex-captcha-filament/actions/workflows/codeql.yml)
[![Codecov](https://codecov.io/gh/tigusigalpa/yandex-captcha-filament/graph/badge.svg)](https://app.codecov.io/gh/tigusigalpa/yandex-captcha-filament)
[![Latest release on Packagist](https://img.shields.io/packagist/v/tigusigalpa/yandex-captcha-filament)](https://packagist.org/packages/tigusigalpa/yandex-captcha-filament)
[![Packagist downloads](https://img.shields.io/packagist/dt/tigusigalpa/yandex-captcha-filament)](https://packagist.org/packages/tigusigalpa/yandex-captcha-filament)
[![MIT license](https://img.shields.io/badge/license-MIT-blue.svg)](LICENSE)

[На русском](README-ru.md)

![Yandex SmartCaptcha in a Filament form](https://github.com/user-attachments/assets/e2c28d1a-a4f1-424e-9529-8c9e707467ea)

Use Yandex SmartCaptcha where bots can submit a Filament form or repeatedly try to sign in. Add the field to a single form or protect the built-in authentication pages for a panel. When someone submits the form, Laravel verifies the token through the Yandex SmartCaptcha PHP SDK. This keeps the server key out of the browser and the token out of the data you save. For applications without Filament, install the SDK directly. [Yandex SmartCaptcha PHP SDK](https://github.com/tigusigalpa/yandex-smartcaptcha-php)

[Installation](#install) · [Form field](#add-a-field) · [Panel authentication](#protect-panel-authentication) · [Invisible CAPTCHA](#invisible-captcha) · [Troubleshooting](#troubleshooting)

## Install

This guide covers the 2.x API. Composer resolves the Filament, Laravel and PHP versions for your project. The compatibility matrix shows the combinations exercised by the test suite. [Compatibility matrix](docs/filament-compatibility.md)

```sh
composer require "tigusigalpa/yandex-captcha-filament:^2.0"
php artisan filament:assets
```

Create a CAPTCHA in Yandex Cloud and add the domains where the widget will appear. Set the client key for the browser and the separate server key for Laravel. List the hostnames Laravel should accept after token verification using `YANDEX_CAPTCHA_EXPECTED_HOSTS`. [Yandex Cloud quickstart](https://yandex.cloud/en/docs/smartcaptcha/quickstart)

```dotenv
YANDEX_CAPTCHA_CLIENT_KEY=
YANDEX_CAPTCHA_SECRET_KEY=
YANDEX_CAPTCHA_EXPECTED_HOSTS=example.com,www.example.com
```

Already using the PHP SDK in the same application? The plugin reuses its client key, server key and expected hosts when the corresponding plugin settings are unset. If your deployment caches Laravel configuration, rerun `php artisan config:cache` when you change the environment variables.

Upgrading from 1.x? Republish the assets and check any application code that previously read the CAPTCHA token from the form's returned data. [Upgrade guide](docs/UPGRADE.md)

## Add a field

```php
use Tigusigalpa\FilamentYandexCaptcha\Forms\Components\YandexCaptcha;

YandexCaptcha::make('captcha')
    ->language('en')
    ->columnSpanFull();
```

This field is required by default. A standard Filament submit action verifies the token for you. In a custom Livewire method, call `$this->form->getState()` before writing to the database or sending a message. The returned array contains the form data without the CAPTCHA field.

Use the field's conditional visibility or disabled state for cases where the operation can proceed without a CAPTCHA. Evaluate that condition from trusted server-side data.

## Protect panel authentication

In a panel provider, pick the standard pages that need protection. For example, an admin panel can enable CAPTCHA on login while keeping account registration disabled. The example below also protects registration and the reset-link request.

```php
use Filament\Panel;
use Tigusigalpa\FilamentYandexCaptcha\FilamentYandexCaptchaPlugin;

public function panel(Panel $panel): Panel
{
    return $panel
        ->id('admin')
        ->path('admin')
        ->plugin(FilamentYandexCaptchaPlugin::make()
            ->login()
            ->registration()
            ->passwordReset());
}
```

| Panel plugin method | Protected action |
|---|---|
| `login()` | Submit the login form |
| `registration()` | Create an account on the standard registration page |
| `passwordReset()` | Request a password reset link |
| `resetPassword()` | Set a new password after opening the reset link |

Register the plugin after any existing authentication route configuration. For a custom authentication page, add `YandexCaptcha::make('captcha')` to that page's schema and keep its existing submit action. [Filament 3 and 5 examples](examples/README.md)

## Invisible CAPTCHA

Use `->invisible()` on the field or panel plugin. The widget can wait until someone submits a form with `wire:submit`. Once it receives a token, the same submit action continues and Laravel verifies it. This works with the built-in authentication forms and custom Livewire forms that use `wire:submit`. Choose the visible widget for a button that invokes a Livewire method directly.

The widget supports `->shieldPosition('bottom-left')` and `->hideShield()`. If you hide the shield, provide your own SmartCaptcha data-processing notice. Use `->testMode()` in development to show a challenge on every attempt. Each issued token still requires server verification. [Yandex Cloud widget options](https://yandex.cloud/en/docs/smartcaptcha/concepts/widget-methods)

## Configuration and customization

| Environment variable | Purpose |
|---|---|
| `YANDEX_CAPTCHA_LANGUAGE` | Widget language. Defaults to `en`. Supports `ru`, `en`, `be`, `kk`, `tt`, `uk`, `uz` and `tr`. |
| `YANDEX_CAPTCHA_THEME` | The field container's color scheme. Defaults to `light`. |
| `YANDEX_CAPTCHA_TEST_MODE` | Set to `test` in development to display a challenge on every attempt. |
| `YANDEX_CAPTCHA_LOGGING` | Enable server-side logging for provider errors. Defaults to `false`. |
| `YANDEX_CAPTCHA_LOG_CHANNEL` | Laravel log channel for the adapter. Defaults to `stack`. |

Publish `yandex-captcha-filament-config` to edit the Laravel configuration file, `yandex-captcha-filament-translations` to customize the bundled English or Russian messages, and `yandex-captcha-filament-views` to customize the field template. Each tag is available through `php artisan vendor:publish --tag=<tag>`.

The `YandexCaptchaRule` is also available for custom Laravel validators in the Filament application. Pair it with Laravel's `required` rule to require a token on that separate validation path.

## Troubleshooting

| What you see | Where to look |
|---|---|
| The widget stays on “Loading” | Run `php artisan filament:assets` and check that the browser can load the published JavaScript and reach the SmartCaptcha origin. |
| Every token fails verification | Check that both keys belong to the same CAPTCHA, the active site is allowed in Yandex Cloud and the hostname is included in `YANDEX_CAPTCHA_EXPECTED_HOSTS`. |
| A retry asks for another challenge | SmartCaptcha tokens are single-use. The field resets after the server checks a token, so complete a fresh challenge before resubmitting. |
| Invisible mode does not start | Confirm that the submit button belongs to a form with `wire:submit`. For an action button that calls a method directly, show the widget in visible mode. |

For deployments with a reverse proxy or a Content Security Policy, see the [security and deployment guide](docs/filament-security.md).

## Development

```sh
composer test
composer phpstan
composer cs-check
node tests/Browser/run.mjs
```

Set `CHROMIUM_PATH` when the Chromium executable is unavailable on your PATH. Tests use controlled Yandex responses and test-only keys.

The CodeQL badge links to the repository's analysis workflow. The Codecov badge shows uploaded coverage. To enable the upload in your fork, connect the repository in Codecov and save its upload token as the GitHub Actions secret `CODECOV_TOKEN`. [Codecov action](https://github.com/codecov/codecov-action)

See the [contribution guide](CONTRIBUTING.md) to submit changes. Report reproducible problems in [GitHub Issues](https://github.com/tigusigalpa/yandex-captcha-filament/issues).
