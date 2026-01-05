# Task 03: Backend Helper Functions

## Objective
Update currency-related helper functions in `app/helpers.php`.

---

## File: `app/helpers.php`

### Function 1: `getCurrencySymbol()`

**Location:** Lines 116-124

**Current:**
```php
function getCurrencySymbol($currency = 'BGN')
{
    // $currency = getCurrency();
    // if ($currency == 'EUR') {
    //     return '&euro;';
    // }

    return 'лв.';
}
```

**Change to:**
```php
function getCurrencySymbol($currency = 'EUR')
{
    return '€';
}
```

---

### Function 2: `getCurrency()`

**Location:** Lines 126-130

**Current:**
```php
function getCurrency()
{
    // return Auth::user()->currency ?? Cookie::get('currency', 'BGN');
    return 'BGN';
}
```

**Change to:**
```php
function getCurrency()
{
    return 'EUR';
}
```

---

### Function 3: `getRate()`

**Location:** Lines 132-145

**Current:**
```php
function getRate($currency = 'BGN')
{
    // TODO extract maps to config
    $map = [
        'BGN' => 1,
        'EUR' => config('website.eur_bgn_rate')
    ];

    if (array_key_exists($currency, $map)) {
        return $map[$currency];
    }

    return 1;
}
```

**Change to:**
```php
function getRate($currency = 'EUR')
{
    // Post-EUR adoption: no conversion needed
    return 1;
}
```

---

### Function 4: `convertCurrency()`

**Location:** Lines 108-114

**Current:**
```php
function convertCurrency($price, $currency = 'BGN')
{
    // TODO seperate dependency on function - change the currency param to rate instead. Should fix in all places that the function is called
    $rate = getRate($currency);

    return $price / $rate;
}
```

**Change to:**
```php
function convertCurrency($price, $currency = 'EUR')
{
    // Post-EUR adoption: no conversion needed
    return $price;
}
```

---

### Function 5: `convertInEur()`

**Location:** Lines 291-295

**Current:**
```php
function convertInEur($bgn)
{
    $converter = config('app.bgn_to_eur');
    return priceFormat($bgn / $converter) . ' €';
}
```

**Change to:**
```php
function convertInEur($price)
{
    // Post-EUR adoption: price is already in EUR
    return priceFormat($price) . ' €';
}
```

---

### Function 6: `convertInEurFloat()`

**Location:** Lines 296-300

**Current:**
```php
function convertInEurFloat($bgn)
{
    $converter = config('app.bgn_to_eur');
    return priceFormat($bgn / $converter);
}
```

**Change to:**
```php
function convertInEurFloat($price)
{
    // Post-EUR adoption: price is already in EUR
    return priceFormat($price);
}
```

---

## Functions That DON'T Need Changes

These functions work with percentages or generic formatting:

| Function | Lines | Reason |
|----------|-------|--------|
| `priceFormat()` | 77-80 | Generic 2-decimal formatting |
| `removeVat()` | 71-75 | VAT remains 20% |
| `removePercent()` | 82-89 | Percentage calculation |
| `addPercent()` | 91-101 | Percentage calculation |

---

## Verification

After changes, test in tinker:

```bash
php artisan tinker
>>> getCurrencySymbol()
# Should return: "€"

>>> getCurrency()
# Should return: "EUR"

>>> getRate()
# Should return: 1

>>> convertInEur(100)
# Should return: "100.00 €"

>>> convertInEurFloat(100)
# Should return: "100.00"
```

---

## Checklist

- [ ] Update `getCurrencySymbol()` to return '€'
- [ ] Update `getCurrency()` to return 'EUR'
- [ ] Update `getRate()` to return 1
- [ ] Update `convertCurrency()` to pass through price
- [ ] Update `convertInEur()` to format without conversion
- [ ] Update `convertInEurFloat()` to format without conversion
- [ ] Test all functions in tinker
- [ ] Run existing tests to check for regressions
