# Euro Migration Testing Checklist
## MaxAuto24 - Bulgaria Euro Adoption (January 1, 2026)

**Purpose:** This checklist ensures the website correctly handles the transition from Bulgarian Lev (BGN) to Euro (EUR).

**Display Format:** All prices should show as `10.00 € / 19.56 лв.` (Euro first, then Lev equivalent)

**Conversion Rate:** 1 EUR = 1.95583 BGN (fixed rate)

---

## Pre-Migration Checks

### Configuration Verification

- [ ] Confirm all price displays show Euro as the primary currency
- [ ] Verify BGN equivalent is displayed for customer reference
- [ ] Check that the conversion rate (1 EUR = 1.95583 BGN) is correct throughout the site

---

## 1. Product Display Testing

### Homepage
- [ ] Product prices on homepage sliders show format: `XX.XX € / YY.YY лв.`
- [ ] Special offers show both Euro and Lev prices
- [ ] New arrivals show both currencies

### Category Pages
- [ ] Browse any product category
- [ ] Verify all product listings show: `XX.XX € / YY.YY лв.`
- [ ] Verify "Sort by Price" works correctly with Euro prices

### Product Detail Pages
- [ ] Open any product
- [ ] Check regular price shows both currencies
- [ ] If product has a promotion, verify promo price shows both currencies
- [ ] Verify "You Save" amount (if shown) displays both currencies
- [ ] Check B2B wholesale prices show both currencies

### Search Results
- [ ] Search for any product
- [ ] Verify search results show prices in format: `XX.XX € / YY.YY лв.`
- [ ] Test search by vehicle (if applicable)
- [ ] Verify filtered results maintain correct price format

---

## 2. Shopping Cart Testing

### Add to Cart
- [ ] Add a product to cart
- [ ] Verify cart preview/dropdown shows: `XX.XX € / YY.YY лв.`
- [ ] Check subtotal shows both currencies
- [ ] Add multiple items, verify total is correct

### Cart Page
- [ ] Go to full cart page
- [ ] Verify each item shows price in both currencies
- [ ] Check item subtotal (price × quantity) is correct
- [ ] Update quantity - verify totals recalculate correctly
- [ ] Verify cart total shows both currencies
- [ ] Apply quantity discount (if available) - check discount shows in both currencies

### Carton/Bulk Pricing
- [ ] Add items eligible for carton discount
- [ ] Verify carton price shows: `XX.XX € / YY.YY лв.`
- [ ] Check that carton pricing calculations are correct

---

## 3. Checkout - Standard (B2C) Customers

### Delivery Options
- [ ] Proceed to checkout
- [ ] Select "Delivery to Address" - verify delivery cost shows both currencies
- [ ] Select "Office Pickup" (Econt/Speedy) - verify delivery cost shows both currencies
- [ ] Verify free delivery threshold is correct (if total exceeds threshold, delivery = 0.00 €)

### Checkout Summary
- [ ] Check products total shows: `XX.XX € / YY.YY лв.`
- [ ] Check delivery cost shows both currencies
- [ ] Check VAT amount shows both currencies
- [ ] Check final order total shows both currencies
- [ ] Apply promo code (if available) - verify discount in both currencies

### Payment Method: Cash on Delivery (COD)
- [ ] Select "Cash on Delivery"
- [ ] Complete order
- [ ] Verify order confirmation page shows amounts in: `XX.XX € / YY.YY лв.`
- [ ] Check confirmation email shows amounts in both currencies

### Payment Method: Credit/Debit Card (Borica)
- [ ] Select "Card Payment"
- [ ] Click "Pay Now"
- [ ] **IMPORTANT:** Verify Borica payment page shows Euro (EUR) amount
- [ ] Complete test payment (if in test mode)
- [ ] Verify payment confirmation shows Euro amount
- [ ] Check order confirmation shows: `XX.XX € / YY.YY лв.`
- [ ] Verify payment confirmation email shows both currencies

### Payment Method: Bank Transfer
- [ ] Select "Bank Transfer"
- [ ] Complete order
- [ ] Verify bank details show Euro (EUR) as currency
- [ ] Check order total is in Euros
- [ ] Verify confirmation email shows both currencies

### Payment Method: Leasing (TBI Bank)
- [ ] Select "Leasing" payment
- [ ] Choose installment period (6, 12, 18, 24 months)
- [ ] Verify monthly installment amount shows in Euros
- [ ] Verify down payment (if any) shows in Euros
- [ ] Click to redirect to TBI Bank
- [ ] **IMPORTANT:** Check TBI application shows Euro amounts
- [ ] Verify product prices in TBI are correct in Euros

---

## 4. Checkout - B2B (Wholesale) Customers

### B2B Login
- [ ] Log in with B2B account
- [ ] Verify dashboard shows prices in: `XX.XX € / YY.YY лв.`

### B2B Shopping
- [ ] Add products to cart
- [ ] Verify B2B discounted prices show both currencies
- [ ] Check brand-specific discounts apply correctly
- [ ] Verify category discounts show in both currencies

### B2B Checkout
- [ ] Go to B2B checkout
- [ ] Check minimum order amounts for delivery:
  - Econt/Speedy: should show `41.00 € / 80.00 лв.` minimum
  - Company transport: should show `102.00 € / 200.00 лв.` minimum
- [ ] Select delivery method
- [ ] Verify delivery costs show both currencies
- [ ] Check order total shows: `XX.XX € / YY.YY лв.`
- [ ] Complete B2B order
- [ ] Verify B2B order confirmation shows both currencies

---

## 5. Shipping Integration Testing

### Econt Courier
- [ ] During checkout, select Econt delivery to address
- [ ] Verify delivery price calculation shows in Euro
- [ ] Select Econt office pickup
- [ ] Verify office delivery price shows in Euro
- [ ] **Admin:** Create Econt waybill for an order
- [ ] Verify COD (Cash on Delivery) amount on waybill is in Euro
- [ ] Check declared value is in Euro
- [ ] Verify waybill is generated successfully

### Speedy Courier
- [ ] During checkout, select Speedy delivery to address
- [ ] Verify delivery price calculation shows in Euro
- [ ] Select Speedy office pickup
- [ ] Verify office delivery price shows in Euro
- [ ] Test with different order weights (light, medium, heavy packages)
- [ ] Verify weight-based surcharges are correct in Euro:
  - Up to 3kg: 0.53 €
  - Up to 6kg: 1.52 €
  - Up to 10kg: 1.52 €
  - Up to 20kg: 3.51 €
  - Over 20kg: 5.00 €
- [ ] **Admin:** Create Speedy waybill for an order
- [ ] Verify COD amount is in Euro
- [ ] Check declared value is in Euro

---

## 6. Order Management Testing

### View Orders (Customer Account)
- [ ] Log in as customer
- [ ] Go to "My Orders" or "Order History"
- [ ] Verify all order amounts show: `XX.XX € / YY.YY лв.`
- [ ] Open an order detail
- [ ] Check all line items show both currencies
- [ ] Verify total, delivery, and VAT show both currencies

### View Orders (B2B Account)
- [ ] Log in as B2B customer
- [ ] Go to B2B order history
- [ ] Verify B2B orders show: `XX.XX € / YY.YY лв.`
- [ ] Open B2B order detail
- [ ] Check all amounts display correctly in both currencies

### Admin Order Management
- [ ] **Admin:** Log into admin panel
- [ ] Go to Orders list
- [ ] Verify order amounts show in Euro
- [ ] Open any order
- [ ] Check order details show prices in Euro
- [ ] Verify products, delivery, VAT, and total are in Euro

### Order Invoice/PDF
- [ ] **Admin:** Open an order
- [ ] Click "Generate PDF Invoice"
- [ ] **IMPORTANT:** Verify invoice shows: `XX.XX € / YY.YY лв.` for all amounts
- [ ] Check invoice total is correct
- [ ] Verify VAT calculation is correct
- [ ] Download and review PDF

### Printable Order
- [ ] **Admin:** Open an order
- [ ] Click "Print Order"
- [ ] Verify printable version shows: `XX.XX € / YY.YY лв.`
- [ ] Check all line items and totals are correct

### Order Confirmation Emails
- [ ] Place a test order
- [ ] Check email inbox
- [ ] Open order confirmation email
- [ ] Verify all prices show: `XX.XX € / YY.YY лв.`
- [ ] Check total amount is correct
- [ ] Verify delivery cost shows both currencies

---

## 7. Discounts & Promotions Testing

### Product Promotions
- [ ] Find a product with active promotion
- [ ] Verify original price shows: `XX.XX € / YY.YY лв.`
- [ ] Verify promo price shows: `XX.XX € / YY.YY лв.`
- [ ] Add to cart - check cart shows promo price
- [ ] Complete checkout - verify discount is applied

### Quantity Discounts
- [ ] Find a product with quantity discount
- [ ] Add qualifying quantity to cart
- [ ] Verify discount is applied in both currencies
- [ ] Check final price is correct

### Promo Codes
- [ ] Add products to cart
- [ ] Apply a promo code at checkout
- [ ] Verify discount shows in both currencies
- [ ] Check final total after discount is correct

### Brand/Category Discounts (B2B)
- [ ] Log in as B2B user with brand discount
- [ ] Add products from discounted brand
- [ ] Verify discount is applied correctly
- [ ] Check prices show both currencies

---

## 8. External System Testing

### Facebook Catalog/Feed
- [ ] **Admin:** Run command to generate Facebook product feed (or wait for scheduled task)
- [ ] Download/check Facebook feed file
- [ ] **IMPORTANT:** Verify prices are in EUR (not BGN)
- [ ] Check price format is correct: `10.00 EUR`
- [ ] If products have sales, verify sale price is in EUR

### Google Merchant Feed
- [ ] **Admin:** Generate Google Merchant feed
- [ ] Download/check feed file
- [ ] Verify all prices are in EUR format
- [ ] Check no BGN references remain in feed

### Facebook Pixel Tracking
- [ ] Install Facebook Pixel Helper browser extension
- [ ] Add product to cart
- [ ] Check Pixel Helper shows "AddToCart" event with currency: EUR
- [ ] Complete a purchase
- [ ] Check Pixel Helper shows "Purchase" event with currency: EUR
- [ ] Verify purchase value is in Euros

### Google Analytics
- [ ] Install Google Analytics Debugger (optional)
- [ ] Complete a test purchase
- [ ] **Admin:** Check Google Analytics dashboard
- [ ] Verify transaction shows in EUR
- [ ] Check revenue amount is correct
- [ ] Verify currency code is "EUR" not "BGN"

---

## 9. Third-Party Integrations

### Gensoft ERP Sync
- [ ] **Admin:** Run Gensoft product sync (or wait for scheduled sync)
- [ ] Check products after sync
- [ ] Verify imported prices are in Euro
- [ ] Check wholesale and retail prices are correct
- [ ] Verify no sync errors in logs

### Emag Marketplace
- [ ] **Admin:** Run Emag product sync
- [ ] Log into Emag seller account
- [ ] Check product listings on Emag
- [ ] Verify prices are displayed in Euro
- [ ] Check no price discrepancies

### Linsonmoto Import
- [ ] **Admin:** Run Linsonmoto product import
- [ ] Check imported products
- [ ] Verify prices are in Euro
- [ ] Check no import errors

---

## 10. Price Calculation Verification

### Test Standard Prices

Test that prices converted correctly from BGN to EUR (divide by 1.95583):

| Old BGN Price | Expected EUR Price | Product to Test | Actual EUR | ✓/✗ |
|---------------|-------------------|-----------------|------------|-----|
| 10.00 лв. | 5.11 € | | | [ ] |
| 50.00 лв. | 25.56 € | | | [ ] |
| 100.00 лв. | 51.13 € | | | [ ] |
| 195.58 лв. | 100.00 € | | | [ ] |
| 500.00 лв. | 255.64 € | | | [ ] |

### Test Dual Display Calculations

Verify BGN equivalent is shown correctly (multiply EUR by 1.95583):

| EUR Price | Expected BGN Equivalent | Display Should Show | Actual Display | ✓/✗ |
|-----------|------------------------|---------------------|----------------|-----|
| 10.00 € | 19.56 лв. | 10.00 € / 19.56 лв. | | [ ] |
| 50.00 € | 97.79 лв. | 50.00 € / 97.79 лв. | | [ ] |
| 100.00 € | 195.58 лв. | 100.00 € / 195.58 лв. | | [ ] |

### Free Delivery Threshold
- [ ] Check what the free delivery threshold is
- [ ] Convert from old BGN to new EUR (old amount ÷ 1.95583)
- [ ] Add products just below threshold - verify delivery is charged
- [ ] Add more products to exceed threshold - verify delivery becomes free (0.00 €)

---

## 11. Edge Cases & Special Scenarios

### Rounding
- [ ] Check very small prices (e.g., 0.01 €) display correctly
- [ ] Check very large prices (e.g., 1000.00 €) display correctly
- [ ] Verify prices are always rounded to 2 decimal places

### Historical Orders (Pre-Migration)
- [ ] **Admin:** View an order created before Euro migration
- [ ] Verify the order shows in Euro (converted from BGN)
- [ ] Check that totals make sense (÷ 1.95583 from original)
- [ ] Generate PDF for old order - verify it shows Euro

### Mixed Cart Scenarios
- [ ] Add regular priced items
- [ ] Add promotional items
- [ ] Add items with quantity discounts
- [ ] Apply promo code
- [ ] Verify total calculation is correct
- [ ] Check all individual prices show both currencies

### VAT Calculation
- [ ] Add any product to cart
- [ ] Proceed to checkout
- [ ] Verify VAT (20%) is calculated on Euro price
- [ ] Example: 100.00 € product should show 20.00 € VAT
- [ ] Check VAT displays in both currencies

---

## 12. Mobile/Responsive Testing

### Mobile Browsers
- [ ] Open website on mobile device
- [ ] Check homepage prices display correctly
- [ ] Navigate to product page - verify price format
- [ ] Add to cart - check cart shows both currencies
- [ ] Go through checkout on mobile
- [ ] Verify all prices show: `XX.XX € / YY.YY лв.`
- [ ] Complete test order on mobile
- [ ] Check confirmation shows correct format

---

## 13. Cross-Browser Testing

Test on multiple browsers:

### Chrome
- [ ] Homepage displays prices correctly
- [ ] Checkout works properly
- [ ] Prices show both currencies

### Firefox
- [ ] Homepage displays prices correctly
- [ ] Checkout works properly
- [ ] Prices show both currencies

### Safari (Mac/iPhone)
- [ ] Homepage displays prices correctly
- [ ] Checkout works properly
- [ ] Prices show both currencies

### Edge
- [ ] Homepage displays prices correctly
- [ ] Checkout works properly
- [ ] Prices show both currencies

---

## 14. Performance Checks

### Page Load
- [ ] Homepage loads without errors
- [ ] Category pages load properly
- [ ] Product pages load quickly
- [ ] Cart page loads without issues
- [ ] Checkout page loads properly

### Calculation Speed
- [ ] Adding items to cart is fast
- [ ] Updating quantities recalculates quickly
- [ ] Checkout calculations are instant
- [ ] No delays or freezing

---

## 15. Post-Migration Monitoring (First Day)

### Production Smoke Tests
Within first hour of going live:

- [ ] Homepage loads successfully
- [ ] Can view products with prices in: `XX.XX € / YY.YY лв.`
- [ ] Can add product to cart
- [ ] Cart shows correct totals with both currencies
- [ ] Can reach checkout
- [ ] Can complete a COD order
- [ ] Order confirmation shows correct format
- [ ] Confirmation email arrives with both currencies
- [ ] Admin can view the order

### First Day Monitoring
- [ ] Monitor customer complaints/support tickets
- [ ] Check payment gateway success rate (should be normal, ~95%+)
- [ ] Verify courier API calls are successful
- [ ] Check that order values look reasonable (approximately ÷2 from before)
- [ ] Review error logs for currency-related issues
- [ ] Monitor Facebook Pixel data - verify EUR tracking
- [ ] Monitor Google Analytics - verify EUR transactions

---

## 16. Rollback Criteria

**Immediately contact technical team if:**

- [ ] Payment gateway failures exceed 5%
- [ ] Courier API integrations fail consistently
- [ ] Prices display incorrectly (wrong currency, wrong amounts)
- [ ] Orders are created with incorrect amounts
- [ ] Checkout process breaks
- [ ] Database errors appear
- [ ] Major customer complaints about pricing

---

## Sign-Off Checklist

| Testing Area | Tester Name | Date Tested | Status | Notes |
|--------------|-------------|-------------|--------|-------|
| Product Display | | | [ ] Pass / [ ] Fail | |
| Shopping Cart | | | [ ] Pass / [ ] Fail | |
| B2C Checkout | | | [ ] Pass / [ ] Fail | |
| B2B Checkout | | | [ ] Pass / [ ] Fail | |
| Payment - COD | | | [ ] Pass / [ ] Fail | |
| Payment - Card (Borica) | | | [ ] Pass / [ ] Fail | |
| Payment - Leasing (TBI) | | | [ ] Pass / [ ] Fail | |
| Shipping - Econt | | | [ ] Pass / [ ] Fail | |
| Shipping - Speedy | | | [ ] Pass / [ ] Fail | |
| Order Management | | | [ ] Pass / [ ] Fail | |
| Emails | | | [ ] Pass / [ ] Fail | |
| PDF Invoices | | | [ ] Pass / [ ] Fail | |
| External Feeds | | | [ ] Pass / [ ] Fail | |
| Analytics Tracking | | | [ ] Pass / [ ] Fail | |
| Mobile Testing | | | [ ] Pass / [ ] Fail | |

---

## Final Approval

**QA Manager Approval:**

Name: ___________________________

Signature: ___________________________

Date: ___________________________

**Project Manager Approval:**

Name: ___________________________

Signature: ___________________________

Date: ___________________________

---

## Important Notes

1. **Display Format:** All customer-facing prices must show `XX.XX € / YY.YY лв.` (Euro first, Lev second)

2. **Conversion Rate:** 1 EUR = 1.95583 BGN (this is the official fixed rate)

3. **Tracking/Analytics:** Facebook Pixel and Google Analytics should send EUR only (not dual display)

4. **Payment Gateways:** Must process in EUR

5. **Email/PDF:** Should show dual price format for customer clarity

6. **Historical Data:** Pre-migration orders will show converted Euro amounts

---

**Testing Period:** _______________

**Go-Live Date:** January 1, 2026

**Document Version:** 1.0

**Last Updated:** 2026-01-01
