# Task 11: Frontend JavaScript (app.js)

## Objective
Update hardcoded exchange rates and currency conversion in `resources/js/app.js`.

---

## File: `resources/js/app.js`

### Location 1: Line 395

**Current:**
```javascript
let totalEuro = (total/1.95583);
```

**Change to:**
```javascript
let totalEuro = total; // Post-EUR: no conversion
```

---

### Location 2: Line 406

**Current:**
```javascript
${cartonPrice} лв. / ${(cartonPrice/1.95583).toFixed(2)} €
```

**Change to:**
```javascript
${parseFloat(cartonPrice).toFixed(2)} €
```

---

### Location 3: Line 443

**Current:**
```javascript
${total} лв. / ${totalEuro.toFixed(2)} €
```

**Change to:**
```javascript
${parseFloat(total).toFixed(2)} €
```

---

### Location 4: Lines 724-727

**Current:**
```javascript
watch: {
    delivery_price: function (newv, oldv) {
        const converter = 1.95583;
        this.delivery_price_in_eur = (this.newv / converter).toFixed(2) + " €";
    }
}
```

**Change to:**
```javascript
watch: {
    delivery_price: function (newv, oldv) {
        // Post-EUR: no conversion needed
        this.delivery_price_in_eur = parseFloat(newv).toFixed(2) + " €";
    }
}
```

---

### Location 5: Line 1650 (B2B Checkout)

**Current:**
```javascript
eur_rate: 1.95583,
```

**Change to:**
```javascript
eur_rate: 1, // Post-EUR: no conversion
```

---

### Location 6: Lines 1659-1704 (B2B Computed Properties)

**Current:**
```javascript
original_total_eur: function() {
    let calc = this.original_total / this.eur_rate;
    calc = _.round(calc, 2);
    return parseFloat(calc).toFixed(2);
},

convertToEur: function(price) {
    return (price / this.eur_rate).toFixed(2) + " €";
}
```

**Change to:**
```javascript
original_total_eur: function() {
    // Post-EUR: no conversion needed
    return parseFloat(this.original_total).toFixed(2);
},

convertToEur: function(price) {
    // Post-EUR: no conversion needed
    return parseFloat(price).toFixed(2) + " €";
}
```

---

## Quick Find & Replace

### Step 1: Find hardcoded rate
**Find:** `1.95583`
**Replace with:** `1`

### Step 2: Find dual currency display
**Find:** `лв. /`
**Review each occurrence** and update to EUR-only display.

### Step 3: Find currency symbol
**Find:** `лв.`
**Replace with:** `€` (where appropriate)

---

## Currency Display Patterns to Update

### Pattern 1: Template literals with dual display
**Current:**
```javascript
`${price} лв. / ${(price/1.95583).toFixed(2)} €`
```

**Change to:**
```javascript
`${parseFloat(price).toFixed(2)} €`
```

### Pattern 2: Concatenation
**Current:**
```javascript
price + ' лв. / ' + convertToEur(price)
```

**Change to:**
```javascript
parseFloat(price).toFixed(2) + ' €'
```

---

## Build After Changes

```bash
npm run dev   # Development build
npm run prod  # Production build
```

---

## Checklist

- [ ] Update line 395 - remove `totalEuro` conversion
- [ ] Update line 406 - carton price display
- [ ] Update line 443 - total display
- [ ] Update lines 724-727 - delivery price watcher
- [ ] Update line 1650 - `eur_rate` to 1
- [ ] Update lines 1659-1704 - B2B computed properties
- [ ] Search for any other `1.95583` occurrences
- [ ] Search for `лв.` and update displays
- [ ] Run `npm run dev` to test
- [ ] Run `npm run prod` for production
- [ ] Test all checkout flows in browser

---

## Search Commands

Run these to find any missed occurrences:

```bash
grep -n "1.95583" resources/js/app.js
grep -n "лв" resources/js/app.js
grep -n "eur_rate" resources/js/app.js
grep -n "convertToEur" resources/js/app.js
```

---

## Testing

1. Test B2C cart - prices show in EUR
2. Test B2B cart - prices show in EUR
3. Test checkout - totals correct
4. Test carton pricing - displays EUR
5. Verify no BGN references remain in UI
