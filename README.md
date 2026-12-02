# laravel-egypt-governorates

The 27 Egyptian governorates, in Arabic and English, with stable slugs. Built for checkout forms, shipping zones and address validation.

[العربية](#بالعربي) | English

```bash
composer require mohamed-haroun/laravel-egypt-governorates
```

## Use

```php
use MohamedHaroun\EgyptGovernorates\Governorates;

Governorates::name('cairo');          // القاهرة
Governorates::name('cairo', 'en');    // Cairo
Governorates::options();              // ['cairo' => 'القاهرة', ...] for a <select>
Governorates::has('giza');            // true
Governorates::slugs();                // 27 slugs
```

Validation rule:

```php
use MohamedHaroun\EgyptGovernorates\Rules\Governorate;

$request->validate([
    'governorate' => ['required', new Governorate()],
]);
```

Shipping fees per governorate: key your own table by the slug.

```php
$fees = ['cairo' => 40, 'giza' => 40, 'alexandria' => 55 /* ... */];
$fee = $fees[$request->governorate] ?? null;
```

The data lives in `src/Governorates.php` as a plain constant, so it has no database, no migration and no network calls.

## بالعربي

حزمة فيها محافظات مصر الـ27 بالعربي والإنجليزي مع slug ثابت لكل محافظة. مناسبة لصفحة إتمام الطلب وحساب الشحن والتحقق من العنوان.

```bash
composer require mohamed-haroun/laravel-egypt-governorates
```

```php
Governorates::options();   // قايمة جاهزة للـ select
'governorate' => ['required', new Governorate()],
```

## Tests

```bash
composer install && vendor/bin/phpunit
```

## License

MIT
