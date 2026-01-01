# Task 15: Testing Checklist

## Objective
Comprehensive testing plan for EUR migration.

**Display Format:** All user-facing prices should show `10.00 € / 19.56 лв.` (EUR first with BGN equivalent)

---

## Pre-Migration Testing (Staging Environment)

### 1. Unit Tests

```bash
./vendor/bin/phpunit tests/Unit
```

- [ ] `priceFormat()` returns correct format
- [ ] `convertInEur()` returns price + ' €'
- [ ] `dualPriceFormat()` returns 'XX.XX € / YY.YY лв.' format
- [ ] `getCurrencySymbol()` returns '€'
- [ ] `getCurrency()` returns 'EUR'
- [ ] `getRate()` returns 1
- [ ] Order amount calculations
- [ ] Item price calculations
- [ ] Discount calculations (percentage-based)
- [ ] Quantity discount calculations

### 2. Feature Tests

```bash
./vendor/bin/phpunit tests/Feature
```

- [ ] Checkout flow completes
- [ ] Order creation with correct amounts
- [ ] Cart operations work correctly

---

## Integration Testing

### 3. Payment Gateways

#### Borica (Card Payment)
- [ ] Initiate payment with EUR amount
- [ ] Complete successful payment
- [ ] Verify callback handles EUR response
- [ ] Test payment failure scenario
- [ ] Test refund (if applicable)

#### TBI Bank (Leasing)
- [ ] Register application with EUR prices
- [ ] Verify installment calculations
- [ ] Complete leasing approval flow
- [ ] Test rejection scenario

### 4. Shipping Integrations

#### Econt
- [ ] Calculate delivery (address)
- [ ] Calculate delivery (office)
- [ ] Create waybill with EUR COD
- [ ] Create waybill without COD
- [ ] Verify declared value in EUR

#### Speedy
- [ ] Calculate delivery with COD
- [ ] Verify weight surcharges (EUR)
- [ ] Create waybill
- [ ] Test various weight brackets

---

## Manual Testing Scenarios

### 5. B2C Checkout Flows

| # | Scenario | Steps | Expected Result | Status |
|---|----------|-------|-----------------|--------|
| 1 | COD Order | Add item → Checkout → COD | Order €XX.XX | [ ] |
| 2 | Card Payment | Add item → Checkout → Card | Borica redirect, € amount | [ ] |
| 3 | Leasing | Add item → Checkout → TBI | TBI redirect, € amount | [ ] |
| 4 | Bank Transfer | Add item → Checkout → Transfer | Order with € amount | [ ] |
| 5 | Free Delivery | Add items ≥ threshold | €0.00 delivery | [ ] |
| 6 | Promo Code | Apply code | Discount applied in € | [ ] |
| 7 | Quantity Discount | Add qualifying qty | Discount in € | [ ] |

### 6. B2B Checkout Flows

| # | Scenario | Steps | Expected Result | Status |
|---|----------|-------|-----------------|--------|
| 1 | B2B Order | Login B2B → Add items → Checkout | B2B pricing in € | [ ] |
| 2 | Carton Discount | Add carton quantity | Carton price in € | [ ] |
| 3 | Brand Discount | Add discounted brand | Discount applied | [ ] |

### 7. Order Management

| # | Scenario | Steps | Expected Result | Status |
|---|----------|-------|-----------------|--------|
| 1 | View Order | Admin → Orders → View | € amounts displayed | [ ] |
| 2 | Generate PDF | Order → PDF | Invoice in € | [ ] |
| 3 | Print Order | Order → Print | Printable in € | [ ] |
| 4 | Create Waybill | Order → Waybill | COD in € | [ ] |
| 5 | Order Email | Complete order | Email shows € | [ ] |

### 8. Product Display

| # | Scenario | Steps | Expected Result | Status |
|---|----------|-------|-----------------|--------|
| 1 | Product Page | View product | Price in `XX.XX € / YY.YY лв.` format | [ ] |
| 2 | Category Page | Browse category | Prices in `XX.XX € / YY.YY лв.` format | [ ] |
| 3 | Search Results | Search product | Prices in `XX.XX € / YY.YY лв.` format | [ ] |
| 4 | Home Page | View home | Slider prices in `XX.XX € / YY.YY лв.` format | [ ] |
| 5 | Cart | Add to cart | Cart total in `XX.XX € / YY.YY лв.` format | [ ] |

### 9. User Account

| # | Scenario | Steps | Expected Result | Status |
|---|----------|-------|-----------------|--------|
| 1 | Order History | Account → Orders | Past orders in `XX.XX € / YY.YY лв.` format | [ ] |
| 2 | Order Detail | View past order | Details in `XX.XX € / YY.YY лв.` format | [ ] |

---

## Edge Cases

### 10. Rounding Tests

| Original BGN | Expected EUR | Test |
|--------------|--------------|------|
| 1.00 | 0.51 | [ ] |
| 1.95 | 1.00 | [ ] |
| 1.96 | 1.00 | [ ] |
| 10.00 | 5.11 | [ ] |
| 99.99 | 51.13 | [ ] |
| 0.01 | 0.01 | [ ] |

### 11. Minimum Amounts

- [ ] Minimum order amount (if any)
- [ ] Minimum COD amount
- [ ] Free delivery threshold

### 12. Historical Data

- [ ] View pre-migration orders (should show converted €)
- [ ] Reprint old invoice
- [ ] Order statistics/reports

---

## External Systems

### 13. Feed Validation

- [ ] Facebook feed - prices in EUR
- [ ] Google Merchant feed - prices in EUR
- [ ] XML exports - prices in EUR

### 14. Tracking Validation

- [ ] Facebook Pixel - currency: EUR
- [ ] Google Analytics - currencyCode: EUR
- [ ] GTM dataLayer - EUR values

### 15. ERP Sync

- [ ] Gensoft sync imports EUR prices
- [ ] Emag sync sends EUR prices
- [ ] Linsonmoto import handles EUR

---

## Post-Migration Verification

### 16. Production Smoke Tests

After deploying to production:

- [ ] Homepage loads with dual prices (`XX.XX € / YY.YY лв.`)
- [ ] Can add product to cart
- [ ] Cart shows dual total (`XX.XX € / YY.YY лв.`)
- [ ] Checkout page loads with dual prices
- [ ] Can complete COD order
- [ ] Order confirmation shows dual prices
- [ ] Email received with dual price format
- [ ] Admin can view order

### 17. First Day Monitoring

- [ ] Monitor error logs
- [ ] Check payment success rate
- [ ] Verify courier API responses
- [ ] Monitor customer complaints
- [ ] Check order values are reasonable (÷1.95583 from previous)

---

## Rollback Triggers

Rollback if any of these occur:
- [ ] Payment gateway failures > 5%
- [ ] Courier API errors
- [ ] Database integrity issues
- [ ] Major pricing errors

---

## Sign-Off

| Area | Tested By | Date | Status |
|------|-----------|------|--------|
| B2C Checkout | | | [ ] |
| B2B Checkout | | | [ ] |
| Payments | | | [ ] |
| Shipping | | | [ ] |
| Admin | | | [ ] |
| Feeds | | | [ ] |
| Tracking | | | [ ] |

**Final Approval:** _________________ Date: _________
