<?php

declare(strict_types=1);

namespace App\Filament\Resources\FeedbackResource\Pages;

use App\Filament\Resources\FeedbackResource;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Pages\CreateRecord;
use Tigusigalpa\FilamentYandexCaptcha\Forms\Components\YandexCaptcha;

/**
 * Example: Advanced form with customized Yandex SmartCaptcha
 */
class CreateFeedback extends CreateRecord
{
    protected static string $resource = FeedbackResource::class;

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Contact Information')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->label('Full Name')
                            ->required()
                            ->maxLength(255),

                        Forms\Components\TextInput::make('email')
                            ->label('Email Address')
                            ->email()
                            ->required()
                            ->maxLength(255),

                        Forms\Components\TextInput::make('phone')
                            ->label('Phone Number')
                            ->tel()
                            ->maxLength(20),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Feedback')
                    ->schema([
                        Forms\Components\Select::make('category')
                            ->label('Category')
                            ->options([
                                'bug' => 'Bug Report',
                                'feature' => 'Feature Request',
                                'question' => 'Question',
                                'other' => 'Other',
                            ])
                            ->required(),

                        Forms\Components\Textarea::make('message')
                            ->label('Your Message')
                            ->required()
                            ->rows(6)
                            ->maxLength(2000),
                    ]),

                Forms\Components\Section::make('Verification')
                    ->schema([
                        // Advanced Yandex SmartCaptcha configuration
                        YandexCaptcha::make('captcha')
                            ->label('Please verify you are human')
                            ->language('en') // Set language
                            ->theme('light') // Set theme (light or dark)
                            ->hideAfterValidation() // Hide after successful validation
                            ->callback('onCaptchaSuccess') // JavaScript callback
                            ->errorCallback('onCaptchaError') // Error callback
                            ->required(),
                    ]),
            ]);
    }
}
