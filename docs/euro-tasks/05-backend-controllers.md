# Task 05: Backend Controllers

## Objective
Update controllers with currency-related logic.

---

## File 1: `app/Http/Controllers/CurrencyController.php`

### Method: `changeCurrency()`

**Location:** Lines 11-24

**Current:**
```php
public function changeCurrency()
{
    $map = [
        'EUR' => 'BGN',
        'BGN' => 'EUR'
    ];
    $currency = getCurrency();

    $newCurrency = $map[$currency];
    // Keep the cookie for 1 month - 43800 minutes
    Cookie::queue('currency', $newCurrency, 43800);

    return redirect()->back();
}
```

**Action:** This controller can be **removed entirely** or kept as a stub:

```php
public function changeCurrency()
{
    // Post-EUR adoption: currency switching disabled
    return redirect()->back();
}
```

Also remove any routes pointing to this controller from `routes/web.php`.

---

## File 2: `app/Http/Controllers/CheckoutController.php`

### Borica Payment Section

**Location:** Lines 336-358

**Current code** sets amount for Borica payment. No direct currency changes needed here if `config/borica.php` is updated. The amount formatting is already correct:

```php
$borica->setAmount(number_format($order->amount, 2, '.', ''));
```

**Verify:** Ensure this works with EUR amounts post-migration.

---

## File 3: `app/Http/Controllers/CartController.php`

### Method: `add()`

**Location:** Lines 84-91

**Current:**
```php
if (isB2b()) {
    $price = $item->getFinalPriceB2b(false, $quantity) + $typesSum;
} else {
    $final_price = $item->getFinalPrice();
    $quantity_discount = $item->getQuantityDiscount($quantity, $final_price);
    $price = ($final_price - $quantity_discount) + $typesSum;
}
$price = priceFormat($price);
```

**No change needed** - this uses model methods that will be updated separately.

---

## File 4: `app/Http/Controllers/B2B/CheckoutController.php`

Review for any hardcoded currency references. The B2B checkout uses:
- `B2bOrderService::store()` which accepts a `$currency` parameter

**Check:** Ensure default currency parameter is updated to 'EUR' if hardcoded.

---

## File 5: `app/Services/B2bOrderService.php`

### Method: `store()`

**Location:** Lines 18-37

**Current signature:**
```php
public function store($number, $user_id, $quantity, $total, $invoice, $shipping_method, $text, $status_id, $payment, $currency = 'BGN')
```

**Change default to:**
```php
public function store($number, $user_id, $quantity, $total, $invoice, $shipping_method, $text, $status_id, $payment, $currency = 'EUR')
```

Also verify all calls to this method pass 'EUR' or no currency parameter.

---

## Routes to Review

Check `routes/web.php` for currency-related routes:

```php
// Look for routes like:
Route::get('/change-currency', [CurrencyController::class, 'changeCurrency']);
```

These can be removed or commented out.

---

## Checklist

- [ ] Remove or disable `CurrencyController::changeCurrency()`
- [ ] Remove currency toggle routes from `routes/web.php`
- [ ] Update `B2bOrderService::store()` default currency to 'EUR'
- [ ] Verify `CheckoutController` Borica section
- [ ] Review any other controllers using `getCurrency()` or currency conversion
- [ ] Test checkout flows

---

## Search for Other Currency References

Run these grep commands to find any missed currency logic:

```bash
grep -rn "getCurrency\|BGN\|currency" app/Http/Controllers/ --include="*.php"
grep -rn "convertInEur\|convertCurrency" app/Http/Controllers/ --include="*.php"
```
