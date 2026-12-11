# Compatibility

The package declares Filament `^3.3 || ^4.0 || ^5.0` and Laravel `^10.0 || ^11.0 || ^12.0 || ^13.0`. Composer chooses a compatible combination using the framework and Livewire constraints of the requested Filament version. For example, Filament 5 requires Livewire 4 and its documentation lists Laravel 11.28 and PHP 8.2 as minimums. Laravel 13 has a higher PHP minimum. [Filament 5 installation](https://filamentphp.com/docs/5.x/introduction/installation)

## Verified locally

| PHP | Laravel | Filament | Livewire | Verification |
|---|---|---|---|---|
| 8.3.31 | 12.71.0 | 4.11.8 | 3.8.10 | PHP tests and PHPStan level 8 |
| 8.3.31 | 13.38.0 | 5.8.2 | 4.4.8 | PHP tests and PHPStan level 8 |

These runs used Composer packages available in the local cache and a local checkout of SDK 2.0. GitHub Actions also targets Filament 3 with Laravel 10–13 and Filament 5 with Laravel 11–13. Treat that workflow as the verification source for the other combinations. Filament 3 could not be installed locally because the offline cache lacked Doctrine DBAL. The two Livewire browser fixtures exercise the widget in Chromium with an emulated provider and lifecycle events.

Laravel 10 and 11 are legacy compatibility targets. CI allows narrowly pinned framework versions and, for Laravel 10, Carbon 2. Consumer applications apply their own Composer security policy.
