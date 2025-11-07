# Доска объявлений PHP

Простая и функциональная доска объявлений на PHP с собственной системой маршрутизации и шаблонизатором.

![Главная страница](image.jpg)

## Возможности

- Создание и редактирование объявлений
- Регистрация и авторизация пользователей
- Категории объявлений
- Поиск по категориям
- Пагинация

## Технологии

- **Backend:** PHP
- **Database:** MySQL
- **Frontend:** HTML5, CSS3, JavaScript
- **Архитектура:** Custom MVC-like router

## Установка

### 1. Клонирование репозитория

Сайт должен находиться в директории корня или виртуального хоста веб сервера
(C:\xammp\htdocs или /var/www/html по умолчанию)

```bash
git clone --depth 1 https://github.com/fieldempty/bulletin-php.git
cd bulletin-php
```

### 2. Создайте / отредактируйте .env файл

```bash
DB_HOST=localhost:3307
DB_USER=your_username
DB_PASS=your_password
DB_NAME=bulletin
```

### 3. Импортируйте тестовую базу данных

```
mysql -u root -p < test_bulletin.sql
```
Все пользователи имеют `password` по умолчанию.

## Лицензия

Этот проект распространяется под лицензией GPL v3. Смотрите файл LICENSE для подробностей.
