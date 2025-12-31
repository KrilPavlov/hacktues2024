# Task 08: Econt Courier Integration

## Objective
Update Econt courier integration to use EUR for COD and declared values.

---

## Files to Modify

1. `app/Libraries/Econt.php`
2. `app/Http/Controllers/Api/EcontController.php`
3. `app/Http/Controllers/Admin/OrderWaybillController.php`

---

## Pre-requisites (IMPORTANT)

Before making code changes:

1. **Contact Econt support** to verify EUR COD support
2. **Confirm API accepts EUR** for declared values
3. **Get updated API documentation** if any

---

## File 1: `app/Libraries/Econt.php`

### Location 1: `claculateDelivery()` method

**Lines:** 117-118

**Current:**
```php
'declaredValueAmount' => $amount,
'declaredValueCurrency' => 'BGN',
```

**Change to:**
```php
'declaredValueAmount' => $amount,
'declaredValueCurrency' => 'EUR',
```

---

### Location 2: `claculateDeliveryOffice()` method

**Lines:** 166-167

**Current:**
```php
'declaredValueAmount' => $amount,
'declaredValueCurrency' => 'BGN',
```

**Change to:**
```php
'declaredValueAmount' => $amount,
'declaredValueCurrency' => 'EUR',
```

---

### Location 3: `createLabel()` method

**Lines:** 226-227

**Current:**
```php
'declaredValueAmount' => $amount,
'declaredValueCurrency' => 'BGN',
```

**Change to:**
```php
'declaredValueAmount' => $amount,
'declaredValueCurrency' => 'EUR',
```

---

### Location 4: `createLabelToOffice()` method

**Lines:** 295-296

**Current:**
```php
'declaredValueAmount' => $amount,
'declaredValueCurrency' => 'BGN',
```

**Change to:**
```php
'declaredValueAmount' => $amount,
'declaredValueCurrency' => 'EUR',
```

---

## Quick Find & Replace

In `app/Libraries/Econt.php`, replace all occurrences:

**Find:**
```php
'declaredValueCurrency' => 'BGN',
```

**Replace with:**
```php
'declaredValueCurrency' => 'EUR',
```

**Expected:** 4 replacements

---

## File 2: `app/Http/Controllers/Api/EcontController.php`

Review methods that pass amounts to Econt library. The amounts will already be in EUR after database migration.

**No direct changes needed** if library is updated.

---

## File 3: `app/Http/Controllers/Admin/OrderWaybillController.php`

### Waybill Generation

**Location:** Lines 127-156

Review `generateEcontWaybill()` method. Amounts passed to Econt methods:
- `$request->amount` (COD amount)
- `$request->declared_value` (insurance value)

**No direct changes needed** - these values will be in EUR after migration.

---

## Testing Checklist

### Econt Sandbox Testing
- [ ] Test delivery calculation (address)
- [ ] Test delivery calculation (office)
- [ ] Test label generation with COD
- [ ] Test label generation without COD
- [ ] Verify declared value is accepted in EUR
- [ ] Check price responses are in EUR

### Test Cases

| Scenario | COD Amount | Declared Value | Expected |
|----------|------------|----------------|----------|
| No COD | 0 | 50.00 EUR | Label created |
| With COD | 100.00 EUR | 100.00 EUR | Label with COD |
| High value | 0 | 500.00 EUR | Label with insurance |

---

## API Response Changes

After EUR adoption, Econt API responses may include:
```json
{
  "label": {
    "totalPrice": 5.50,
    "currency": "EUR"
  }
}
```

Verify response parsing handles this correctly.

---

## Checklist

- [ ] Contact Econt support for EUR confirmation
- [ ] Update `claculateDelivery()` - line 118
- [ ] Update `claculateDeliveryOffice()` - line 167
- [ ] Update `createLabel()` - line 227
- [ ] Update `createLabelToOffice()` - line 296
- [ ] Test delivery calculations
- [ ] Test label generation
- [ ] Test COD waybills
- [ ] Monitor first EUR shipments

---

## Econt Support Contact

When contacting Econt, ask:
- Is EUR supported for COD (`cdAmount`)?
- Is EUR supported for declared value (`declaredValueCurrency`)?
- Will API responses change after EUR adoption?
- Any changes to authentication or endpoints?
