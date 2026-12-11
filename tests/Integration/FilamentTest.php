<?php

declare(strict_types=1);

namespace Tigusigalpa\FilamentYandexCaptcha\Tests\Integration;

use Filament\Facades\Filament;
use Filament\Panel;
use Filament\Schemas\Schema;
use GuzzleHttp\Client;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Psr7\Response;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Schema as DatabaseSchema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ViewErrorBag;
use Livewire\Livewire;
use Livewire\Mechanisms\DataStore;
use LogicException;
use Tigusigalpa\FilamentYandexCaptcha\FilamentYandexCaptchaPlugin;
use Tigusigalpa\FilamentYandexCaptcha\FilamentYandexCaptchaServiceProvider;
use Tigusigalpa\FilamentYandexCaptcha\Tests\Fixtures\FormsFixture;
use Tigusigalpa\FilamentYandexCaptcha\Tests\Fixtures\MultiFactor;
use Tigusigalpa\FilamentYandexCaptcha\Tests\Fixtures\PanelProvider;
use Tigusigalpa\FilamentYandexCaptcha\Tests\Fixtures\SchemaFixture;
use Tigusigalpa\FilamentYandexCaptcha\Tests\Fixtures\User;
use Tigusigalpa\FilamentYandexCaptcha\Tests\TestCase;
use Tigusigalpa\YandexSmartCaptcha\SmartCaptchaClient;

class FilamentTest extends TestCase
{
    protected function getPackageProviders($app): array
    {
        return array_values(array_filter([
            \Livewire\LivewireServiceProvider::class,
            \BladeUI\Icons\BladeIconsServiceProvider::class,
            \BladeUI\Heroicons\BladeHeroiconsServiceProvider::class,
            \RyanChandler\BladeCaptureDirective\BladeCaptureDirectiveServiceProvider::class,
            \Filament\Support\SupportServiceProvider::class,
            \Filament\Actions\ActionsServiceProvider::class,
            \Filament\Forms\FormsServiceProvider::class,
            \Filament\Infolists\InfolistsServiceProvider::class,
            \Filament\Notifications\NotificationsServiceProvider::class,
            \Filament\QueryBuilder\QueryBuilderServiceProvider::class,
            \Filament\Schemas\SchemasServiceProvider::class,
            \Filament\Tables\TablesServiceProvider::class,
            \Filament\Widgets\WidgetsServiceProvider::class,
            \Filament\FilamentServiceProvider::class,
            ...parent::getPackageProviders($app),
            PanelProvider::class,
        ], class_exists(...)));
    }

    protected function setUp(): void
    {
        parent::setUp();

        if (!$this->app->isShared(DataStore::class)) {
            $this->app->singleton(DataStore::class);
        }

        Filament::setCurrentPanel(Filament::getPanel('captcha'));
        Filament::bootCurrentPanel();
        View::addNamespace('captcha-tests', __DIR__ . '/../Fixtures/views');
        View::share('errors', new ViewErrorBag());
    }

    public function testTheFieldRendersWithoutThePrivateKeyAndConsumesTheTokenOnlyOnSave(): void
    {
        $mock = $this->bindSdk(new Response(200, [], '{"status":"ok","host":"example.test"}'));

        $component = Livewire::test($this->fixture())
            ->assertSee('test-public-key')
            ->assertDontSee('test-private-key')
            ->assertSee('smart-captcha.js')
            ->set('data.title', 'Example')
            ->set('data.captcha', 'valid-token')
            ->call('checkTitle');
        $this->assertCount(1, $mock);

        $component->call('save')->assertHasNoErrors()
            ->assertSet('saved', ['title' => 'Example'])
            ->assertSet('data.captcha', null)
            ->assertDispatched('yandex-captcha-reset', path: 'data.captcha')
            ->call('save')
            ->assertHasErrors('data.captcha');
        $this->assertCount(0, $mock);
    }

    public function testAnInvalidOrMissingTokenPreventsSave(): void
    {
        $mock = $this->bindSdk(new Response(200, [], '{"status":"failed","message":"Token expired"}'));

        $component = Livewire::test($this->fixture())
            ->set('data.title', 'Example')
            ->call('save')->assertHasErrors('data.captcha')
            ->set('data.captcha', ['not a token'])
            ->call('save')->assertHasErrors('data.captcha');
        $this->assertCount(1, $mock);

        $component->set('data.captcha', 'expired')
            ->call('save')->assertHasErrors('data.captcha')
            ->assertSet('saved', null);
        $this->assertCount(0, $mock);
    }

    public function testHiddenAndDisabledFieldsDoNotVerifyTokens(): void
    {
        $mock = $this->bindSdk(new Response(200, [], '{"status":"ok","host":"example.test"}'));

        foreach (['showCaptcha' => false, 'disableCaptcha' => true] as $setting => $condition) {
            Livewire::test($this->fixture())
                ->set($setting, $condition)
                ->set('data.title', 'Example')
                ->set('data.captcha', 'unused')
                ->call('save')->assertHasNoErrors()
                ->assertSet('saved', ['title' => 'Example']);
        }

        $this->assertCount(1, $mock);
    }

    public function testStandardAuthRoutesAreOptInAndPanelsKeepTheirOwnOptions(): void
    {
        $protected = Filament::getCurrentPanel();
        $plain = Panel::make()->id('plain')->login()->plugin(FilamentYandexCaptchaPlugin::make());
        $invisible = Panel::make()->id('invisible')->plugin(FilamentYandexCaptchaPlugin::make()->login()->invisible());

        $this->assertStringContainsString('Tigusigalpa', $protected->getLoginRouteAction());
        $this->assertStringContainsString('Tigusigalpa', $protected->getRegistrationRouteAction());
        $this->assertStringContainsString('Tigusigalpa', $protected->getRequestPasswordResetRouteAction());
        $this->assertStringContainsString('Tigusigalpa', $protected->getResetPasswordRouteAction());
        $this->assertStringStartsWith('Filament\\', $plain->getLoginRouteAction());
        $this->assertFalse($protected->getPlugin('yandex-captcha')->captchaField()->isInvisible());
        $this->assertTrue($invisible->getPlugin('yandex-captcha')->captchaField()->isInvisible());
        $this->assertSame(
            'tigusigalpa/yandex-captcha-filament',
            FilamentYandexCaptchaServiceProvider::ASSET_PACKAGE,
        );
    }

    public function testExplicitProtectionDoesNotReplaceACustomAuthPage(): void
    {
        $this->expectException(LogicException::class);
        Panel::make()->id('plain')->login(FormsFixture::class)
            ->plugin(FilamentYandexCaptchaPlugin::make()->login());
    }

    public function testLoginUsesCaptchaAndStillChecksCredentials(): void
    {
        $user = $this->createUser();
        $mock = $this->bindSdk(
            new Response(200, [], '{"status":"failed","message":"Token expired"}'),
            new Response(200, [], '{"status":"ok","host":"example.test"}'),
            new Response(200, [], '{"status":"ok","host":"example.test"}'),
        );
        $component = Livewire::test(Filament::getCurrentPanel()->getLoginRouteAction())
            ->set('data.email', $user->email)
            ->set('data.password', 'valid-password')
            ->call('authenticate')->assertHasErrors('data.yandexCaptcha')
            ->set('data.yandexCaptcha', 'expired')
            ->call('authenticate')->assertHasErrors('data.yandexCaptcha');
        $this->assertGuest();

        $component->set('data.yandexCaptcha', 'first')
            ->set('data.password', 'wrong-password')
            ->call('authenticate')->assertHasErrors('data.email')
            ->assertSet('data.yandexCaptcha', null);
        $this->assertGuest();

        $component->set('data.yandexCaptcha', 'second')
            ->set('data.password', 'valid-password')
            ->call('authenticate')->assertHasNoErrors();
        $this->assertAuthenticatedAs($user);
        $this->assertCount(0, $mock);
    }

    public function testRegistrationAndBothPasswordResetPagesValidateCaptcha(): void
    {
        $user = $this->createUser();
        $accepted = new Response(200, [], '{"status":"ok","host":"example.test"}');
        $mock = $this->bindSdk($accepted, $accepted, $accepted);
        $panel = Filament::getCurrentPanel();
        Notification::fake();

        Livewire::test($panel->getRequestPasswordResetRouteAction())
            ->set('data.email', $user->email)
            ->call('request')->assertHasErrors('data.yandexCaptcha')
            ->set('data.yandexCaptcha', 'request-token')
            ->call('request')->assertHasNoErrors();
        $this->assertDatabaseHas('password_reset_tokens', ['email' => $user->email]);
        $resetToken = Password::broker()->createToken($user);

        Livewire::test($panel->getResetPasswordRouteAction(), ['token' => $resetToken, 'email' => $user->email])
            ->set('password', 'new-passphrase')
            ->set('passwordConfirmation', 'new-passphrase')
            ->call('resetPassword')->assertHasErrors('yandexCaptcha')
            ->set('yandexCaptcha', 'reset-token')
            ->call('resetPassword')->assertHasNoErrors();
        $this->assertTrue(Hash::check('new-passphrase', $user->fresh()->password));

        Livewire::test($panel->getRegistrationRouteAction())
            ->set('data.name', 'Second user')
            ->set('data.email', 'new@example.test')
            ->set('data.password', 'registration-passphrase')
            ->set('data.passwordConfirmation', 'registration-passphrase')
            ->call('register')->assertHasErrors('data.yandexCaptcha')
            ->set('data.yandexCaptcha', 'registration-token')
            ->call('register')->assertHasNoErrors();
        $this->assertDatabaseHas('users', ['email' => 'new@example.test']);
        $this->assertCount(0, $mock);
    }

    public function testMfaContinuesAfterTheLoginTokenWasConsumed(): void
    {
        if (!class_exists(Schema::class)) {
            $this->markTestSkipped('Filament 3 has no built-in MFA for the login page.');
        }

        $user = $this->createUser();
        $mock = $this->bindSdk(new Response(200, [], '{"status":"ok","host":"example.test"}'));
        $panel = Filament::getCurrentPanel()->multiFactorAuthentication(new MultiFactor());

        $component = Livewire::test($panel->getLoginRouteAction())
            ->set('data.email', $user->email)
            ->set('data.password', 'valid-password')
            ->set('data.yandexCaptcha', 'login-token')
            ->call('authenticate')->assertHasNoErrors()
            ->assertSet('data.yandexCaptcha', null);
        $this->assertGuest();
        $this->assertNotNull($component->get('captchaChallengeProof'));

        $component->set('data.multiFactor.fixture.code', 'incorrect')
            ->call('authenticate')->assertHasErrors('data.multiFactor.fixture.code');
        $this->assertGuest();

        $component->set('data.multiFactor.fixture.code', 'fixture-code')
            ->call('authenticate')->assertHasNoErrors();
        $this->assertAuthenticatedAs($user);
        $this->assertCount(0, $mock);
    }

    public function testLoginRateLimiterStillApplies(): void
    {
        $user = $this->createUser();
        $accepted = new Response(200, [], '{"status":"ok","host":"example.test"}');
        $mock = $this->bindSdk(...array_fill(0, 6, $accepted));
        $component = Livewire::test(Filament::getCurrentPanel()->getLoginRouteAction())
            ->set('data.email', $user->email)
            ->set('data.password', 'wrong-password');

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $component->set('data.yandexCaptcha', "token-$attempt")->call('authenticate')
                ->assertHasErrors('data.email');
        }

        $component->set('data.yandexCaptcha', 'final-token')
            ->set('data.password', 'valid-password')->call('authenticate');
        $this->assertGuest();
        $this->assertCount(1, $mock);
    }

    private function createUser(): User
    {
        DatabaseSchema::create('users', function (Blueprint $table): void {
            $table->id();
            $table->string('name')->default('Test user');
            $table->string('email')->unique();
            $table->string('password');
            $table->rememberToken();
            $table->timestamps();
        });
        DatabaseSchema::create('password_reset_tokens', function (Blueprint $table): void {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        return User::create(['email' => 'user@example.test', 'password' => Hash::make('valid-password')]);
    }

    private function fixture(): string
    {
        return class_exists(Schema::class) ? SchemaFixture::class : FormsFixture::class;
    }

    private function bindSdk(Response ...$responses): MockHandler
    {
        $mock = new MockHandler($responses);
        $handler = HandlerStack::create($mock);
        $this->app->instance(
            SmartCaptchaClient::class,
            new SmartCaptchaClient(validationClient: new Client(['handler' => $handler])),
        );

        return $mock;
    }
}
