<div align="center">

# 🛡️ Filament Yandex Captcha

![Yandex SmartCaptcha Filament](https://github.com/user-attachments/assets/e2c28d1a-a4f1-424e-9529-8c9e707467ea)

### Интеграция Yandex SmartCaptcha для Laravel Filament v4

[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)](https://opensource.org/licenses/MIT)
[![PHP Version](https://img.shields.io/badge/PHP-8.1%2B-blue)](https://www.php.net/)
[![Filament Version](https://img.shields.io/badge/Filament-4.x-orange)](https://filamentphp.com/)
[![Laravel](https://img.shields.io/badge/Laravel-10%2B%20%7C%2011%2B%20%7C%2012%2B-red)](https://laravel.com/)

**Защитите свои формы Filament с помощью Yandex SmartCaptcha - современного и удобного решения для защиты от ботов**

[🚀 Быстрый старт](#-быстрый-старт) • [📖 Документация](#-документация) • [💡 Примеры](#-примеры-использования) • [🤝 Участие](#-участие-в-проекте)

---

</div>

## ✨ Возможности

<table>
<tr>
<td width="50%">

### 🎨 **Современно и красиво**

- Бесшовная интеграция с Filament v4
- Поддержка светлой и тёмной темы
- Адаптивный дизайн
- Работает на Alpine.js

</td>
<td width="50%">

### 🔐 **Безопасно и надёжно**

- Автоматическая валидация
- Проверка на стороне сервера
- Токен-аутентификация
- Поддержка ограничения запросов

</td>
</tr>
<tr>
<td width="50%">

### 🌍 **Мультиязычность**

- Поддержка 8 языков
- Простая локализация
- Кастомные переводы
- Готовность к RTL

</td>
<td width="50%">

### ⚙️ **Гибкая настройка**

- Невидимый режим
- Кастомные callback'и
- Тестовые режимы
- Полный доступ к API

</td>
</tr>
</table>

---

## 📋 Содержание

- [Требования](#-требования)
- [Установка](#-установка)
- [Быстрый старт](#-быстрый-старт)
- [Конфигурация](#-конфигурация)
- [Примеры использования](#-примеры-использования)
- [Расширенные возможности](#-расширенные-возможности)
- [Справочник API](#-справочник-api)
- [Решение проблем](#-решение-проблем)
- [Участие в проекте](#-участие-в-проекте)
- [Лицензия](#-лицензия)

---

## 🎯 Требования

| Требование        | Версия                                                                                             |
|-------------------|----------------------------------------------------------------------------------------------------|
| **PHP**           | ^8.1                                                                                               |
| **Laravel**       | ^10.0 \| ^11.0 \| ^12.0                                                                            |
| **Filament**      | ^4.0                                                                                               |
| **Базовый пакет** | [tigusigalpa/yandex-smartcaptcha-php](https://github.com/tigusigalpa/yandex-smartcaptcha-php) ^1.0 |

---

## 📦 Установка

### Шаг 1: Установка через Composer

```bash
composer require tigusigalpa/yandex-captcha-filament
```

### Шаг 2: Публикация конфигурации

```bash
php artisan vendor:publish --tag=yandex-captcha-filament-config
```

Это создаст файл `config/yandex-captcha-filament.php` со всеми доступными опциями.

### Шаг 3: Получение ключей Yandex SmartCaptcha

#### 3.1. Создание аккаунта Yandex Cloud

1. Перейдите в [Консоль Yandex Cloud](https://console.yandex.cloud)
2. Войдите или создайте новый аккаунт
3. Убедитесь, что у вас есть активный платёжный аккаунт (доступен бесплатный тариф)

#### 3.2. Создание капчи

1. Перейдите в сервис **Yandex SmartCaptcha**
2. Нажмите **Создать капчу**
3. Настройте капчу:
    - **Название**: `my-app-captcha` (или любое другое)
    - **Домены**: Добавьте ваш домен (например, `example.com`)
    - **Тип предпроверки**: Флажок или Слайдер
    - **Тип задания**: Текст на картинке
    - **Сложность**: Лёгкая, Средняя или Сложная
4. Нажмите **Создать**

#### 3.3. Копирование ключей

1. Откройте созданную капчу
2. Перейдите на вкладку **Обзор**
3. Скопируйте оба ключа:
    - **Ключ клиента** (для фронтенд-виджета)
    - **Ключ сервера** (для валидации на бэкенде)

### Шаг 4: Настройка окружения

Добавьте в файл `.env`:

```env
YANDEX_CAPTCHA_CLIENT_KEY=ваш-клиентский-ключ
YANDEX_CAPTCHA_SECRET_KEY=ваш-секретный-ключ
YANDEX_CAPTCHA_LANGUAGE=ru
YANDEX_CAPTCHA_THEME=light
```

---

## 🚀 Быстрый старт

### Базовое использование

Добавьте поле капчи в любую форму Filament:

```php
use Tigusigalpa\FilamentYandexCaptcha\Forms\Components\YandexCaptcha;

public static function form(Form $form): Form
{
    return $form
        ->schema([
            TextInput::make('name')
                ->required(),
            
            TextInput::make('email')
                ->email()
                ->required(),
            
            YandexCaptcha::make('captcha')
                ->label('Проверка')
                ->required(),
        ]);
}
```

**Вот и всё!** 🎉 Капча автоматически:

- ✅ Отобразит виджет
- ✅ Проверит ввод пользователя
- ✅ Обработает ошибки
- ✅ Поддержит темы

---

## ⚙️ Конфигурация

### Переменные окружения

```env
# Обязательные
YANDEX_CAPTCHA_CLIENT_KEY=ваш-клиентский-ключ
YANDEX_CAPTCHA_SECRET_KEY=ваш-секретный-ключ

# Опциональные
YANDEX_CAPTCHA_LANGUAGE=ru        # ru, en, be, kk, tt, uk, uz, tr
YANDEX_CAPTCHA_THEME=light        # light, dark
YANDEX_CAPTCHA_TEST_MODE=prod     # prod, force_pass, force_fail
YANDEX_CAPTCHA_LOGGING=false      # Включить логирование ошибок
```

### Файл конфигурации

Файл `config/yandex-captcha-filament.php` предоставляет полный контроль:

```php
return [
    'client_key' => env('YANDEX_CAPTCHA_CLIENT_KEY'),
    'secret_key' => env('YANDEX_CAPTCHA_SECRET_KEY'),
    'language' => env('YANDEX_CAPTCHA_LANGUAGE', 'ru'),
    'theme' => env('YANDEX_CAPTCHA_THEME', 'light'),
    'test_mode' => env('YANDEX_CAPTCHA_TEST_MODE', 'prod'),
    'logging' => [
        'enabled' => env('YANDEX_CAPTCHA_LOGGING', false),
        'channel' => env('YANDEX_CAPTCHA_LOG_CHANNEL', 'stack'),
    ],
];
```

---

## 💡 Примеры использования

### 1️⃣ Форма обратной связи

```php
use Tigusigalpa\FilamentYandexCaptcha\Forms\Components\YandexCaptcha;

public static function form(Form $form): Form
{
    return $form
        ->schema([
            TextInput::make('name')->required(),
            TextInput::make('email')->email()->required(),
            Textarea::make('message')->required()->rows(5),
            
            YandexCaptcha::make('captcha')
                ->label('Проверка безопасности'),
        ]);
}
```

### 2️⃣ Форма входа с капчей

```php
use App\Filament\Pages\Auth\Login as BaseLogin;
use Tigusigalpa\FilamentYandexCaptcha\Forms\Components\YandexCaptcha;

class Login extends BaseLogin
{
    public function form(Form $form): Form
    {
        return $form
            ->schema([
                $this->getEmailFormComponent(),
                $this->getPasswordFormComponent(),
                $this->getRememberFormComponent(),
                
                YandexCaptcha::make('captcha')
                    ->label('Проверка безопасности'),
            ]);
    }
}
```

**Зарегистрируйте в Panel provider:**

```php
->login(Login::class)
```

### 3️⃣ Расширенная конфигурация

```php
YandexCaptcha::make('captcha')
    ->label('Подтвердите, что вы человек')
    ->clientKey('кастомный-клиентский-ключ')  // Переопределить конфиг
    ->secretKey('кастомный-секретный-ключ')   // Переопределить конфиг
    ->language('ru')                           // Установить язык
    ->theme('dark')                            // Установить тему
    ->invisible()                              // Невидимый режим
    ->hideAfterValidation()                    // Скрыть после успеха
    ->callback('onCaptchaSuccess')             // Callback успеха
    ->errorCallback('onCaptchaError')          // Callback ошибки
    ->testMode('force_pass');                  // Тестовый режим
```

### 4️⃣ Невидимая капча

Идеально для подписок на рассылку и простых форм:

```php
YandexCaptcha::make('captcha')
    ->invisible()                    // Без видимого виджета
    ->hideAfterValidation()          // Чистый UI
    ->required();
```

### 5️⃣ Кастомные JavaScript callback'и

```php
YandexCaptcha::make('captcha')
    ->callback('onSuccess')
    ->errorCallback('onError')
    ->networkErrorCallback('onNetworkError');
```

Добавьте JavaScript функции:

```html

<script>
    function onSuccess(token) {
        console.log('Капча пройдена!', token);
        // Ваша логика
    }

    function onError() {
        console.error('Ошибка капчи!');
    }

    function onNetworkError() {
        console.error('Сетевая ошибка!');
    }
</script>
```

---

## 🎨 Расширенные возможности

### Поддерживаемые языки

| Язык             | Код  | Язык            | Код  |
|------------------|------|-----------------|------|
| 🇷🇺 Русский     | `ru` | 🇺🇦 Украинский | `uk` |
| 🇬🇧 Английский  | `en` | 🇺🇿 Узбекский  | `uz` |
| 🇧🇾 Белорусский | `be` | 🇹🇷 Турецкий   | `tr` |
| 🇰🇿 Казахский   | `kk` | 🇷🇺 Татарский  | `tt` |

### Поддержка тем

```php
// Светлая тема (по умолчанию)
YandexCaptcha::make('captcha')->theme('light');

// Тёмная тема
YandexCaptcha::make('captcha')->theme('dark');
```

### Тестовые режимы

Идеально для разработки и тестирования:

```php
// Всегда проходить валидацию
YandexCaptcha::make('captcha')->testMode('force_pass');

// Всегда проваливать валидацию
YandexCaptcha::make('captcha')->testMode('force_fail');

// Обычная работа
YandexCaptcha::make('captcha')->testMode('prod');
```

Или через окружение:

```env
YANDEX_CAPTCHA_TEST_MODE=force_pass
```

### Кастомные сообщения валидации

Опубликуйте переводы:

```bash
php artisan vendor:publish --tag=yandex-captcha-filament-translations
```

Отредактируйте `resources/lang/vendor/yandex-captcha-filament/ru/validation.php`:

```php
return [
    'required' => 'Пожалуйста, пройдите проверку капчи.',
    'failed' => 'Проверка капчи не пройдена.',
    'error' => 'Произошла ошибка при проверке.',
    'config_error' => 'Капча настроена неправильно.',
];
```

### Кастомные представления

Опубликуйте представления для полной кастомизации:

```bash
php artisan vendor:publish --tag=yandex-captcha-filament-views
```

Отредактируйте `resources/views/vendor/yandex-captcha-filament/forms/components/yandex-captcha.blade.php`

---

## 📚 Справочник API

### Методы компонента YandexCaptcha

| Метод                          | Описание                     | Пример                                     |
|--------------------------------|------------------------------|--------------------------------------------|
| `clientKey(string)`            | Установить клиентский ключ   | `->clientKey('key')`                       |
| `secretKey(string)`            | Установить секретный ключ    | `->secretKey('key')`                       |
| `language(string)`             | Установить язык виджета      | `->language('ru')`                         |
| `theme(string)`                | Установить тему (light/dark) | `->theme('dark')`                          |
| `invisible(bool)`              | Включить невидимый режим     | `->invisible()`                            |
| `hideAfterValidation(bool)`    | Скрыть после успеха          | `->hideAfterValidation()`                  |
| `callback(string)`             | Callback успеха              | `->callback('onSuccess')`                  |
| `errorCallback(string)`        | Callback ошибки              | `->errorCallback('onError')`               |
| `networkErrorCallback(string)` | Callback сетевой ошибки      | `->networkErrorCallback('onNetworkError')` |
| `testMode(string)`             | Установить тестовый режим    | `->testMode('force_pass')`                 |

### Правило валидации

Используйте правило валидации отдельно в любой форме Laravel:

```php
use Tigusigalpa\FilamentYandexCaptcha\Rules\YandexCaptchaRule;

$request->validate([
    'captcha' => ['required', new YandexCaptchaRule()],
]);
```

---

## 🔧 Решение проблем

### Виджет капчи не отображается

**Возможные причины:**

1. ❌ **Неверный клиентский ключ**
   ```env
   # Проверьте файл .env
   YANDEX_CAPTCHA_CLIENT_KEY=ваш-правильный-ключ
   ```

2. ❌ **Домен не в белом списке**
    - Перейдите в Консоль Yandex Cloud
    - Добавьте ваш домен в разрешённые
    - Или отключите проверку домена

3. ❌ **Ошибки JavaScript**
    - Откройте консоль браузера (F12)
    - Проверьте наличие ошибок
    - Убедитесь, что блокировщики рекламы не мешают

### Валидация всегда проваливается

**Возможные причины:**

1. ❌ **Неверный секретный ключ**
   ```env
   YANDEX_CAPTCHA_SECRET_KEY=ваш-правильный-секретный-ключ
   ```

2. ❌ **Токен истёк**
    - Токены истекают через 5 минут
    - Пользователь должен пройти капчу перед отправкой

3. ❌ **Проблемы с сетью**
    - Включите логирование для просмотра детальных ошибок:
   ```env
   YANDEX_CAPTCHA_LOGGING=true
   ```
    - Проверьте логи Laravel: `storage/logs/laravel.log`

### Режим разработки

Для тестирования без реальной проверки капчи:

```env
YANDEX_CAPTCHA_TEST_MODE=force_pass
```

⚠️ **Не забудьте вернуть `prod` на продакшене!**

### Получение помощи

- 📖 [Документация Yandex SmartCaptcha](https://yandex.cloud/ru/docs/smartcaptcha/)
- 🐛 [Сообщить о проблеме](https://github.com/tigusigalpa/yandex-captcha-filament/issues)
- 💬 [Обсуждения](https://github.com/tigusigalpa/yandex-captcha-filament/discussions)
- 📧 Email: sovletig@gmail.com

---

## 📁 Структура проекта

```
yandex-captcha-filament/
├── 📂 src/
│   ├── FilamentYandexCaptchaPlugin.php          # Основной плагин
│   ├── FilamentYandexCaptchaServiceProvider.php # Сервис-провайдер
│   ├── 📂 Forms/Components/
│   │   └── YandexCaptcha.php                    # Компонент формы
│   └── 📂 Rules/
│       └── YandexCaptchaRule.php                # Правило валидации
│
├── 📂 resources/
│   ├── 📂 lang/                                 # Переводы
│   │   ├── 📂 en/
│   │   │   └── validation.php
│   │   └── 📂 ru/
│   │       └── validation.php
│   └── 📂 views/                                # Blade шаблоны
│       └── forms/components/
│           └── yandex-captcha.blade.php
│
├── 📂 config/
│   └── yandex-captcha-filament.php              # Конфигурация
│
├── 📂 examples/                                 # Примеры использования
│   ├── BasicFormExample.php
│   ├── AdvancedFormExample.php
│   ├── LoginFormExample.php
│   ├── RegistrationFormExample.php
│   ├── InvisibleCaptchaExample.php
│   └── CustomCallbacksExample.php
│
├── 📄 README.md                                 # Документация (EN)
├── 📄 README-ru.md                              # Документация (RU)
├── 📄 CHANGELOG.md                              # История версий
├── 📄 CONTRIBUTING.md                           # Руководство по участию
├── 📄 LICENSE                                   # Лицензия MIT
└── 📄 composer.json                             # Метаданные пакета
```

---

## 🤝 Участие в проекте

Мы приветствуем вклад в проект! Вот как вы можете помочь:

### Способы участия

- 🐛 **Сообщайте об ошибках** - Открывайте issue
- 💡 **Предлагайте функции** - Делитесь идеями
- 📖 **Улучшайте документацию** - Исправляйте опечатки, добавляйте примеры
- 🔧 **Отправляйте PR** - Исправляйте баги, добавляйте функции

### Настройка для разработки

```bash
# Клонировать репозиторий
git clone https://github.com/tigusigalpa/yandex-captcha-filament.git
cd yandex-captcha-filament

# Установить зависимости
composer install

# Запустить тесты
composer test

# Проверить стиль кода
composer cs-check

# Исправить стиль кода
composer cs-fix

# Запустить статический анализ
composer phpstan
```

### Стандарты кодирования

- ✅ Следуйте PSR-12
- ✅ Добавляйте тесты для новых функций
- ✅ Обновляйте документацию
- ✅ Пишите понятные commit-сообщения

### Процесс Pull Request

1. Сделайте fork репозитория
2. Создайте ветку функции (`git checkout -b feature/amazing-feature`)
3. Закоммитьте изменения (`git commit -m 'Add amazing feature'`)
4. Отправьте в ветку (`git push origin feature/amazing-feature`)
5. Откройте Pull Request

---

## 📄 Лицензия

Этот пакет является программным обеспечением с открытым исходным кодом, лицензированным по [лицензии MIT](LICENSE).

```
MIT License

Copyright (c) 2025 Igor Sazonov

Данная лицензия разрешает лицам, получившим копию данного программного 
обеспечения и сопутствующей документации, безвозмездно использовать 
программное обеспечение без ограничений, включая неограниченное право 
на использование, копирование, изменение, слияние, публикацию, 
распространение, сублицензирование и/или продажу копий программного 
обеспечения.
```

---

## 🙏 Благодарности

- [Yandex Cloud](https://yandex.cloud/) за сервис SmartCaptcha
- [Filament](https://filamentphp.com/) за потрясающую админ-панель
- [Laravel](https://laravel.com/) за фантастический фреймворк
- Всем участникам и пользователям этого пакета

---

## 🔗 Ссылки

- 📦 **Пакет**: [tigusigalpa/yandex-captcha-filament](https://packagist.org/packages/tigusigalpa/yandex-captcha-filament)
- 🐙 **GitHub**: [tigusigalpa/yandex-captcha-filament](https://github.com/tigusigalpa/yandex-captcha-filament)
- 🔧 **Базовый пакет**: [tigusigalpa/yandex-smartcaptcha-php](https://github.com/tigusigalpa/yandex-smartcaptcha-php)
- 📚 **Yandex SmartCaptcha**: [Официальная документация](https://yandex.cloud/ru/docs/smartcaptcha/)
- 🎨 **Filament**: [Официальный сайт](https://filamentphp.com/)

---

## 👨‍💻 Автор

**Игорь Сазонов**

- 🐙 GitHub: [@tigusigalpa](https://github.com/tigusigalpa)
- 📧 Email: sovletig@gmail.com
- 🌐 Сайт: [GitHub Profile](https://github.com/tigusigalpa)

---

## 💖 Поддержка

Если этот пакет оказался полезным, пожалуйста:

- ⭐ **Поставьте звезду** репозиторию
- 🐛 **Сообщайте** об ошибках и проблемах
- 💡 **Предлагайте** новые функции
- 📖 **Улучшайте** документацию
- 🔄 **Делитесь** с другими

---

<div align="center">

**Сделано с ❤️ для сообщества Laravel и Filament**

[⬆ Наверх](#️-filament-yandex-captcha)

</div>
