# Filament integration review

The project already has a separate Filament package. It remains the integration point for panel pages, forms and browser assets. The standalone SDK continues to supply the HTTP transport and hostname normalization, and consumers that do not use Filament can install the SDK on its own. The SDK checkout was reviewed as a dependency and left outside this change.

## Findings

| Severity | Original location | Finding and impact | Fix and regression coverage |
|---|---|---|---|
| High | `src/Rules/YandexCaptchaRule.php:51` | The field constructed an SDK client directly and ignored the configured transport and expected hostname. Malformed tokens could produce type errors. | Resolve the SDK client from Laravel, validate input type, enforce the configured host, and reject service and configuration errors. Rule tests cover host mismatch, invalid types, missing configuration, expiry and malformed provider responses. |
| High | `src/Forms/Components/YandexCaptcha.php:38` | The remotely verified token was a regular form field that could be returned to save callbacks or consumed during reactive validation. | Verify in the submission hook after local validation and remove the token from form output. Integration tests assert early validation leaves the token untouched, saving omits it, and retry requires a fresh token. |
| High | `resources/views/forms/components/yandex-captcha.blade.php:25` | The view inserted callback expressions directly into executable Alpine code. Its polling and conflicting script tags created duplicate initialization and made error handling unreliable. | Serialize widget settings and resolve callback names as functions without evaluating expressions. Load the external script lazily and initialize only one instance per element. Chromium tests cover error recovery, concurrent initialization and destruction. |
| Medium | `src/FilamentYandexCaptchaPlugin.php:20` | The panel plugin had no authentication integration. | Add opt-in standard pages for login, registration and both password reset stages. Keep the upstream methods for throttling, credentials, sessions and challenges. Test all four actions plus login throttling, MFA and isolation between panels. |
| Medium | `resources/views/forms/components/yandex-captcha.blade.php:59` | Invisible mode configured the provider but had no form continuation logic. The entire field was ignored by Livewire, including errors. | Execute the challenge on a native `wire:submit`, resume through normal submission, and restrict `wire:ignore` to the provider's DOM. Chromium checks cancellation, double submit, state sync and request completion for both Livewire hook interfaces. |
| Medium | `composer.json:30` | The manifest targeted Filament 4, used SDK 1.x and constrained Laravel test dependencies to older releases. | Use SDK 2.x and add version-specific auth adapters with an automated Composer and PHP matrix. See the [compatibility results](filament-compatibility.md) for environments verified to date. |

## Release status

Each of the two environments listed in the [compatibility results](filament-compatibility.md) passed 16 PHP tests with 119 assertions. PHPStan and PSR-12 also passed. The browser tests passed with fixtures for Yandex and both Livewire interfaces. They simulate teardown by removing and remounting widgets. Full SPA navigation, real Yandex challenges and a production reverse proxy still need deployment testing.

A standalone Composer consumer loaded the SDK without Laravel. A clean Laravel 13 application with only the SDK passed package discovery, configuration caching and optimization. A second Laravel 13 consumer installed this plugin as a Composer path dependency and passed those commands plus `filament:assets`. The published widget asset matched the source file byte for byte.

GitHub Actions, Packagist resolution with current advisory data, and the Filament 3 runtime remain pending. The local PHP installation has no coverage driver, so the 80% target remains unverified. Codecov and CodeQL workflows are included for repository runs.

Recommend version **2.0.0** after the CI matrix passes. SDK 2.x, the token's removal from form output, the updated script origin and the change to test mode require a migration. See the [upgrade guide](UPGRADE.md).
