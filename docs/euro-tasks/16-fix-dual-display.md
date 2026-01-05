# Task 16: Fix Dual Price Display (EUR / BGN)

## Objective
Restore dual currency display showing EUR as the primary currency with BGN equivalent.
This task fixes the display removal done in tasks 1-11.

**Display Format:** `10.00 € / 19.56 лв.`

---

## Background

Tasks 1-11 were implemented to show EUR only. However, customers should see both currencies during the transition period for familiarity. This task restores the BGN equivalent display while keeping EUR as the primary/leading currency.

**Conversion rate:** 1 EUR = 1.95583 BGN

---

## 1. Backend Helper Function

### File: `app/helpers.php`

**Add new function:**

```php
/**
 * Format price with dual currency display (EUR / BGN)
 *
 * @param float $eurPrice Price in EUR
 * @return string Formatted price: "10.00 € / 19.56 лв."
 */
function dualPriceFormat($eurPrice)
{
    $bgnPrice = $eurPrice * 1.95583;
    return number_format($eurPrice, 2) . ' € / ' . number_format($bgnPrice, 2) . ' лв.';
}
```

**Location:** Add after the existing `convertInEurFloat()` function (around line 300)

### Verification:

```bash
php artisan tinker
>>> dualPriceFormat(10)
# Should return: "10.00 € / 19.56 лв."

>>> dualPriceFormat(50.99)
# Should return: "50.99 € / 99.74 лв."
```

---

## 2. Vue.js Components

### File 1: `resources/js/components/Cart.vue`

**Current method (from Task 10):**
```javascript
convertToEur : function(price) {
    // Post-EUR: no conversion needed
    return parseFloat(price).toFixed(2) + ' €'
}
```

**Change to:**
```javascript
convertToEur : function(price) {
    // Dual display: EUR / BGN
    const eurPrice = parseFloat(price);
    const bgnPrice = eurPrice * 1.95583;
    return eurPrice.toFixed(2) + ' € / ' + bgnPrice.toFixed(2) + ' лв.'
}
```

---

### File 2: `resources/js/components/CartItem.vue`

**Current method (from Task 10):**
```javascript
convertToEur : function(price) {
    // Post-EUR: no conversion needed
    return parseFloat(price).toFixed(2) + ' €'
}
```

**Change to:**
```javascript
convertToEur : function(price) {
    // Dual display: EUR / BGN
    const eurPrice = parseFloat(price);
    const bgnPrice = eurPrice * 1.95583;
    return eurPrice.toFixed(2) + ' € / ' + bgnPrice.toFixed(2) + ' лв.'
}
```

---

### File 3: `resources/js/components/Search.vue`

**Current method (from Task 10):**
```javascript
convertToEur : function(price) {
    // Post-EUR: no conversion needed
    return Number(price).toFixed(2) + ' €'
}
```

**Change to:**
```javascript
convertToEur : function(price) {
    // Dual display: EUR / BGN
    const eurPrice = Number(price);
    const bgnPrice = eurPrice * 1.95583;
    return eurPrice.toFixed(2) + ' € / ' + bgnPrice.toFixed(2) + ' лв.'
}
```

---

## 3. JavaScript (app.js)

### File: `resources/js/app.js`

#### Location 1: Line ~406 (Carton price display)

**Current (from Task 11):**
```javascript
${parseFloat(cartonPrice).toFixed(2)} €
```

**Change to:**
```javascript
${parseFloat(cartonPrice).toFixed(2)} € / ${(parseFloat(cartonPrice) * 1.95583).toFixed(2)} лв.
```

---

#### Location 2: Line ~443 (Total display)

**Current (from Task 11):**
```javascript
${parseFloat(total).toFixed(2)} €
```

**Change to:**
```javascript
${parseFloat(total).toFixed(2)} € / ${(parseFloat(total) * 1.95583).toFixed(2)} лв.
```

---

#### Location 3: Lines ~724-727 (Delivery price watcher)

**Current (from Task 11):**
```javascript
watch: {
    delivery_price: function (newv, oldv) {
        // Post-EUR: no conversion needed
        this.delivery_price_in_eur = parseFloat(newv).toFixed(2) + " €";
    }
}
```

**Change to:**
```javascript
watch: {
    delivery_price: function (newv, oldv) {
        // Dual display: EUR / BGN
        const eurPrice = parseFloat(newv);
        const bgnPrice = eurPrice * 1.95583;
        this.delivery_price_in_eur = eurPrice.toFixed(2) + " € / " + bgnPrice.toFixed(2) + " лв.";
    }
}
```

---

#### Location 4: Lines ~1659-1704 (B2B Computed Properties)

**Current (from Task 11):**
```javascript
convertToEur: function(price) {
    // Post-EUR: no conversion needed
    return parseFloat(price).toFixed(2) + " €";
}
```

**Change to:**
```javascript
convertToEur: function(price) {
    // Dual display: EUR / BGN
    const eurPrice = parseFloat(price);
    const bgnPrice = eurPrice * 1.95583;
    return eurPrice.toFixed(2) + " € / " + bgnPrice.toFixed(2) + " лв.";
}
```

---

## 4. Global Constants (Optional)

To avoid magic numbers, consider adding a constant:

### In `resources/js/app.js` (top of file):
```javascript
const EUR_TO_BGN_RATE = 1.95583;
```

### In `app/helpers.php` or `config/website.php`:
```php
// config/website.php
'eur_to_bgn_rate' => 1.95583,

// Usage in helpers.php
$bgnPrice = $eurPrice * config('website.eur_to_bgn_rate');
```

---

## 5. Build Frontend

After all Vue/JS changes:

```bash
npm run dev   # Development build
npm run prod  # Production build
```

---

## Search Commands

Find locations that may still need updating:

```bash
# Find EUR-only displays in JS
grep -rn "toFixed(2) + ' €'" resources/js/
grep -rn 'toFixed(2) + " €"' resources/js/

# Find EUR-only displays in Vue
grep -rn "toFixed(2) + ' €'" resources/js/components/

# Verify no old BGN-first patterns remain
grep -rn "лв. /" resources/js/
```

---

## Checklist

### Backend
- [ ] Add `dualPriceFormat()` function to `app/helpers.php`
- [ ] Test function in tinker

### Vue Components
- [ ] Update `Cart.vue` - `convertToEur()` method
- [ ] Update `CartItem.vue` - `convertToEur()` method
- [ ] Update `Search.vue` - `convertToEur()` method

### JavaScript (app.js)
- [ ] Update carton price display (~line 406)
- [ ] Update total display (~line 443)
- [ ] Update delivery price watcher (~lines 724-727)
- [ ] Update B2B `convertToEur()` method (~lines 1659-1704)

### Build & Test
- [ ] Run `npm run dev`
- [ ] Run `npm run prod`
- [ ] Test cart displays dual format
- [ ] Test checkout displays dual format
- [ ] Test search results display dual format
- [ ] Test B2B checkout displays dual format

---

## Testing

1. Add item to cart - verify shows `XX.XX € / YY.YY лв.`
2. Update quantity - verify totals update correctly
3. View checkout - verify all prices show dual format
4. Search for product - verify results show dual format
5. B2B checkout - verify prices show dual format
6. Check delivery price calculation - verify dual format

---

## Notes

- The BGN equivalent is calculated from EUR (EUR * 1.95583 = BGN)
- Database stores prices in EUR (as per Task 1)
- Display shows both for customer convenience
- Tracking/Analytics APIs still use EUR only (Task 13)
