<?php

declare(strict_types=1);

namespace Tigusigalpa\FilamentYandexCaptcha\Pages\Auth\Schema;

use Filament\Auth\Http\Responses\Contracts\LoginResponse;
use Filament\Auth\Pages\Login as BaseLogin;
use Filament\Schemas\Schema;
use Livewire\Attributes\Locked;
use Tigusigalpa\FilamentYandexCaptcha\FilamentYandexCaptchaPlugin;

class Login extends BaseLogin
{
    #[Locked]
    public ?string $captchaChallengeProof = null;

    private bool $validatedLoginForm = false;

    public function authenticate(): ?LoginResponse
    {
        try {
            $response = parent::authenticate();

            if ($this->validatedLoginForm) {
                $this->captchaChallengeProof = $this->challengeProof();
            }

            return $response;
        } finally {
            $this->validatedLoginForm = false;
        }
    }

    /**
     * @param array<string, mixed> $data
     * @return array<string, mixed>
     */
    protected function getCredentialsFromFormData(#[\SensitiveParameter] array $data): array
    {
        // Filament only reads credentials after the primary form has passed validation.
        $this->validatedLoginForm = true;

        return parent::getCredentialsFromFormData($data);
    }

    public function form(Schema $form): Schema
    {
        $form = parent::form($form);

        return $form->components([
            ...$form->getComponents(withHidden: true),
            FilamentYandexCaptchaPlugin::get()->captchaField()
                ->hidden(fn (): bool => $this->canContinueChallenge()),
        ]);
    }

    private function canContinueChallenge(): bool
    {
        $proof = $this->challengeProof();

        return $proof !== null
            && $this->captchaChallengeProof !== null
            && hash_equals($this->captchaChallengeProof, $proof);
    }

    private function challengeProof(): ?string
    {
        $challenge = $this->userUndertakingMultiFactorAuthentication;

        if ($challenge === null || $challenge === '') {
            return null;
        }

        $key = config('app.key');

        if (!is_string($key) || $key === '') {
            return null;
        }

        // Bind the CAPTCHA approval to the existing MFA challenge and its login data.
        return hash_hmac('sha256', serialize([
            filament()->getCurrentPanel()?->getId(),
            $challenge,
            $this->data['email'] ?? null,
            $this->data['password'] ?? null,
            $this->data['remember'] ?? false,
        ]), $key);
    }
}
