# BloodTrack API

Smart Blood Inventory & Temperature Monitoring System built with Laravel 11.

## Requirements

* PHP 8.2+
* Composer
* MySQL
* Laravel 11

## Installation

Clone the repository:

```bash
git clone <repository-url>
cd bloodtrack-api
```

Install dependencies:

```bash
composer install
```

Create environment file:

```bash
cp .env.example .env
```

Generate application key:

```bash
php artisan key:generate
```

## Database Setup

Create a MySQL database and update the `.env` file:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=bloodtrack
DB_USERNAME=root
DB_PASSWORD=
```

Run migrations:

```bash
php artisan migrate
```

(Optional) Seed sample data:

```bash
php artisan db:seed
```

## Queue Setup

The alert system uses Laravel Queues.

Create queue tables:

```bash
php artisan queue:table
php artisan migrate
```

Set queue driver in `.env`:

```env
QUEUE_CONNECTION=database
```

Start queue worker:

```bash
php artisan queue:work
```

## Run Application

```bash
php artisan serve
```

Application URL:

```text
http://127.0.0.1:8000
```

## API Documentation

Swagger Documentation:

```text
http://127.0.0.1:8000/api/documentation
```

## Authentication

Authentication is implemented using Laravel Sanctum.

Use the Login API to obtain a bearer token and include it in protected API requests:

```http
Authorization: Bearer {token}
```

## Features

* Authentication & Authorization
* Blood Bag Management
* Refrigerator Management
* Temperature Monitoring
* Risk Analysis
* Dashboard Analytics
* Critical Alert System
* Queue-Based Notifications

## Queue-Based Alert Flow

Temperature Log Created

↓

Observer

↓

Critical Temperature Check

↓

Event Dispatch

↓

Listener

↓

Queued Job

↓

Notification

## Notes

* Temperature above 8°C for 10 continuous minutes triggers a critical alert.
* Queue worker must be running for alert notifications to be processed.
* Swagger documentation is available for all API endpoints.
