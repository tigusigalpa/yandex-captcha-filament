<?php

declare(strict_types=1);

namespace Tigusigalpa\FilamentYandexCaptcha\Tests\Fixtures;

use Filament\Auth\MultiFactor\Contracts\MultiFactorAuthenticationProvider;
use Filament\Forms\Components\TextInput;
use Illuminate\Contracts\Auth\Authenticatable;

class MultiFactor implements MultiFactorAuthenticationProvider
{
    public function isEnabled(Authenticatable $user): bool
    {
        return true;
    }

    public function getId(): string
    {
        return 'fixture';
    }

    public function getLoginFormLabel(): string
    {
        return 'Fixture challenge';
    }

    public function getManagementSchemaComponents(): array
    {
        return [];
    }

    public function getChallengeFormComponents(Authenticatable $user): array
    {
        return [TextInput::make('code')->required()->rule('in:fixture-code')];
    }
}
