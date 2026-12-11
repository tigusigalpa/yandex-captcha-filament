<?php

declare(strict_types=1);

namespace Tigusigalpa\FilamentYandexCaptcha\Tests;

use Orchestra\Testbench\TestCase as BaseTestCase;
use Tigusigalpa\FilamentYandexCaptcha\FilamentYandexCaptchaServiceProvider;
use Tigusigalpa\YandexSmartCaptcha\Laravel\SmartCaptchaServiceProvider;

abstract class TestCase extends BaseTestCase
{
    protected function getPackageProviders($app): array
    {
        return [
            SmartCaptchaServiceProvider::class,
            FilamentYandexCaptchaServiceProvider::class,
        ];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set([
            'app.key' => 'base64:' . base64_encode(str_repeat('a', 32)),
            'yandex-captcha-filament.client_key' => 'test-public-key',
            'yandex-captcha-filament.secret_key' => 'test-private-key',
            'yandex-captcha-filament.expected_hosts' => ['example.test'],
            'auth.providers.users.model' => Fixtures\User::class,
            'database.default' => 'testing',
            'database.connections.testing' => [
                'driver' => 'sqlite',
                'database' => ':memory:',
                'prefix' => '',
            ],
        ]);
    }
}
