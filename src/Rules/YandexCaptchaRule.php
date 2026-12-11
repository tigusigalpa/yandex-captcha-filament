<?php

declare(strict_types=1);

namespace Tigusigalpa\FilamentYandexCaptcha\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Log\LogManager;
use Tigusigalpa\YandexSmartCaptcha\Exceptions\ConfigurationException;
use Tigusigalpa\YandexSmartCaptcha\Exceptions\SmartCaptchaException;
use Tigusigalpa\YandexSmartCaptcha\SmartCaptchaClient;
use Tigusigalpa\YandexSmartCaptcha\Support\Hostname;

class YandexCaptchaRule implements ValidationRule
{
    protected ?SmartCaptchaClient $client = null;

    public function __construct(#[\SensitiveParameter] protected ?string $secretKey = null)
    {
    }

    public function setClient(SmartCaptchaClient $client): self
    {
        $this->client = $client;

        return $this;
    }

    /** @param Closure(string): \Illuminate\Translation\PotentiallyTranslatedString $fail */
    public function validate(string $attribute, #[\SensitiveParameter] mixed $value, Closure $fail): void
    {
        $failure = $this->failureMessage($value);

        if ($failure !== null) {
            $fail($failure)->translate();
        }
    }

    public function failureMessage(#[\SensitiveParameter] mixed $value): ?string
    {
        if ($value === null || (is_string($value) && trim($value) === '')) {
            return 'yandex-captcha-filament::validation.required';
        }

        if (!is_string($value)) {
            return 'yandex-captcha-filament::validation.failed';
        }

        $secret = $this->secretKey
            ?? config('yandex-captcha-filament.secret_key')
            ?? config('smartcaptcha.secret_key');

        if (!is_string($secret) || trim($secret) === '') {
            return 'yandex-captcha-filament::validation.config_error';
        }

        try {
            $hosts = $this->expectedHosts();
            $client = $this->client ?? app(SmartCaptchaClient::class);
            $result = $client->validate($value, $secret, request()->ip());
        } catch (ConfigurationException) {
            return 'yandex-captcha-filament::validation.config_error';
        } catch (SmartCaptchaException $exception) {
            if (config('yandex-captcha-filament.logging.enabled', false)) {
                $channel = config('yandex-captcha-filament.logging.channel');
                app(LogManager::class)->channel(is_string($channel) ? $channel : null)->warning(
                    'Yandex SmartCaptcha validation error',
                    ['exception_type' => $exception::class],
                );
            }

            return 'yandex-captcha-filament::validation.error';
        }

        if (
            !$result->isValid()
            || ($hosts !== [] && !in_array(Hostname::normalize($result->host ?? ''), $hosts, true))
        ) {
            return 'yandex-captcha-filament::validation.failed';
        }

        return null;
    }

    /** @return list<string> */
    private function expectedHosts(): array
    {
        $hosts = config('yandex-captcha-filament.expected_hosts') ?? config('smartcaptcha.expected_hosts', []);

        if (is_string($hosts)) {
            $hosts = trim($hosts) === '' ? [] : explode(',', $hosts);
        }

        if (!is_array($hosts)) {
            throw new ConfigurationException('Expected SmartCaptcha hosts must be a list of hostnames.');
        }

        $normalized = [];

        foreach ($hosts as $host) {
            $name = is_string($host) ? Hostname::normalize(trim($host)) : null;

            if ($name === null) {
                throw new ConfigurationException('An expected SmartCaptcha host is invalid.');
            }

            $normalized[] = $name;
        }

        return $normalized;
    }
}
