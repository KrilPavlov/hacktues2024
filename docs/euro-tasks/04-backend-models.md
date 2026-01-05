# Task 04: Backend Models

## Objective
Update currency-related methods in Eloquent models.

---

## File 1: `app/Models/Order.php`

### Method: `getProductsTotal()`

**Location:** Lines 119-127

**Current:**
```php
public function getProductsTotal($currency = 'BGN')
{
    $total = $this->itemsRelation->sum(function ($orderItem) {
        return $orderItem->getTotalPrice();
    });
    return $currency == 'BGN'
        ? number_format($total, 2, '.', '')
        : convertInEur($total);
}
```

**Change to:**
```php
public function getProductsTotal($currency = 'EUR')
{
    $total = $this->itemsRelation->sum(function ($orderItem) {
        return $orderItem->getTotalPrice();
    });
    // Post-EUR: always return EUR formatted
    return number_format($total, 2, '.', '');
}
```

---

### Method: `getVatConverted()`

**Location:** Lines 224-229

**Current:**
```php
public function getVatConverted()
{
    $vatvalue = $this->getVat();
    return priceFormat($vatvalue);
    // return priceFormat($vatvalue / $this->rate);
}
```

**No change needed** - already simplified.

---

## File 2: `app/Models/OrderItem.php`

### Method: `getPriceConverted()`

**Location:** Lines 109-114

**Current:**
```php
public function getPriceConverted()
{
    $price = convertCurrency($this->getPrice(), $this->orderRelation->currency);

    return priceFormat($price/$this->orderRelation->rate);
}
```

**Change to:**
```php
public function getPriceConverted()
{
    // Post-EUR: no conversion needed
    return priceFormat($this->getPrice());
}
```

---

### Method: `getTotalPriceConverted()`

**Location:** Lines 123-129

**Current:**
```php
public function getTotalPriceConverted()
{
    $total = $this->getTotalPrice();
    $total = $total / $this->orderRelation->rate;

    return priceFormat($total);
}
```

**Change to:**
```php
public function getTotalPriceConverted()
{
    // Post-EUR: no conversion needed
    return priceFormat($this->getTotalPrice());
}
```

---

## File 3: `app/Models/Item.php`

### Method: `getPromoDifference()`

**Location:** Lines 342-347

**Current:**
```php
public function getPromoDifference($currency = 'BGN')
{
    return $currency == 'BGN'
        ? number_format($this->price - $this->getFinalPrice(), 2)
        : convertInEur($this->price - $this->getFinalPrice());
}
```

**Change to:**
```php
public function getPromoDifference($currency = 'EUR')
{
    // Post-EUR: always return EUR formatted
    return number_format($this->price - $this->getFinalPrice(), 2);
}
```

---

### Method: `getFinalPriceB2b()`

**Location:** Lines 496+

**Current:**
```php
public function getFinalPriceB2b($convert = false, $quantity = 0)
{
    $currency = getCurrency();
    $discountedB2bPrice = $this->getFinalPriceB2bFloat($quantity);

    if ($convert) {
        return priceFormat(convertCurrency($discountedB2bPrice, $currency));
    }
    return priceFormat($discountedB2bPrice);
}
```

**Change to:**
```php
public function getFinalPriceB2b($convert = false, $quantity = 0)
{
    $discountedB2bPrice = $this->getFinalPriceB2bFloat($quantity);
    // Post-EUR: no conversion needed, $convert param ignored
    return priceFormat($discountedB2bPrice);
}
```

---

## File 4: `app/Models/B2bCart.php`

Review any methods that use currency conversion. The cart uses session storage, so methods like `totalFloat()` and `total()` should work without changes as they calculate from item prices.

**No direct changes required** if helper functions are updated.

---

## Checklist

- [ ] Update `Order::getProductsTotal()` - remove currency branch
- [ ] Update `OrderItem::getPriceConverted()` - remove conversion
- [ ] Update `OrderItem::getTotalPriceConverted()` - remove conversion
- [ ] Update `Item::getPromoDifference()` - remove currency branch
- [ ] Update `Item::getFinalPriceB2b()` - remove conversion
- [ ] Test order total calculations
- [ ] Test B2B pricing
- [ ] Verify PDF invoice generation still works

---

## Testing

```bash
php artisan tinker

# Test Order
>>> $order = App\Models\Order::latest()->first()
>>> $order->getProductsTotal()
>>> $order->getVat()

# Test Item
>>> $item = App\Models\Item::first()
>>> $item->getFinalPrice()
>>> $item->getPromoDifference()
>>> $item->getFinalPriceB2b()
```
