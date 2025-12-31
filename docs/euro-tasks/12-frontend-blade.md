# Task 12: Blade Templates

## Objective
Update Blade templates to display EUR only (remove dual BGN/EUR display).

---

## High Priority Templates

### 1. `resources/views/components/item.blade.php`

**Current pattern:**
```blade
<span class="new-price">{{ $item->getFinalPriceB2b(false) }} лв. / {{convertInEur($item->getFinalPriceB2b(false))}}</span>
```

**Change to:**
```blade
<span class="new-price">{{ number_format($item->getFinalPriceB2b(false), 2) }} €</span>
```

---

### 2. `resources/views/partials/products/controls.blade.php`

Update all price displays from dual to EUR-only.

---

### 3. `resources/views/partials/products/b2b-controls.blade.php`

Update B2B price displays.

---

### 4. `resources/views/orders/pdf.blade.php`

**Invoice PDF - HIGH PRIORITY**

Update all occurrences:
```blade
{{ number_format($price, 2) }} лв. / {{ convertInEur($price) }}
```

**Change to:**
```blade
{{ number_format($price, 2) }} €
```

---

### 5. `resources/views/orders/printable.blade.php`

Same changes as PDF template.

---

### 6. `resources/views/mails/order.blade.php`

**Email template - update all price displays:**
```blade
Обща сума: {{ $order->getProductsTotal() }} лв. / {{convertInEur($order->getProductsTotal())}}
```

**Change to:**
```blade
Обща сума: {{ number_format($order->getProductsTotal(), 2) }} €
```

---

### 7. `resources/views/checkout/success.blade.php`

Update order confirmation page.

---

### 8. `resources/views/checkout/b2b-success.blade.php`

Update B2B order confirmation.

---

### 9. `resources/views/auth/purchase.blade.php`

Update purchase history display.

---

### 10. `resources/views/auth/purchases.blade.php`

Update purchases list.

---

### 11. `resources/views/auth/purchase-b2b.blade.php`

Update B2B purchase history.

---

## Find & Replace Patterns

### Pattern 1: Dual display with helper
**Find:**
```blade
{{ number_format($price, 2) }} лв. / {{ convertInEur($price) }}
```
**Replace:**
```blade
{{ number_format($price, 2) }} €
```

### Pattern 2: Method call dual display
**Find:**
```blade
{{ $order->getProductsTotal() }} лв. / {{convertInEur($order->getProductsTotal())}}
```
**Replace:**
```blade
{{ number_format($order->getProductsTotal(), 2) }} €
```

### Pattern 3: Simple symbol
**Find:**
```blade
лв.
```
**Replace:**
```blade
€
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

**Change to (EUR):**
```blade
41€ за Еконт/Спиди (80 / 1.95583)
102€ за фирмен транспорт (200 / 1.95583)
```

---

## Clear View Cache

After all changes:

```bash
php artisan view:clear
php artisan view:cache  # Optional, for production
```

---

## Checklist

- [ ] Update `components/item.blade.php`
- [ ] Update `partials/products/controls.blade.php`
- [ ] Update `partials/products/b2b-controls.blade.php`
- [ ] Update `orders/pdf.blade.php`
- [ ] Update `orders/printable.blade.php`
- [ ] Update `mails/order.blade.php`
- [ ] Update `checkout/success.blade.php`
- [ ] Update `checkout/b2b-success.blade.php`
- [ ] Update `auth/purchase.blade.php`
- [ ] Update `auth/purchases.blade.php`
- [ ] Update `auth/purchase-b2b.blade.php`
- [ ] Update B2B minimum delivery amounts
- [ ] Search for any remaining "лв" occurrences
- [ ] Clear view cache
- [ ] Test all pages visually
