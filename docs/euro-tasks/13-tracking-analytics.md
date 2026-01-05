# Task 13: Tracking & Analytics

## Objective
Update Facebook Pixel, Google Analytics, and product feeds to use EUR.

**Important:** Tracking APIs require EUR currency code only. The dual display format (`10.00 € / 19.56 лв.`) is for user-facing UI only, not for analytics tracking.

---

## 1. Facebook Pixel

### File: `resources/views/checkout/success.blade.php`

**Current:**
```javascript
fbq('track', 'Purchase', {
    value: {{ $order->amount }},
    currency: 'BGN'
});
```

**Change to:**
```javascript
fbq('track', 'Purchase', {
    value: {{ $order->amount }},
    currency: 'EUR'
});
```

### File: `resources/js/app.js` (Line 283)

**Current:**
```javascript
fbq('track', 'AddToCart', {
    currency: "BGN",
});
```

**Change to:**
```javascript
fbq('track', 'AddToCart', {
    currency: "EUR",
});
```

---

## 2. Google Analytics / GTM

### File: `resources/views/checkout/success.blade.php`

**Location:** Lines 18, 37

**Current:**
```javascript
dataLayer.push({
    'event': 'purchase',
    'currencyCode': 'BGN',
    // ...
});

gtag('event', 'purchase', {
    currency: 'BGN',
    // ...
});
```

**Change to:**
```javascript
dataLayer.push({
    'event': 'purchase',
    'currencyCode': 'EUR',
    // ...
});

gtag('event', 'purchase', {
    currency: 'EUR',
    // ...
});
```

---

## 3. Google Merchant Feed

### File: `resources/views/exports/facebook.blade.php`

**Current:**
```xml
<g:price>{{ $item->price }} BGN</g:price>
@if($item->hasProductPromo())
    <g:sale_price>{{ $item->promo }} BGN</g:sale_price>
@endif
```

**Change to:**
```xml
<g:price>{{ number_format($item->price, 2) }} EUR</g:price>
@if($item->hasProductPromo())
    <g:sale_price>{{ number_format($item->promo, 2) }} EUR</g:sale_price>
@endif
```

---

## 4. Export Commands

### File: `app/Console/Commands/ExportFacebook.php`

Review for any hardcoded BGN references in the XML generation.

### File: `app/Console/Commands/ExportProductsXml.php`

Update if any currency codes are hardcoded.

### File: `app/Console/Commands/ExportProductsB2bXml.php`

Update if any currency codes are hardcoded.

### File: `app/Console/Commands/ExportProductsB2bCsv.php`

Update if any currency codes are hardcoded.

---

## 5. Open Graph Meta Tags

Check for product price meta tags:

```bash
grep -rn "og:price" resources/views/ --include="*.blade.php"
grep -rn "product:price" resources/views/ --include="*.blade.php"
```

If found, update currency to EUR:
```html
<meta property="product:price:currency" content="EUR">
```

---

## Search Commands

Find all tracking-related currency references:

```bash
# Facebook Pixel
grep -rn "currency.*BGN\|BGN.*currency" resources/views/ --include="*.blade.php"
grep -rn "currency.*BGN\|BGN.*currency" resources/js/

# Google Analytics
grep -rn "currencyCode" resources/views/ --include="*.blade.php"
grep -rn "currencyCode" resources/js/

# Product feeds
grep -rn "BGN" resources/views/exports/ --include="*.blade.php"
```

---

## Regenerate Feeds After Migration

After database prices are converted to EUR, regenerate all feeds:

```bash
php artisan export:facebook
php artisan generate:products-export-xml
php artisan generate:products-export-b2b-xml
```

---

## Checklist

### Facebook Pixel
- [ ] Update `checkout/success.blade.php` - Purchase event
- [ ] Update `app.js` - AddToCart event
- [ ] Search for any other fbq() calls with currency

### Google Analytics
- [ ] Update `checkout/success.blade.php` - dataLayer push
- [ ] Update `checkout/success.blade.php` - gtag event
- [ ] Search for any other currencyCode references

### Product Feeds
- [ ] Update `exports/facebook.blade.php` - price format
- [ ] Review `ExportFacebook.php` command
- [ ] Review `ExportProductsXml.php` command
- [ ] Review `ExportProductsB2bXml.php` command
- [ ] Review `ExportProductsB2bCsv.php` command

### Meta Tags
- [ ] Check for og:price tags
- [ ] Check for product:price tags
- [ ] Update any found to EUR

### Post-Migration
- [ ] Regenerate Facebook feed
- [ ] Regenerate XML exports
- [ ] Verify feeds in Google Merchant Center
- [ ] Verify Facebook Catalog

---

## Testing

1. Make test purchase
2. Check Facebook Pixel Helper - verify EUR currency
3. Check Google Analytics Real-Time - verify EUR transactions
4. Download feed XML - verify EUR prices
5. Check Google Merchant Center for errors
