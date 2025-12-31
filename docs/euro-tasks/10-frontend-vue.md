# Task 10: Vue.js Components

## Objective
Update Vue.js components to display EUR without conversion.

---

## Files to Modify

1. `resources/js/components/Cart.vue`
2. `resources/js/components/CartItem.vue`
3. `resources/js/components/Search.vue`
4. `resources/js/components/CheckoutCart.vue`

---

## File 1: `resources/js/components/Cart.vue`

### Method: `convertToEur()`

**Location:** Lines 167-176

**Current:**
```javascript
methods: {
    convertToEur : function(price) {
        return (price / this.rate).toFixed(2) + ' €'
    }
}
```

**Change to:**
```javascript
methods: {
    convertToEur : function(price) {
        // Post-EUR: no conversion needed
        return parseFloat(price).toFixed(2) + ' €'
    }
}
```

### Template Updates

Search for dual display patterns like:
```vue
<span>{{ total }} лв. /</span>
<span>{{ convertToEur(total) }}</span>
```

**Change to:**
```vue
<span>{{ parseFloat(total).toFixed(2) }} €</span>
```

---

## File 2: `resources/js/components/CartItem.vue`

### Method: `convertToEur()`

**Location:** Lines 219-221

**Current:**
```javascript
convertToEur : function(price) {
    return (price / this.rate).toFixed(2) + ' €'
}
```

**Change to:**
```javascript
convertToEur : function(price) {
    // Post-EUR: no conversion needed
    return parseFloat(price).toFixed(2) + ' €'
}
```

---

## File 3: `resources/js/components/Search.vue`

### Method: `convertToEur()`

**Location:** Lines 167-169

**Current:**
```javascript
convertToEur : function(price) {
    return (Number(price) / Number(this.rate)).toFixed(2) + ' €'
}
```

**Change to:**
```javascript
convertToEur : function(price) {
    // Post-EUR: no conversion needed
    return Number(price).toFixed(2) + ' €'
}
```

---

## File 4: `resources/js/components/CheckoutCart.vue`

Review for similar patterns and update accordingly.

---

## Remove Rate Props

Components may receive `rate` as a prop. After migration, this is unnecessary:

**Current prop:**
```javascript
props: {
    rate: {
        type: Number,
        default: 1.95583
    }
}
```

**Change to:**
```javascript
props: {
    rate: {
        type: Number,
        default: 1  // No conversion
    }
}
```

Or remove the prop entirely if not used elsewhere.

---

## Template Pattern Changes

### Pattern 1: Dual Display
**Current:**
```vue
{{ price }} лв. / {{ convertToEur(price) }}
```

**Change to:**
```vue
{{ parseFloat(price).toFixed(2) }} €
```

### Pattern 2: Using Method
**Current:**
```vue
{{ convertToEur(total) }}
```

**Keep as is** - method will return EUR directly.

---

## Global Price Formatter (Optional)

Consider adding a global filter/method:

```javascript
// In resources/js/app.js or a mixin
Vue.filter('eur', function(value) {
    return parseFloat(value).toFixed(2) + ' €';
});

// Usage in templates:
{{ price | eur }}
```

---

## Build After Changes

After modifying Vue components:

```bash
npm run dev   # Development
npm run prod  # Production
```

---

## Checklist

- [ ] Update `Cart.vue` - `convertToEur()` method
- [ ] Update `CartItem.vue` - `convertToEur()` method
- [ ] Update `Search.vue` - `convertToEur()` method
- [ ] Update `CheckoutCart.vue` - similar methods
- [ ] Remove/update `rate` props
- [ ] Update templates - remove dual display
- [ ] Run `npm run dev` to test
- [ ] Run `npm run prod` for production build
- [ ] Test cart functionality in browser

---

## Testing

1. Add item to cart
2. Check cart displays EUR only
3. Update quantity - price updates correctly
4. Checkout - totals display in EUR
5. Search results show EUR prices
