<?php

declare(strict_types=1);

use Filament\Auth\Pages\Login;

require __DIR__ . '/../vendor/autoload.php';

$major = class_exists(Login::class) ? 'Schema' : 'Forms';
$paths = [
    'src/FilamentYandexCaptchaPlugin.php',
    'src/FilamentYandexCaptchaServiceProvider.php',
    'src/Forms',
    'src/Rules',
    "src/Pages/Auth/{$major}",
];

passthru(
    escapeshellarg(PHP_BINARY) . ' vendor/bin/phpstan analyse --level=8 --memory-limit=512M ' . implode(' ', $paths),
    $status,
);
exit($status);
