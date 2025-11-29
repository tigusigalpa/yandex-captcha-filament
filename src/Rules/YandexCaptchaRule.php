<?php

declare(strict_types=1);

namespace Tigusigalpa\FilamentYandexCaptcha\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Tigusigalpa\YandexSmartCaptcha\SmartCaptchaClient;
use Tigusigalpa\YandexSmartCaptcha\Exceptions\SmartCaptchaException;

/**
 * Validation rule for Yandex SmartCaptcha
 */
class YandexCaptchaRule implements ValidationRule
{
    protected ?string $secretKey;
    protected ?SmartCaptchaClient $client = null;

    public function __construct(?string $secretKey = null)
    {
        $this->secretKey = $secretKey ?? config('yandex-captcha-filament.secret_key');
    }

    /**
     * Set custom SmartCaptcha client
     */
    public function setClient(SmartCaptchaClient $client): self
    {
        $this->client = $client;

        return $this;
    }

    /**
     * Run the validation rule.
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (empty($value)) {
            $fail('yandex-captcha-filament::validation.required')->translate();
            return;
        }

        if (empty($this->secretKey)) {
            $fail('yandex-captcha-filament::validation.config_error')->translate();
            return;
        }

        try {
            $client = $this->client ?? new SmartCaptchaClient();
            
            $result = $client->validate(
                token: $value,
                secret: $this->secretKey,
                ip: request()->ip()
            );

            if (!$result->isValid()) {
                $fail('yandex-captcha-filament::validation.failed')->translate();
            }
        } catch (SmartCaptchaException $e) {
            // Log the error if logging is enabled
            if (config('yandex-captcha-filament.logging.enabled', false)) {
                logger()->error('Yandex SmartCaptcha validation error', [
                    'error' => $e->getMessage(),
                    'ip' => request()->ip(),
                ]);
            }

            $fail('yandex-captcha-filament::validation.error')->translate();
        }
    }
}
