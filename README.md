# README

---

## Описание
Проект представляет собой реализацию тестового задания по интеграции Amazon FBA Shipping Service.  
Включает модели данных (Order, Buyer), mock‑клиент Amazon FBA, сервис доставки и набор unit‑тестов.

## Структура проекта
- **index.php** — входная точка
- **src/** — классы PHP: Order, Buyer, AmazonFbaShippingService, MockAmazonFbaClient
- **mock/** — JSON‑файлы с тестовыми данными
- **tests/** — PHPUnit‑тесты
- **vendor/** — зависимости Composer
- **phpunit.xml.dist** — конфигурация PHPUnit

## Возможности
- Загрузка данных заказа и покупателя из JSON
- Реализация ShippingServiceInterface согласно заданию
- Генерация tracking number mock‑клиентом
- Валидация входных данных
- Unit‑тестирование позитивных и негативных сценариев

## Установка
```
composer install
```

## Запуск проекта (OpenServer)
Открыть в браузере:
```
http://valigara-fba/
```

## Запуск тестов
```
vendor\bin\phpunit
```

---

## Description
This project is an implementation of a test assignment for Amazon FBA Shipping Service integration.  
It includes data models (Order, Buyer), a mock Amazon FBA client, the shipping service, and a complete unit test suite.

## Project Structure
- **index.php** — entry point
- **src/** — PHP classes: Order, Buyer, AmazonFbaShippingService, MockAmazonFbaClient
- **mock/** — JSON mock data
- **tests/** — PHPUnit tests
- **vendor/** — Composer dependencies
- **phpunit.xml.dist** — PHPUnit configuration

## Features
- Loading order and buyer data from JSON
- Full implementation of ShippingServiceInterface
- Tracking number generation via mock client
- Input validation
- Unit tests for positive and negative cases

## Installation
```
composer install
```

## Run Project (OpenServer)
Open in browser:
```
http://valigara-fba/
```

## Run Tests
```
vendor\bin\phpunit
```
