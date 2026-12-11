<?php

declare(strict_types=1);

namespace App\Filament\Resources\ContactResource\Pages;

use App\Filament\Resources\ContactResource;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Pages\CreateRecord;
use Tigusigalpa\FilamentYandexCaptcha\Forms\Components\YandexCaptcha;

/**
 * Example: Basic contact form with Yandex SmartCaptcha
 */
class CreateContact extends CreateRecord
{
    protected static string $resource = ContactResource::class;

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->label('Name')
                    ->required()
                    ->maxLength(255),

                Forms\Components\TextInput::make('email')
                    ->label('Email')
                    ->email()
                    ->required()
                    ->maxLength(255),

                Forms\Components\Textarea::make('message')
                    ->label('Message')
                    ->required()
                    ->rows(5)
                    ->maxLength(1000),

                // Add Yandex SmartCaptcha
                YandexCaptcha::make('captcha')
                    ->label('Verification')
                    ->required(),
            ]);
    }
}
