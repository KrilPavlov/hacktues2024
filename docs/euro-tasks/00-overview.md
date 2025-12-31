# EUR Migration Task Overview

## Context
Bulgaria adopts Euro on January 1, 2026. Conversion rate: **1.95583 BGN = 1 EUR**

## Task Files

| # | File | Description | Priority |
|---|------|-------------|----------|
| 01 | `01-database-migration.md` | Database schema changes and data conversion | HIGH |
| 02 | `02-config-updates.md` | Configuration files (.env, config/*.php) | HIGH |
| 03 | `03-backend-helpers.md` | Helper functions in app/helpers.php | HIGH |
| 04 | `04-backend-models.md` | Model changes (Order, OrderItem, Item) | HIGH |
| 05 | `05-backend-controllers.md` | Controller currency logic | MEDIUM |
| 06 | `06-payment-borica.md` | Borica payment gateway | HIGH |
| 07 | `07-payment-tbi.md` | TBI Bank leasing integration | MEDIUM |
| 08 | `08-shipping-econt.md` | Econt courier integration | HIGH |
| 09 | `09-shipping-speedy.md` | Speedy courier integration | HIGH |
| 10 | `10-frontend-vue.md` | Vue.js components | MEDIUM |
| 11 | `11-frontend-javascript.md` | JavaScript (app.js) | MEDIUM |
| 12 | `12-frontend-blade.md` | Blade templates | MEDIUM |
| 13 | `13-tracking-analytics.md` | Facebook, Google Analytics, Feeds | LOW |
| 14 | `14-erp-integrations.md` | Gensoft, Emag, Linsonmoto | MEDIUM |
| 15 | `15-testing-checklist.md` | Testing procedures | HIGH |

## Execution Order

**Phase 1 - Preparation:**
1. `02-config-updates.md` - Update configs first
2. `03-backend-helpers.md` - Update helper functions
3. `04-backend-models.md` - Update models

**Phase 2 - Integrations:**
4. `06-payment-borica.md` - Payment gateway
5. `07-payment-tbi.md` - Leasing
6. `08-shipping-econt.md` - Econt
7. `09-shipping-speedy.md` - Speedy

**Phase 3 - Frontend:**
8. `10-frontend-vue.md` - Vue components
9. `11-frontend-javascript.md` - JavaScript
10. `12-frontend-blade.md` - Templates

**Phase 4 - External:**
11. `13-tracking-analytics.md` - Tracking
12. `14-erp-integrations.md` - ERP sync
13. `05-backend-controllers.md` - Controllers

**Phase 5 - Database & Testing:**
14. `01-database-migration.md` - Data migration (run on migration day)
15. `15-testing-checklist.md` - Verify everything

## Quick Reference

| Current | After Migration |
|---------|-----------------|
| `лв.` | `€` |
| `BGN` | `EUR` |
| `1.95583` rate | `1` (no conversion) |
| `convertInEur($price)` | `priceFormat($price) . ' €'` |
| `XX лв. / YY €` | `XX €` |
