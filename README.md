# Task 01 - Laravel Fundamentals

## Objective

Build the first Laravel application to understand the basic structure of Laravel projects and the main concepts used in backend development.

## What I Implemented

### 1. Laravel Project Setup

Created and configured a new Laravel project and explored the default Laravel structure.

Understanding the main directories:

- app: Contains application logic such as Models and Controllers.
- routes: Contains application routes.
- database: Contains migrations and database-related files.
- resources: Contains frontend resources.

### 2. Routing

Created and managed application routes using Laravel routing system.

Implemented routes to handle different HTTP requests and connect them with the required application logic.

Example:

```php
Route::get('/example', function () {
    return "Hello Laravel";
});
