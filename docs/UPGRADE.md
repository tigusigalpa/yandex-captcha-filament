# Upgrade to 2.x

The Filament integration now uses SmartCaptcha PHP SDK 2.x. If your application uses both packages directly, update their Composer constraints together.

The existing field, rule, panel plugin, Laravel provider and `YANDEX_CAPTCHA_*` configuration names remain available. Publish the new JavaScript with `php artisan filament:assets`. If you previously published the package view, replace the override with a copy of the new template and reapply your changes. Remove any manual `captcha.js` tag added for the old integration so the SDK loads once.

The field removes the token from the result of `$this->form->getState()`. Let the field perform verification and remove any extra CAPTCHA rule from that same field so a token is verified once.

The JavaScript loads from `smartcaptcha.cloud.yandex.ru`. Update a Content Security Policy that previously only allowed the legacy script origin.

Replace `testMode('force_pass')` and `testMode('force_fail')` with `testMode()` to show a challenge in development. To test successful or failed server verification, configure a mock SDK response in your test environment. Legacy mode strings retain normal validation. `theme()` controls the container's color scheme. The CAPTCHA interface itself is rendered by Yandex.

If you call `->disabled()` or hide the field, its server verification is skipped. Use a server-controlled condition when the protected operation must always require a CAPTCHA.

Enable the built-in authentication protection separately for each panel. For custom pages, include the field directly in the schema. See the [examples](../examples/README.md).
