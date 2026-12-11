<?php

declare(strict_types=1);

namespace App\Filament\Resources\NewsletterResource\Pages;

use App\Filament\Resources\NewsletterResource;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Pages\CreateRecord;
use Tigusigalpa\FilamentYandexCaptcha\Forms\Components\YandexCaptcha;

/**
 * Example: Newsletter subscription form with invisible captcha
 */
class CreateNewsletter extends CreateRecord
{
    protected static string $resource = NewsletterResource::class;

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('email')
                    ->label('Email Address')
                    ->email()
                    ->required()
                    ->maxLength(255)
                    ->unique('newsletter_subscribers', 'email'),

                Forms\Components\Checkbox::make('terms')
                    ->label('I agree to receive newsletters')
                    ->required(),

                // Invisible captcha - validates automatically on form submit
                YandexCaptcha::make('captcha')
                    ->invisible() // Enable invisible mode
                    ->hideAfterValidation() // Hide after validation
                    ->required(),
            ]);
    }
}
