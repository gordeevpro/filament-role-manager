![Role Manager для Filament от Gordeev.Pro](docs/cover.jpg)

# Role Manager для Filament

Управление ролями и правами доступа на базе `spatie/laravel-permission` прямо из панели Filament: понятная матрица прав по разделам и автоматическая синхронизация разрешений через Artisan.

**Filament 5** · Laravel 13 · PHP 8.4+ · Spatie Permission 8 · Apache-2.0 · [English documentation](README.md)

| Светлая тема | Тёмная тема |
| --- | --- |
| [![Матрица прав ролей в светлой теме](docs/preview.png)](docs/preview.png) | [![Матрица прав ролей в тёмной теме](docs/dark.png)](docs/dark.png) |

[Мобильная версия интерфейса](docs/mobile.png)

## Установка

Установите пакет через Composer и опубликуйте ассеты Filament:

```sh
composer require gordeevpro/filament-role-manager
php artisan filament:assets
```

## Настройка

1. Настройте `spatie/laravel-permission` 8: выполните его миграции, подключите трейт `HasRoles` к модели пользователя и проверьте, что `guard` совпадает с гвардом вашей панели Filament.
2. Зарегистрируйте ресурс `RoleResource` в провайдере панели (перед выкладкой в продакшен проверьте политики доступа к ролям):

```php
use GordeevPro\StarterKit\Filament\Roles\RoleResource;

return $panel
    ->resources([
        RoleResource::class,
    ]);
```

3. Синхронизируйте права панели с помощью встроенной команды (подставьте идентификатор вашей панели вместо `admin`):

```sh
php artisan gordeev:permissions --panel=admin
```

Команда автоматически соберёт права для ресурсов, страниц и виджетов панели и выдаст роли `super-admin` полный доступ.

## Проверка работы

Откройте раздел «Роли» сначала под администратором, а затем под пользователем с ограниченными правами. Убедитесь, что переключение прав по разделам корректно сохраняется и ограничивает доступ к нужным страницам и действиям.

## Совместимость

Пакет проверен автономно на Filament 5.11.4, Laravel 13, Spatie Laravel Permission 8 и PHP 8.4+. Он не требует установки Gordeev Starter Kit целиком и сохраняет пространство имён `GordeevPro\StarterKit` для совместимости с существующими проектами.

## Поддержка проекта

Пакет распространяется бесплатно под лицензией Apache 2.0. Если он экономит время вашей команде в продакшене, поддержать выпуск обновлений совместимости и развитие документации можно на Boosty:

[![Поддержать на Boosty](https://img.shields.io/badge/%D0%9F%D0%BE%D0%B4%D0%B4%D0%B5%D1%80%D0%B6%D0%B0%D1%82%D1%8C_%D0%BD%D0%B0-Boosty-F15F2C?style=for-the-badge&logo=boosty&logoColor=white)](https://boosty.to/gordeevpro)

[Лицензия Apache-2.0](LICENSE.md) · [Gordeev.Pro](https://gordeev.pro)
