# Filament Array Data Bug Reproduction

This repository demonstrates the TypeError that occurs when using `records()` with array data in Filament 4 beta.

## Bug Description

When using `ListRecords` with array data via the `records()` method, clicking on record actions throws a TypeError due to hardcoded `Model` type hints in `ListRecords::makeTable()`.

## Error

```
TypeError: Filament\Resources\Pages\ListRecords::{closure:Filament\Resources\Pages\ListRecords::makeTable():132}(): 
Argument #1 ($record) must be of type Illuminate\Database\Eloquent\Model, array given
```

## Reproduction Steps

1. Install dependencies: `composer install`
2. Set up Laravel: `php artisan key:generate`
3. Visit `/admin/tests` 
4. Click the "Click Me" button on any row
5. TypeError is thrown

## Expected Behavior

The action should receive the array record data without throwing a TypeError.

## Environment

- Laravel 12.x
- Filament 4.x-dev (beta)
- PHP 8.3+

## Files

- `app/Filament/Resources/TestResource.php` - Basic resource definition
- `app/Filament/Resources/TestResource/Pages/ListTests.php` - Page with array data that triggers the bug
- `app/Models/Test.php` - Dummy model (not used for data)
