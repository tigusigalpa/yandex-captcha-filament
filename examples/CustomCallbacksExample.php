<?php

declare(strict_types=1);

namespace App\Filament\Resources\SupportResource\Pages;

use App\Filament\Resources\SupportResource;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Pages\CreateRecord;
use Tigusigalpa\FilamentYandexCaptcha\Forms\Components\YandexCaptcha;

/**
 * Example: Form with custom JavaScript callbacks for captcha events
 * 
 * Add this to your view or layout:
 * 
 * <script>
 *     function onCaptchaSuccess() {
 *         document.documentElement.dataset.captchaComplete = 'true';
 *         // You can show a success message or enable submit button
 *     }
 *     
 *     function onCaptchaError() {
 *         console.error('Captcha verification failed!');
 *         // You can show an error message
 *     }
 *     
 *     function onNetworkError() {
 *         console.error('Network error during captcha verification!');
 *         // You can show a network error message
 *     }
 * </script>
 */
class CreateSupport extends CreateRecord
{
    protected static string $resource = SupportResource::class;

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('subject')
                    ->label('Subject')
                    ->required()
                    ->maxLength(255),

                Forms\Components\Textarea::make('description')
                    ->label('Description')
                    ->required()
                    ->rows(5)
                    ->maxLength(2000),

                Forms\Components\Select::make('priority')
                    ->label('Priority')
                    ->options([
                        'low' => 'Low',
                        'medium' => 'Medium',
                        'high' => 'High',
                        'urgent' => 'Urgent',
                    ])
                    ->required(),

                // Captcha with custom callbacks
                YandexCaptcha::make('captcha')
                    ->label('Verification')
                    ->callback('onCaptchaSuccess') // Called when captcha is verified
                    ->errorCallback('onCaptchaError') // Called on captcha error
                    ->networkErrorCallback('onNetworkError') // Called on network error
                    ->required(),
            ]);
    }
}
