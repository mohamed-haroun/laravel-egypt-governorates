# laravel-egypt-governorates

Part of [Arabikit](https://mohamed-haroun.github.io/arabikit/), Arabic-first Laravel packages.

The 27 Egyptian governorates and 396 cities and districts, in Arabic and English, with Arabic-tolerant search, validation rules and a delivery price calculator.

[العربية](#بالعربي) | English

- Governorates with stable slugs, Arabic and English names, ISO 3166-2:EG codes and the traditional region grouping
- 396 cities and districts, grouped by governorate
- Arabic folding: "الإسكندرية", "الاسكندريه" and "اسكندريه" all find the same place
- Validation rules that check a city belongs to the chosen governorate
- Delivery pricing the way Egyptian stores charge it: flat per zone, extra weight by the started kilogram, free over a threshold
- No database, no migrations, no network calls. Laravel 11, 12 and 13, PHP 8.2+

## Install

```bash
composer require mohamed-haroun/laravel-egypt-governorates
php artisan vendor:publish --tag=egypt-governorates-config
```

Publishing is only needed if you use the shipping calculator; everything else works without it.

## Governorates

```php
use MohamedHaroun\EgyptGovernorates\Governorates;

Governorates::name('cairo');          // القاهرة
Governorates::name('cairo', 'en');    // Cairo
Governorates::options();              // ['cairo' => 'القاهرة', ...] for a <select>
Governorates::options('en');          // ['cairo' => 'Cairo', ...]
Governorates::has('giza');            // true
Governorates::slugs();                // 27 slugs
Governorates::iso('cairo');           // EG-C
Governorates::region('cairo');        // greater-cairo
Governorates::byRegion('delta');      // ['dakahlia' => 'الدقهلية', ...]
Governorates::regions();              // greater-cairo, alexandria, delta, canal, upper-egypt, sinai, frontier
```

## Cities

```php
use MohamedHaroun\EgyptGovernorates\Cities;

Cities::forGovernorate('cairo');      // list of ['slug', 'ar', 'en']
Cities::options('cairo');             // ['al-azbakeyah' => 'الازبكية', ...] for a <select>
Cities::has('cairo', 'al-azbakeyah'); // true
Cities::name('cairo', 'al-azbakeyah');// الازبكية
Cities::find('cairo', 'الأزبكية');      // 'al-azbakeyah'
Cities::search('ابو قير');             // across the country, with the governorate of each hit
Cities::search('ازبك', 'cairo');      // inside one governorate
Cities::count();                      // 396
```

The city list is a community dataset, not an official register: see [data/SOURCES.md](data/SOURCES.md) for where it comes from, its licence, and what it does not claim.

## Arabic folding

`Arabic::normalize()` removes tashkeel and tatweel, folds أ إ آ to ا, ى and ئ to ي, ة to ه, ؤ to و, turns Arabic-Indic digits into ASCII, lowercases Latin and collapses spacing. `Arabic::key()` also drops a leading "ال", so a person who types "اسكندريه" still lands on "الإسكندرية".

```php
use MohamedHaroun\EgyptGovernorates\Arabic;

Arabic::normalize('المنُوفيّة');   // المنوفيه
Arabic::equals('أسيوط', 'اسيوط');  // true
Arabic::contains('الإسكندرية', 'اسكند'); // true
```

## Validation

```php
use MohamedHaroun\EgyptGovernorates\Rules\City;
use MohamedHaroun\EgyptGovernorates\Rules\Governorate;

$request->validate([
    'governorate' => ['required', new Governorate()],
    'city' => ['required', new City('governorate')],
]);
```

`new Governorate()` accepts the 27 slugs. `new Governorate(acceptNames: true)` also accepts the Arabic or English name, for a form that posts the label of a `<select>`. `new City('governorate')` checks the city belongs to the governorate in the same form; the field name defaults to `governorate`.

## Shipping

`config/egypt-governorates.php` groups the country into zones. Each zone is a flat fee for the first `included_kg`, plus `per_extra_kg` for each started kilogram above it. `free_over` waives the delivery fee once the cart subtotal reaches it. The numbers shipped in the config are examples to start from, not market rates.

```php
use MohamedHaroun\EgyptGovernorates\Shipping\ShippingCalculator;

$shipping = app(ShippingCalculator::class);

$quote = $shipping->quote('cairo', weightKg: 3.0, subtotal: 800);

$quote->fee;        // 60.0  (40 base + 2 extra kilos at 10)
$quote->free;       // false
$quote->zone;       // greater-cairo
$quote->breakdown();// ['base' => 40.0, 'weight' => 20.0, 'cash_on_delivery' => 0.0, 'free_shipping_discount' => 0.0, 'total' => 60.0]

$shipping->quote('cairo', weightKg: 1.0, subtotal: 1200)->fee;  // 0.0 when free_over is set
$shipping->quote('cairo', 1.0, 1200, cashOnDelivery: true)->fee; // the COD fee is never waived
$shipping->feeFor('assiut', 2.0);                                // 80.0
$shipping->zoneFor('giza');                                      // greater-cairo
```

A governorate with no zone, or a slug that is not a governorate, throws `InvalidArgumentException` instead of quietly charging nothing.

## Data

`data/SOURCES.md` names the sources, the licence of each, and the transformations applied. `data/LICENSE-tech-labs.txt` is the licence of the city dataset. `data/cities.php` is generated; edit the source, not the file.

## Tests

```bash
composer install && vendor/bin/phpunit
```

37 tests: the 27 governorates with unique ISO codes and regions, the city data (no orphans, no empty names, unique slugs, Arabic script present), Arabic folding and the article-less spelling, city and governorate validation through a real validator, and the shipping calculator (flat fee, started-kilogram billing, the free threshold, the cash-on-delivery fee, unknown governorates, and the shipped config pricing every governorate exactly once). Passes on Laravel 12 and Laravel 13.

## Upgrading from 1.x

- The 27 slugs and the four static methods on `Governorates` are unchanged; entries gained `iso` and `region`.
- New: `Cities`, `Arabic`, `Shipping\ShippingCalculator`, `Rules\City`, a service provider and a config file. If you had no config file, publish it; if you had one, nothing is overwritten.
- `new Governorate()` still accepts only slugs. Pass `acceptNames: true` to also accept names.

## بالعربي

المحافظات الـ27 و396 مدينة وحي بالعربي والإنجليزي، مع بحث عربي متسامح، وقواعد تحقق، وحساب تكلفة الشحن بالطريقة اللي المتاجر المصرية بتشتغل بيها.

```bash
composer require mohamed-haroun/laravel-egypt-governorates
php artisan vendor:publish --tag=egypt-governorates-config
```

```php
use MohamedHaroun\EgyptGovernorates\{Cities, Governorates};
use MohamedHaroun\EgyptGovernorates\Rules\{City, Governorate};
use MohamedHaroun\EgyptGovernorates\Shipping\ShippingCalculator;

Governorates::options();            // قايمة المحافظات للـ select
Cities::options('cairo');           // المدن والأحياء
Cities::find('cairo', 'الأزبكية');    // بترجع الـ slug مهما كتب المستخدم
Governorates::iso('cairo');         // EG-C

// في الـ validation
'governorate' => ['required', new Governorate()],
'city'        => ['required', new City('governorate')],

// الشحن
app(ShippingCalculator::class)->quote('cairo', weightKg: 3.0, subtotal: 800)->fee;
```

الشحن في الكونفيج مقسّم زونات: سعر ثابت لأول كيلو، وبعد كده سعر لكل كيلو زيادة (الكيلو المبدوء بيتحسب كامل)، والشحن بيبقى مجاني لو الإجمالي عدّ حد معيّن. الأرقام اللي في الكونفيج أمثلة تبدأ بيها، مش أسعار السوق، وعدّلها على حسب اللي الكوريير بياخده منك. محافظة من غير زون بترمي `InvalidArgumentException` بدل ما تحسب صفر.

بيانات المدن مصدرها مذكور في `data/SOURCES.md` مع الترخيص، وهي مش سجل رسمي: لو محتاج تقسيم إداري معتمد، المرجع هو CAPMAS.

## License

MIT
