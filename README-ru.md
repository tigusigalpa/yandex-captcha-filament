# Yandex SmartCaptcha для Filament

![Yandex SmartCaptcha for Filament](https://i.postimg.cc/WbJTT36M/yandex-smartcaptcha-for-laravel-filament.jpg)

[![CI](https://github.com/tigusigalpa/yandex-captcha-filament/actions/workflows/ci.yml/badge.svg)](https://github.com/tigusigalpa/yandex-captcha-filament/actions/workflows/ci.yml)
[![CodeQL](https://github.com/tigusigalpa/yandex-captcha-filament/actions/workflows/codeql.yml/badge.svg)](https://github.com/tigusigalpa/yandex-captcha-filament/actions/workflows/codeql.yml)
[![Codecov](https://codecov.io/gh/tigusigalpa/yandex-captcha-filament/graph/badge.svg)](https://app.codecov.io/gh/tigusigalpa/yandex-captcha-filament)
[![Последний релиз на Packagist](https://img.shields.io/packagist/v/tigusigalpa/yandex-captcha-filament)](https://packagist.org/packages/tigusigalpa/yandex-captcha-filament)
[![Загрузки с Packagist](https://img.shields.io/packagist/dt/tigusigalpa/yandex-captcha-filament)](https://packagist.org/packages/tigusigalpa/yandex-captcha-filament)
[![MIT](https://img.shields.io/badge/license-MIT-blue.svg)](LICENSE)

[English](README.md)

![Yandex SmartCaptcha в форме Filament](https://github.com/user-attachments/assets/e2c28d1a-a4f1-424e-9529-8c9e707467ea)

Если боты отправляют формы или перебирают пароли, подключи Yandex SmartCaptcha там, где нужна проверка. Можно добавить поле в одну форму Filament или защитить стандартные страницы входа, регистрации и восстановления пароля. Laravel проверяет токен при отправке формы. Серверный ключ остаётся на сервере, а данные для сохранения приходят без токена капчи. В приложение без Filament можно подключить сам SDK. [Yandex SmartCaptcha PHP SDK](https://github.com/tigusigalpa/yandex-smartcaptcha-php)

[Установка](#установка) · [Поле в форме](#поле-в-форме) · [Защита панели](#защита-стандартных-страниц-панели) · [Невидимая капча](#невидимая-капча) · [Решение проблем](#решение-проблем)

## Установка

Инструкция относится к версии 2.x. Совместимые версии Filament, Laravel и PHP подбирает Composer. Сочетания, которые прогоняет тестовая матрица, перечислены отдельно. [Совместимость](docs/filament-compatibility.md)

```sh
composer require "tigusigalpa/yandex-captcha-filament:^2.0"
php artisan filament:assets
```

Создай капчу в Yandex Cloud и укажи домены, на которых будет работать виджет. Добавь в окружение клиентский ключ для браузера и отдельный серверный ключ для Laravel. В `YANDEX_CAPTCHA_EXPECTED_HOSTS` перечисли через запятую имена хостов, которые Laravel должен принять после проверки токена. [Быстрый старт Yandex Cloud](https://yandex.cloud/ru/docs/smartcaptcha/quickstart)

```dotenv
YANDEX_CAPTCHA_CLIENT_KEY=
YANDEX_CAPTCHA_SECRET_KEY=
YANDEX_CAPTCHA_EXPECTED_HOSTS=example.com,www.example.com
```

Если SDK уже настроен в приложении, плагин возьмёт из него ключи и список хостов для тех параметров, которые ты оставил незаполненными. Если на сервере включён кеш конфигурации, после изменения переменных окружения снова запусти `php artisan config:cache`.

При обновлении с 1.x заново опубликуй ассеты и проверь, читает ли код приложения токен капчи из данных формы. [Руководство по миграции](docs/UPGRADE.md)

## Поле в форме

```php
use Tigusigalpa\FilamentYandexCaptcha\Forms\Components\YandexCaptcha;

YandexCaptcha::make('captcha')
    ->language('ru')
    ->columnSpanFull();
```

Поле обязательно по умолчанию. При стандартной отправке формы Filament проверит токен перед выполнением действия. В своём Livewire-методе вызови `$this->form->getState()` перед записью в базу или отправкой сообщения. В возвращённом массиве будут данные формы без поля капчи.

Скрывай или отключай поле, когда действие действительно можно выполнять без капчи. Условие рассчитывай на сервере по доверенным данным.

## Защита стандартных страниц панели

В провайдере панели включи проверку только для нужных страниц. Например, в закрытой админке достаточно защитить вход, если учётные записи создаёт администратор. В примере ниже также защищены регистрация и запрос ссылки для сброса пароля.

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

| Метод плагина | Что защищает |
|---|---|
| `login()` | Отправку формы входа |
| `registration()` | Создание аккаунта на стандартной странице регистрации |
| `passwordReset()` | Запрос ссылки для сброса пароля |
| `resetPassword()` | Установку нового пароля после перехода по ссылке |

Настройки каждой панели независимы. Если её маршруты аутентификации уже заданы, зарегистрируй плагин после них. На своей странице добавь `YandexCaptcha::make('captcha')` в схему формы и сохрани существующий метод отправки. [Примеры для Filament 3 и 5](examples/README.md)

## Невидимая капча

Включается через `->invisible()` у поля или плагина. Виджет ждёт отправки формы с `wire:submit`. После получения токена продолжается то же действие, а Laravel проверяет токен на сервере. Так работают стандартные страницы аутентификации и собственные формы Livewire с `wire:submit`. Для кнопки, которая вызывает метод Livewire напрямую, выбери видимую капчу.

`->shieldPosition('bottom-left')` меняет положение уведомления об обработке данных. При использовании `->hideShield()` размести уведомление самостоятельно. В тестовом окружении `->testMode()` заставляет виджет показывать задание при каждой попытке. Сервер по-прежнему проверяет выданный токен. [Документация Yandex Cloud](https://yandex.cloud/ru/docs/smartcaptcha/concepts/widget-methods)

## Дополнительные параметры

| Переменная окружения | Назначение |
|---|---|
| `YANDEX_CAPTCHA_LANGUAGE` | Язык виджета. По умолчанию `en`. Доступны `ru`, `en`, `be`, `kk`, `tt`, `uk`, `uz` и `tr`. |
| `YANDEX_CAPTCHA_THEME` | Цветовая схема контейнера поля. По умолчанию `light`. |
| `YANDEX_CAPTCHA_TEST_MODE` | Значение `test` показывает задание при каждой попытке в окружении разработки. |
| `YANDEX_CAPTCHA_LOGGING` | Запись ошибок провайдера в серверный журнал. По умолчанию выключено. |
| `YANDEX_CAPTCHA_LOG_CHANNEL` | Канал журнала Laravel. По умолчанию `stack`. |

Опубликуй файл конфигурации с тегом `yandex-captcha-filament-config`, переводы с тегом `yandex-captcha-filament-translations` или шаблон поля с тегом `yandex-captcha-filament-views`. Команда для каждого тега одинакова — `php artisan vendor:publish --tag=<tag>`.

Для собственного валидатора Laravel в приложении с Filament доступно правило `YandexCaptchaRule`. Если в этом валидаторе токен обязателен, добавь правило `required`.

## Решение проблем

| Что происходит | Что проверить |
|---|---|
| Виджет завис на загрузке | Запусти `php artisan filament:assets` и проверь, загружается ли опубликованный JS-файл и доступен ли домен SmartCaptcha из браузера. |
| Сервер отклоняет каждый токен | Убедись, что ключи от одной капчи, домен разрешён в Yandex Cloud, а хост указан в `YANDEX_CAPTCHA_EXPECTED_HOSTS`. |
| При повторной отправке капча появляется снова | Токен одноразовый. Поле сбрасывается после серверной проверки. Перед следующей отправкой пройди новую проверку. |
| Невидимая капча не запускается | Проверь, что кнопка отправляет форму с `wire:submit`. Для кнопки с прямым вызовом метода используй видимую капчу. |

Для приложения за обратным прокси или с ограничениями CSP смотри [руководство по развёртыванию](docs/filament-security.md).

## Проверки

```sh
composer test
composer phpstan
composer cs-check
node tests/Browser/run.mjs
```

Если Chromium отсутствует в PATH, укажи путь к исполняемому файлу через `CHROMIUM_PATH`. В тестах используются локальные заглушки ответов Yandex.

Бейдж CodeQL ведёт к проверке кода в GitHub Actions. Codecov показывает покрытие после загрузки отчётов. Чтобы отправлять отчёты из своего форка, подключи репозиторий в Codecov и сохрани токен загрузки в секрете GitHub Actions `CODECOV_TOKEN`. [Codecov Action](https://github.com/codecov/codecov-action)

Инструкции по внесению изменений доступны в [CONTRIBUTING.md](CONTRIBUTING.md). Ошибки с шагами воспроизведения можно отправить в [GitHub Issues](https://github.com/tigusigalpa/yandex-captcha-filament/issues).
