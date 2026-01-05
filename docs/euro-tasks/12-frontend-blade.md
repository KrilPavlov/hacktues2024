# Task 12: Blade Templates

## Objective
Update Blade templates to display EUR as primary currency with BGN equivalent.

**Display Format:** `10.00 € / 19.56 лв.` (EUR first, then BGN)

---

## High Priority Templates

### 1. `resources/views/components/item.blade.php`

**Current pattern (BGN first):**
```blade
<span class="new-price">{{ $item->getFinalPriceB2b(false) }} лв. / {{convertInEur($item->getFinalPriceB2b(false))}}</span>
```

**Change to (EUR first with BGN equivalent):**
```blade
<span class="new-price">{{ dualPriceFormat($item->getFinalPriceB2b(false)) }}</span>
```

Or inline:
```blade
<span class="new-price">{{ number_format($item->getFinalPriceB2b(false), 2) }} € / {{ number_format($item->getFinalPriceB2b(false) * 1.95583, 2) }} лв.</span>
```

---

### 2. `resources/views/partials/products/controls.blade.php`

Update all price displays to EUR-first dual format using `dualPriceFormat()` helper.

---

### 3. `resources/views/partials/products/b2b-controls.blade.php`

Update B2B price displays to EUR-first dual format.

---

### 4. `resources/views/orders/pdf.blade.php`

**Invoice PDF - HIGH PRIORITY**

Update all occurrences from BGN-first to EUR-first:

**Current (BGN first):**
```blade
{{ number_format($price, 2) }} лв. / {{ convertInEur($price) }}
```

**Change to (EUR first with BGN equivalent):**
```blade
{{ dualPriceFormat($price) }}
```

Or inline:
```blade
{{ number_format($price, 2) }} € / {{ number_format($price * 1.95583, 2) }} лв.
```

---

### 5. `resources/views/orders/printable.blade.php`

Same changes as PDF template - use `dualPriceFormat()` or inline EUR-first format.

---

### 6. `resources/views/mails/order.blade.php`

**Email template - update all price displays:**

**Current (BGN first):**
```blade
Обща сума: {{ $order->getProductsTotal() }} лв. / {{convertInEur($order->getProductsTotal())}}
```

**Change to (EUR first with BGN equivalent):**
```blade
Обща сума: {{ dualPriceFormat($order->getProductsTotal()) }}
```

Or inline:
```blade
Обща сума: {{ number_format($order->getProductsTotal(), 2) }} € / {{ number_format($order->getProductsTotal() * 1.95583, 2) }} лв.
```

---

### 7. `resources/views/checkout/success.blade.php`

Update order confirmation page to EUR-first dual format.

---

### 8. `resources/views/checkout/b2b-success.blade.php`

Update B2B order confirmation to EUR-first dual format.

---

### 9. `resources/views/auth/purchase.blade.php`

Update purchase history display to EUR-first dual format.

---

### 10. `resources/views/auth/purchases.blade.php`

Update purchases list to EUR-first dual format.

---

### 11. `resources/views/auth/purchase-b2b.blade.php`

Update B2B purchase history to EUR-first dual format.

---

## Find & Replace Patterns

### Pattern 1: BGN-first dual display with helper
**Find:**
```blade
{{ number_format($price, 2) }} лв. / {{ convertInEur($price) }}
```
**Replace with (using helper):**
```blade
{{ dualPriceFormat($price) }}
```
**Or replace with (inline):**
```blade
{{ number_format($price, 2) }} € / {{ number_format($price * 1.95583, 2) }} лв.
```

### Pattern 2: Method call dual display
**Find:**
```blade
{{ $order->getProductsTotal() }} лв. / {{convertInEur($order->getProductsTotal())}}
```
**Replace with (using helper):**
```blade
{{ dualPriceFormat($order->getProductsTotal()) }}
```
**Or replace with (inline):**
```blade
{{ number_format($order->getProductsTotal(), 2) }} € / {{ number_format($order->getProductsTotal() * 1.95583, 2) }} лв.
```

### Pattern 3: BGN-only display
**Find:**
```blade
{{ $price }} лв.
```
**Replace with:**
```blade
{{ dualPriceFormat($price) }}
```

### Pattern 4: Variable with лв. suffix
**Find:**
```blade
{{ number_format($amount, 2) }} лв.
```
**Replace with:**
```blade
{{ number_format($amount, 2) }} € / {{ number_format($amount * 1.95583, 2) }} лв.
```

---

## Search Commands

Find all affected files:

```bash
# Find files with лв. symbol
grep -rn "лв" resources/views/ --include="*.blade.php"

# Find files with convertInEur
grep -rn "convertInEur" resources/views/ --include="*.blade.php"

# Find files with BGN
grep -rn "BGN" resources/views/ --include="*.blade.php"
```

---

## Complete File List

| File | Priority | Status |
|------|----------|--------|
| `components/item.blade.php` | HIGH | [ ] |
| `partials/products/controls.blade.php` | HIGH | [ ] |
| `partials/products/b2b-controls.blade.php` | HIGH | [ ] |
| `orders/pdf.blade.php` | HIGH | [ ] |
| `orders/printable.blade.php` | HIGH | [ ] |
| `mails/order.blade.php` | HIGH | [ ] |
| `mails/fast_order.blade.php` | MEDIUM | [ ] |
| `checkout/success.blade.php` | HIGH | [ ] |
| `checkout/b2b-success.blade.php` | HIGH | [ ] |
| `checkout/success_fast_order.blade.php` | MEDIUM | [ ] |
| `checkout/checkout.blade.php` | MEDIUM | [ ] |
| `checkout/checkout-b2b.blade.php` | MEDIUM | [ ] |
| `auth/purchase.blade.php` | MEDIUM | [ ] |
| `auth/purchases.blade.php` | MEDIUM | [ ] |
| `auth/purchase-b2b.blade.php` | MEDIUM | [ ] |
| `admin/orders/show.blade.php` | MEDIUM | [ ] |
| `partials/home/new-offers.blade.php` | LOW | [ ] |
| `partials/home/special-offers.blade.php` | LOW | [ ] |
| `partials/home/product-sliders.blade.php` | LOW | [ ] |

---

## B2B Minimum Delivery Amounts

Check `checkout/checkout-b2b.blade.php` for hardcoded amounts:

**Current (BGN):**
```blade
80лв за Еконт/Спиди
200лв за фирмен транспорт
```

**Change to (EUR first with BGN equivalent):**
```blade
41€ / 80лв. за Еконт/Спиди
102€ / 200лв. за фирмен транспорт
```

Note: Keep the BGN equivalent for customer familiarity.

---

## Clear View Cache

After all changes:

```bash
php artisan view:clear
php artisan view:cache  # Optional, for production
```

---

## Checklist

### Prerequisites
- [ ] Ensure `dualPriceFormat()` helper exists in `app/helpers.php` (see Task 16)

### Template Updates
- [ ] Update `components/item.blade.php` to EUR-first dual format
- [ ] Update `partials/products/controls.blade.php` to EUR-first dual format
- [ ] Update `partials/products/b2b-controls.blade.php` to EUR-first dual format
- [ ] Update `orders/pdf.blade.php` to EUR-first dual format
- [ ] Update `orders/printable.blade.php` to EUR-first dual format
- [ ] Update `mails/order.blade.php` to EUR-first dual format
- [ ] Update `checkout/success.blade.php` to EUR-first dual format
- [ ] Update `checkout/b2b-success.blade.php` to EUR-first dual format
- [ ] Update `auth/purchase.blade.php` to EUR-first dual format
- [ ] Update `auth/purchases.blade.php` to EUR-first dual format
- [ ] Update `auth/purchase-b2b.blade.php` to EUR-first dual format
- [ ] Update B2B minimum delivery amounts to show both currencies

### Verification
- [ ] Search for any BGN-first patterns (`лв. /`) and update to EUR-first
- [ ] Clear view cache
- [ ] Test all pages visually - verify format is `XX.XX € / YY.YY лв.`
