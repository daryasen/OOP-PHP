# Мини‑проект ООП на PHP — Товары интернет‑магазина

## Описание
Простой демонстрационный проект, показывающий применение основных инструментов ООП в PHP на примере предметной области «Товары интернет‑магазина».

Реализованы:
- Конструкторы и деструкторы
- Магические методы: `__construct`, `__destruct`, `__toString`, `__debugInfo`, `__clone`, `__sleep`, `__wakeup`
- Наследование от абстрактного класса `Product` (`ElectronicProduct`, `ClothingProduct`)
- Абстрактные методы в `Product`
- Интерфейсы `Shippable`, `Discountable`
- Трейты `LoggerTrait`, `ValidationTrait`
- Анонимный класс в `index.php` (генератор тестовых товаров)
- Ключевое слово `final` (`OrderNumberGenerator`)
- Клонирование объектов (включая глубокое клонирование производителя)
- Сериализация через `serialize()`/`unserialize()` с `__sleep`/`__wakeup`

## Структура
```
OOP/
  src/
    Models/
    Interfaces/
    Traits/
  index.php
  README.md
```

## Запуск
- Через CLI: выполните команду `/Applications/MAMP/bin/php/php8.5.0/bin/php index.php` в папке `oop-php-project`.
- Через MAMP/браузер:
  - стандартный порт 8888: `http://localhost:8888/php/oop-php-project/index.php`
  - если Apache на порту 80: `http://localhost/php/oop-php-project/index.php`

## Документация PHP
- Классы и объекты: https://www.php.net/manual/ru/language.oop5.php
- Сериализация объектов: https://www.php.net/manual/ru/language.oop5.serialization.php

## Как открыть в MAMP (macOS)
- Запустите приложение MAMP и нажмите «Start Servers».
- Откройте в браузере URL:
  - если используется стандартный порт MAMP: `http://localhost:8888/php/oop-php-project/index.php`
  - если порт веб‑сервера — 80: `http://localhost/php/oop-php-project/index.php`
- Альтернатива (CLI): выполните в каталоге `oop-php-project` команду \
  `/Applications/MAMP/bin/php/php8.5.0/bin/php index.php`

## Как открыть в XAMPP (Windows)
- Скопируйте папку проекта в:
C:\xampp\htdocs\oop-php-project
- Запустите Apache в XAMPP Control Panel.
- Откройте в браузере:
http://localhost/oop-php-project/index.php

## Если «не удаётся получить доступ к сайту»
- Убедитесь, что в MAMP включены серверы (кнопка «Start Servers» зелёная).
- Проверьте порт Apache в MAMP → Preferences → Ports:
  - по умолчанию `Apache: 8888`, `MySQL: 8889`;
  - если вернули на стандартный порт `80`, используйте `http://localhost/php/oop-php-project/index.php`.
- Проверьте, что URL набран полностью: \
  `http://localhost:8888/php/oop-php-project/index.php` (без опечаток).
- Попробуйте `http://127.0.0.1:8888/php/oop-php-project/index.php` (иногда помогает при проблемах с `localhost`).
- Откройте стартовую страницу MAMP для проверки: `http://localhost:8888/MAMP/`.
- Отключите VPN и убедитесь, что брандмауэр/прокси не блокируют `localhost`.
- Быстрая проверка через терминал (должно показывать HTTP 200):
  - `curl -I http://localhost:8888/`
- Если порт занят, в MAMP → Preferences → Ports нажмите «Set to default Apache & MySQL ports», либо укажите свободные порты и перезапустите.
# Мини‑проект ООП на PHP — Товары интернет‑магазина

## Описание
Простой демонстрационный проект, показывающий применение основных инструментов ООП в PHP на примере предметной области «Товары интернет‑магазина».

Реализованы:
- Конструкторы и деструкторы
- Магические методы: `__construct`, `__destruct`, `__toString`, `__debugInfo`, `__clone`, `__sleep`, `__wakeup`
- Наследование от абстрактного класса `Product` (`ElectronicProduct`, `ClothingProduct`)
- Абстрактные методы в `Product`
- Интерфейсы `Shippable`, `Discountable`
- Трейты `LoggerTrait`, `ValidationTrait`
- Анонимный класс в `index.php` (генератор тестовых товаров)
- Ключевое слово `final` (`OrderNumberGenerator`)
- Клонирование объектов (включая глубокое клонирование производителя)
- Сериализация через `serialize()`/`unserialize()` с `__sleep`/`__wakeup`

## Структура
```
OOP/
  src/
    Models/
    Interfaces/
    Traits/
  index.php
  README.md
```

## Запуск
- Через CLI: выполните команду `/Applications/MAMP/bin/php/php8.5.0/bin/php index.php` в папке `oop-php-project`.
- Через MAMP/браузер:
  - стандартный порт 8888: `http://localhost:8888/php/oop-php-project/index.php`
  - если Apache на порту 80: `http://localhost/php/oop-php-project/index.php`

## Документация PHP
- Классы и объекты: https://www.php.net/manual/ru/language.oop5.php
- Сериализация объектов: https://www.php.net/manual/ru/language.oop5.serialization.php

## Как открыть в MAMP (macOS)
- Запустите приложение MAMP и нажмите «Start Servers».
- Откройте в браузере URL:
  - если используется стандартный порт MAMP: `http://localhost:8888/php/oop-php-project/index.php`
  - если порт веб‑сервера — 80: `http://localhost/php/oop-php-project/index.php`
- Альтернатива (CLI): выполните в каталоге `oop-php-project` команду \
  `/Applications/MAMP/bin/php/php8.5.0/bin/php index.php`

## Как открыть в XAMPP (Windows)
- Скопируйте папку проекта в:
C:\xampp\htdocs\oop-php-project
- Запустите Apache в XAMPP Control Panel.
- Откройте в браузере:
http://localhost/oop-php-project/index.php

## Если «не удаётся получить доступ к сайту»
- Убедитесь, что в MAMP включены серверы (кнопка «Start Servers» зелёная).
- Проверьте порт Apache в MAMP → Preferences → Ports:
  - по умолчанию `Apache: 8888`, `MySQL: 8889`;
  - если вернули на стандартный порт `80`, используйте `http://localhost/php/oop-php-project/index.php`.
- Проверьте, что URL набран полностью: \
  `http://localhost:8888/php/oop-php-project/index.php` (без опечаток).
- Попробуйте `http://127.0.0.1:8888/php/oop-php-project/index.php` (иногда помогает при проблемах с `localhost`).
- Откройте стартовую страницу MAMP для проверки: `http://localhost:8888/MAMP/`.
- Отключите VPN и убедитесь, что брандмауэр/прокси не блокируют `localhost`.
- Быстрая проверка через терминал (должно показывать HTTP 200):
  - `curl -I http://localhost:8888/`
- Если порт занят, в MAMP → Preferences → Ports нажмите «Set to default Apache & MySQL ports», либо укажите свободные порты и перезапустите.
