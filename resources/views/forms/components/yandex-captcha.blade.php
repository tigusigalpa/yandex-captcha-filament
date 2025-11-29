<x-dynamic-component :component="$getFieldWrapperView()" :field="$field">
    <div
        x-data="{
            state: $wire.{{ $applyStateBindingModifiers("\$entangle('{$getStatePath()}')") }},
            widgetId: null,
            isLoaded: false,
            init() {
                this.loadCaptcha();
            },
            loadCaptcha() {
                if (typeof window.smartCaptcha === 'undefined') {
                    setTimeout(() => this.loadCaptcha(), 100);
                    return;
                }

                const container = this.$refs.captchaContainer;
                if (!container) return;

                const config = {
                    sitekey: '{{ $getClientKey() }}',
                    hl: '{{ $getLanguage() }}',
                    @if($getCallback())
                    callback: (token) => {
                        this.state = token;
                        {{ $getCallback() }}(token);
                    },
                    @else
                    callback: (token) => {
                        this.state = token;
                    },
                    @endif
                    @if($getErrorCallback())
                    'error-callback': {{ $getErrorCallback() }},
                    @endif
                    @if($getNetworkErrorCallback())
                    'network-error-callback': {{ $getNetworkErrorCallback() }},
                    @endif
                    test: '{{ $getTestMode() }}',
                    invisible: {{ $isInvisible() ? 'true' : 'false' }},
                    @if($shouldHideAfterValidation())
                    'hide-after-validation': true,
                    @endif
                };

                try {
                    this.widgetId = window.smartCaptcha.render(container, config);
                    this.isLoaded = true;
                } catch (error) {
                    console.error('Failed to render Yandex SmartCaptcha:', error);
                }
            },
            reset() {
                if (this.widgetId !== null && window.smartCaptcha) {
                    window.smartCaptcha.reset(this.widgetId);
                    this.state = null;
                }
            }
        }"
        wire:ignore
    >
        <div x-ref="captchaContainer" class="yandex-captcha-container"></div>
        
        @if($errors->has($getStatePath()))
            <div class="text-sm text-danger-600 dark:text-danger-400 mt-2">
                {{ $errors->first($getStatePath()) }}
            </div>
        @endif
    </div>

    @once
        @push('scripts')
            <script src="https://smartcaptcha.yandexcloud.net/captcha.js?render=onload&onload=onSmartCaptchaReady" defer></script>
            <script>
                function onSmartCaptchaReady() {
                    console.log('Yandex SmartCaptcha is ready');
                }
            </script>
        @endpush

        @push('styles')
            <style>
                .yandex-captcha-container {
                    margin: 0;
                }
                .yandex-captcha-container iframe {
                    max-width: 100%;
                }
            </style>
        @endpush
    @endonce
</x-dynamic-component>
