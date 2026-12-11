# Yandex SmartCaptcha для Filament

[![CI](https://github.com/tigusigalpa/yandex-captcha-filament/actions/workflows/ci.yml/badge.svg)](https://github.com/tigusigalpa/yandex-captcha-filament/actions/workflows/ci.yml)
[![MIT](https://img.shields.io/badge/license-MIT-blue.svg)](LICENSE)

[English](README.md)

![Yandex SmartCaptcha в форме Filament](https://github.com/user-attachments/assets/e2c28d1a-a4f1-424e-9529-8c9e707467ea)

Плагин добавляет поле SmartCaptcha в формы Filament и позволяет включать проверку на стандартных страницах аутентификации. Токен проверяется на сервере через [PHP SDK Yandex SmartCaptcha](https://github.com/tigusigalpa/yandex-smartcaptcha-php). Для PHP и Laravel без Filament установи SDK напрямую.

## Установка

```sh
composer require tigusigalpa/yandex-captcha-filament
php artisan filament:assets
```

Создай капчу в Yandex Cloud, укажи домены сайта и добавь в окружение клиентский и серверный ключи. Для проверки хоста на сервере задай список ожидаемых доменов через запятую. [Быстрый старт Yandex Cloud](https://yandex.cloud/ru/docs/smartcaptcha/quickstart)

```dotenv
YANDEX_CAPTCHA_CLIENT_KEY=
YANDEX_CAPTCHA_SECRET_KEY=
YANDEX_CAPTCHA_EXPECTED_HOSTS=example.com,www.example.com
```

Если параметры плагина не заданы, он читает ключи и ожидаемые домены из конфигурации SDK. После изменения переменных окружения пересобери кеш конфигурации командой `php artisan config:cache`, если приложение его использует. Конфигурацию плагина можно опубликовать через `php artisan vendor:publish --tag=yandex-captcha-filament-config`.

Проверенные версии перечислены в [матрице совместимости](docs/filament-compatibility.md). При обновлении существующего приложения смотри [руководство по миграции](docs/UPGRADE.md).

## Поле в форме

```php
use Tigusigalpa\FilamentYandexCaptcha\Forms\Components\YandexCaptcha;

YandexCaptcha::make('captcha')
    ->language('ru')
    ->columnSpanFull();
```

Поле обязательно по умолчанию. В стандартных действиях Filament токен проверяется перед выполнением действия. В собственном Livewire-методе вызови `$this->form->getState()` перед сохранением или другой защищаемой операцией. Поле исключает токен из полученных данных.

При условном скрытии или отключении поля проверка пропускается. Определяй эти условия по доверенным данным на сервере.

## Защита стандартных страниц панели

```php
use Filament\Panel;
use Tigusigalpa\FilamentYandexCaptcha\FilamentYandexCaptchaPlugin;

public function panel(Panel $panel): Panel
{
    return $panel
        ->id('admin')
        ->path('admin')
        ->plugin(FilamentYandexCaptchaPlugin::make()
            ->login()
            ->registration()
            ->passwordReset());
}
```

Настройки действуют в пределах той панели, где зарегистрирован плагин. `passwordReset()` защищает запрос ссылки. Для страницы ввода нового пароля отдельно добавь `->resetPassword()`. Если в панели уже заданы маршруты аутентификации, подключай плагин после них. Для своих страниц добавь поле прямо в форму. В [примерах](examples/README.md) есть отдельные сигнатуры для Filament 3 и 5.

## Невидимая капча

Включается через `->invisible()` у поля или плагина. Виджет перехватывает отправку обычной формы `wire:submit` и продолжает то же действие после получения токена. Это подходит для стандартных страниц аутентификации и собственных Livewire-форм с обычной кнопкой отправки. Для кнопок действий, которые вызывают метод напрямую, используй видимую капчу.

`->shieldPosition('bottom-left')` меняет положение уведомления об обработке данных. При использовании `->hideShield()` размести уведомление самостоятельно. В тестовом окружении `->testMode()` заставляет виджет показывать задание при каждой попытке. Сервер по-прежнему проверяет выданный токен. [Документация Yandex Cloud](https://yandex.cloud/ru/docs/smartcaptcha/concepts/widget-methods)

Если скрипт не загружается, запусти `php artisan filament:assets` и проверь запрос к опубликованному файлу. Проверь также блокировки CSP и доступность домена SmartCaptcha. [Настройка безопасности](docs/filament-security.md)

## Дополнительные параметры

| Переменная окружения | Назначение |
|---|---|
| `YANDEX_CAPTCHA_LANGUAGE` | Язык виджета. По умолчанию `en`. Доступны `ru`, `en`, `be`, `kk`, `tt`, `uk`, `uz` и `tr`. |
| `YANDEX_CAPTCHA_THEME` | Цветовая схема контейнера поля. По умолчанию `light`. |
| `YANDEX_CAPTCHA_TEST_MODE` | Значение `test` показывает задание при каждой попытке в окружении разработки. |
| `YANDEX_CAPTCHA_LOGGING` | Запись ошибок провайдера в серверный журнал. По умолчанию выключено. |
| `YANDEX_CAPTCHA_LOG_CHANNEL` | Канал журнала Laravel. По умолчанию `stack`. |

Через `php artisan vendor:publish --tag=<tag>` можно опубликовать переводы с тегом `yandex-captcha-filament-translations` или представление поля с тегом `yandex-captcha-filament-views`.

Для собственного валидатора Laravel в приложении с Filament доступно правило `YandexCaptchaRule`. Если в этом валидаторе токен обязателен, добавь правило `required`.

## Проверки

```sh
composer test
composer phpstan
composer cs-check
node tests/Browser/run.mjs
```

Если Chromium отсутствует в PATH, укажи путь к исполняемому файлу через `CHROMIUM_PATH`. В тестах используются локальные заглушки ответов Yandex.

Инструкции по внесению изменений доступны в [CONTRIBUTING.md](CONTRIBUTING.md). Ошибки с шагами воспроизведения можно отправить в [GitHub Issues](https://github.com/tigusigalpa/yandex-captcha-filament/issues).
