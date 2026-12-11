# Security and deployment

Keep the server key in Laravel configuration or your deployment's secret manager. The Blade view serializes the public client key and widget options. An application can set a secret per field with `secretKey()` from server-side code. Keep credentials out of Livewire public properties.

## Verification

The SDK uses the Laravel request IP and its configured validation transport. Configure Laravel's trusted proxies when running behind a reverse proxy so the framework can resolve the client IP correctly. Set `YANDEX_CAPTCHA_EXPECTED_HOSTS` or the SDK's `smartcaptcha.expected_hosts` to verify the hostname returned by Yandex. The key must also be configured with the correct domains in Yandex Cloud.

An unverified token prevents the protected action. Expired and already-used tokens need a fresh challenge. Server verification runs after local field validation and before Filament passes data to the save callback. Use the standard `getState()` path with hooks enabled. For code that bypasses Filament's submit path, enforce server verification yourself. Keep CAPTCHA state paths unique within each form.

Native Livewire form submissions reset the widget after the matching request completes, including transport errors. For action modals using direct Livewire button calls, use the visible widget. When the request reaches token verification, the server sends a reset event to the widget. Reopen the modal or solve a fresh challenge if a transport failure interrupted the response.

The optional adapter log records the exception type. Apply your application's redaction policy to validation payloads. Treat CAPTCHA tokens as transient credentials and exclude them from application logs and persistent records.

## Browser policy and privacy

Allow the published JavaScript asset from your application's asset origin and allow `https://smartcaptcha.cloud.yandex.ru` for the widget's script and frames. Inspect the browser's CSP report for additional resources used by the widget in your deployment before adding narrowly scoped directives. The standard Filament and Livewire installation also needs its own JavaScript policy.

The widget's shield informs users that SmartCaptcha processes their data. If you hide it, display the corresponding notice elsewhere in the form. [Widget options](https://yandex.cloud/en/docs/smartcaptcha/concepts/widget-methods)

## Smoke test with Yandex

In a test deployment registered in Yandex Cloud, use a test CAPTCHA key pair and submit an ordinary form, then submit it again after changing another field. Run the same check in invisible mode on a standard login page. Check widget loading, server verification, error display and availability through your production proxy and CSP settings. The automated test suite runs against fixtures and does not require these credentials.
