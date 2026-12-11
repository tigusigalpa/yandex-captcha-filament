<?php

declare(strict_types=1);

namespace Tigusigalpa\FilamentYandexCaptcha\Tests\Unit;

use GuzzleHttp\Client;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;
use GuzzleHttp\Psr7\Response;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use PHPUnit\Framework\Attributes\DataProvider;
use Tigusigalpa\FilamentYandexCaptcha\Rules\YandexCaptchaRule;
use Tigusigalpa\FilamentYandexCaptcha\Tests\TestCase;
use Tigusigalpa\YandexSmartCaptcha\SmartCaptchaClient;

class RuleTest extends TestCase
{
    public function testTheRuleReusesTheSdkClientAndChecksTheExpectedHost(): void
    {
        $this->app->instance('request', Request::create('https://example.test/', server: [
            'REMOTE_ADDR' => '2001:db8::42',
        ]));
        $history = [];
        $mock = new MockHandler([
            new Response(200, [], '{"status":"ok","host":"EXAMPLE.TEST."}'),
            new Response(200, [], '{"status":"ok","host":"another.test"}'),
        ]);
        $handler = HandlerStack::create($mock);
        $handler->push(Middleware::history($history));
        $client = new SmartCaptchaClient(validationClient: new Client(['handler' => $handler]));
        $this->app->instance(SmartCaptchaClient::class, $client);

        $rule = new YandexCaptchaRule();
        $this->assertTrue(Validator::make(['captcha' => 'accepted'], ['captcha' => [$rule]])->passes());
        $this->assertSame('yandex-captcha-filament::validation.failed', $rule->failureMessage('wrong-host'));
        parse_str((string) $history[0]['request']->getBody(), $sent);
        $this->assertSame('test-private-key', $sent['secret']);
        $this->assertSame('accepted', $sent['token']);
        $this->assertSame('2001:db8::42', $sent['ip']);
        $this->assertCount(2, $history);
    }

    #[DataProvider('invalidValues')]
    public function testInvalidValuesAreRejectedLocally(mixed $value, string $failure): void
    {
        $this->assertSame(
            'yandex-captcha-filament::validation.' . $failure,
            (new YandexCaptchaRule())->failureMessage($value),
        );
    }

    public static function invalidValues(): iterable
    {
        yield [null, 'required'];
        yield [' ', 'required'];
        yield [['invalid'], 'failed'];
        yield [true, 'failed'];
    }

    public function testExplicitKeyAndSdkConfigFallback(): void
    {
        config()->set('yandex-captcha-filament.secret_key', null);
        config()->set('smartcaptcha.secret_key', 'sdk-secret');
        $history = [];
        $handler = HandlerStack::create(new MockHandler([
            new Response(200, [], '{"status":"ok","host":"example.test"}'),
            new Response(200, [], '{"status":"ok","host":"example.test"}'),
        ]));
        $handler->push(Middleware::history($history));
        $client = new SmartCaptchaClient(validationClient: new Client(['handler' => $handler]));

        $this->assertNull((new YandexCaptchaRule())->setClient($client)->failureMessage('first'));
        $this->assertNull((new YandexCaptchaRule('override'))->setClient($client)->failureMessage('second'));
        parse_str((string) $history[0]['request']->getBody(), $first);
        parse_str((string) $history[1]['request']->getBody(), $second);
        $this->assertSame('sdk-secret', $first['secret']);
        $this->assertSame('override', $second['secret']);
    }

    public function testMissingConfigurationAndServiceErrorsFailClosed(): void
    {
        $mock = new MockHandler([
            new Response(503),
            new Response(200, [], 'invalid JSON'),
            new Response(200, [], '{"status":"failed","message":"Token expired"}'),
        ]);
        $client = new SmartCaptchaClient(validationClient: new Client(['handler' => HandlerStack::create($mock)]));
        $rule = (new YandexCaptchaRule())->setClient($client);

        config()->set('yandex-captcha-filament.expected_hosts', ['']);
        $this->assertSame('yandex-captcha-filament::validation.config_error', $rule->failureMessage('token'));
        config()->set('yandex-captcha-filament.expected_hosts', ['example.test']);
        $this->assertSame('yandex-captcha-filament::validation.error', $rule->failureMessage('unverified'));
        $this->assertSame('yandex-captcha-filament::validation.error', $rule->failureMessage('bad-response'));
        $this->assertSame('yandex-captcha-filament::validation.failed', $rule->failureMessage('expired'));
    }
}
