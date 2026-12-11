<x-dynamic-component :component="$getFieldWrapperView()" :field="$field">
    @if (! $isDisabled())
        @if (blank($getClientKey()))
            <p class="text-sm text-danger-600 dark:text-danger-400" role="status">
                {{ __('yandex-captcha-filament::validation.config_error') }}
            </p>
        @else
            @php
                $asset = \Filament\Support\Facades\FilamentAsset::getAlpineComponentSrc(
                    'smart-captcha',
                    \Tigusigalpa\FilamentYandexCaptcha\FilamentYandexCaptchaServiceProvider::ASSET_PACKAGE,
                );
                $widget = [
                    'path' => $getStatePath(),
                    'options' => $getWidgetOptions(),
                    'hideAfterValidation' => $shouldHideAfterValidation(),
                    'callbacks' => [
                        'success' => $getCallback(),
                        'error' => $getErrorCallback(),
                        'network' => $getNetworkErrorCallback(),
                    ],
                ];
                $messages = \Illuminate\Support\Arr::only(
                    __('yandex-captcha-filament::validation'),
                    ['expired', 'network', 'load_error', 'cancelled'],
                );
            @endphp

            <div
                wire:key="yandex-captcha-{{ $getStatePath() }}-{{ sha1(json_encode($widget, JSON_THROW_ON_ERROR)) }}"
                x-load
                x-load-src="{{ $asset }}"
                x-data="smartCaptcha(@js($widget))"
                class="w-full max-w-full"
            >
                <div
                    wire:ignore
                    x-ref="container"
                    x-show="!hideAfterValidation || !token"
                    style="color-scheme: {{ $getTheme() === 'dark' ? 'dark' : 'light' }}"
                ></div>

                <div class="text-sm text-gray-600 dark:text-gray-300" role="status">
                    <span x-show="loading">{{ __('yandex-captcha-filament::validation.loading') }}</span>
                    <span x-text="@js($messages)[message] ?? ''"></span>
                </div>

                <button
                    type="button"
                    x-show="retryable"
                    x-cloak
                    x-on:click="mount()"
                    class="text-sm underline"
                >{{ __('yandex-captcha-filament::validation.retry') }}</button>
            </div>
        @endif
    @endif
</x-dynamic-component>
