# Yandex SmartCaptcha for Filament

[![CI](https://github.com/tigusigalpa/yandex-captcha-filament/actions/workflows/ci.yml/badge.svg)](https://github.com/tigusigalpa/yandex-captcha-filament/actions/workflows/ci.yml)
[![MIT license](https://img.shields.io/badge/license-MIT-blue.svg)](LICENSE)

[На русском](README-ru.md)

![Yandex SmartCaptcha in a Filament form](https://github.com/user-attachments/assets/e2c28d1a-a4f1-424e-9529-8c9e707467ea)

Add a Yandex SmartCaptcha field to a Filament form or enable it on a panel's standard authentication pages. The backend verifies each submitted token through the [Yandex SmartCaptcha PHP SDK](https://github.com/tigusigalpa/yandex-smartcaptcha-php). Install that SDK directly for applications that use PHP or Laravel without Filament.

## Install

```sh
composer require tigusigalpa/yandex-captcha-filament
php artisan filament:assets
```

Create a CAPTCHA in Yandex Cloud and enter its allowed website domains. Put its client key and server key in the application's environment. Set the expected hostname to enforce the same restriction on the backend. [Yandex Cloud quickstart](https://yandex.cloud/en/docs/smartcaptcha/quickstart)

```dotenv
YANDEX_CAPTCHA_CLIENT_KEY=
YANDEX_CAPTCHA_SECRET_KEY=
YANDEX_CAPTCHA_EXPECTED_HOSTS=example.com,www.example.com
```

The package also reads the SDK's client key, server key and expected hosts when the corresponding plugin settings are unset. Run `php artisan config:cache` after changing environment variables in a deployment that caches its configuration. To customize the package configuration, publish it with `php artisan vendor:publish --tag=yandex-captcha-filament-config`.

See the [compatibility matrix](docs/filament-compatibility.md) for verified versions. Existing users should read the [upgrade guide](docs/UPGRADE.md).

## Add a field

```php
use Tigusigalpa\FilamentYandexCaptcha\Forms\Components\YandexCaptcha;

YandexCaptcha::make('captcha')
    ->language('en')
    ->columnSpanFull();
```

The field is required by default. Submit via the normal Filament action or call `$this->form->getState()` in your own Livewire action before performing the protected operation. The field verifies the token on that submit path and excludes it from the returned data. Conditional visibility and disabled state are evaluated on the server. Use them only when the corresponding operation may legitimately proceed without CAPTCHA.

## Protect panel authentication

Configure each panel separately. The following example enables login, registration and the reset-link request. Add `->resetPassword()` to protect the page that accepts the new password.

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

When authentication routes are already configured, register the plugin after those settings. Plugins with no enabled auth options leave the panel's routes alone. For custom authentication pages, include the field directly in the page's form. The [examples](examples/README.md) include the version-specific PHP signatures.

## Invisible CAPTCHA

Use `->invisible()` on the field or panel plugin. The widget runs when a native form with `wire:submit` is submitted and resumes the same form after receiving a token. This covers the built-in authentication forms and custom Livewire forms using that submit pattern. Use the visible widget for action buttons that execute directly without a native Livewire form submit.

The widget supports `->shieldPosition('bottom-left')` and `->hideShield()`. If you hide the shield, provide your own SmartCaptcha data-processing notice. Use `->testMode()` in development to show a challenge on every attempt. Each issued token still requires server verification. [Yandex Cloud widget options](https://yandex.cloud/en/docs/smartcaptcha/concepts/widget-methods)

If the field stays on “Loading”, check that `php artisan filament:assets` ran and the copied JavaScript is publicly served. Inspect the browser's CSP messages and network requests to the SmartCaptcha origin. See the [security and deployment notes](docs/filament-security.md) for proxy, hostname and CSP setup.

## Configuration and customization

| Environment variable | Purpose |
|---|---|
| `YANDEX_CAPTCHA_LANGUAGE` | Widget language. Defaults to `en`. Supports `ru`, `en`, `be`, `kk`, `tt`, `uk`, `uz` and `tr`. |
| `YANDEX_CAPTCHA_THEME` | The field container's color scheme. Defaults to `light`. |
| `YANDEX_CAPTCHA_TEST_MODE` | Set to `test` in development to display a challenge on every attempt. |
| `YANDEX_CAPTCHA_LOGGING` | Enable server-side logging for provider errors. Defaults to `false`. |
| `YANDEX_CAPTCHA_LOG_CHANNEL` | Laravel log channel for the adapter. Defaults to `stack`. |

Use the `yandex-captcha-filament-translations` publishing tag to override the bundled English or Russian messages. Use `yandex-captcha-filament-views` to publish the field view. Each tag is available through `php artisan vendor:publish --tag=<tag>`.

The `YandexCaptchaRule` is also available for custom Laravel validators in the Filament application. Pair it with Laravel's `required` rule to require a token on that separate validation path.

## Development

```sh
composer test
composer phpstan
composer cs-check
node tests/Browser/run.mjs
```

Set `CHROMIUM_PATH` when the Chromium executable is unavailable on your PATH. Tests use controlled Yandex responses and test-only keys.

See the [contribution guide](CONTRIBUTING.md) to submit changes. Report reproducible problems in [GitHub Issues](https://github.com/tigusigalpa/yandex-captcha-filament/issues).
