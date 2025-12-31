# Task 09: Speedy Courier Integration

## Objective
Update Speedy courier integration for EUR and convert weight-based surcharges.

---

## Files to Modify

1. `app/Libraries/SpeedyRest.php`
2. `app/Services/SpeedyCalculationService.php`
3. `app/Http/Controllers/Api/SpeedyController.php`

---

## Pre-requisites (IMPORTANT)

Before making code changes:

1. **Contact Speedy support** to verify EUR API handling
2. **Confirm COD currency** after Bulgaria's EUR adoption
3. **Get updated API documentation**

---

## File 1: `app/Services/SpeedyCalculationService.php`

### Method: `calculateAdditionalDeliveryPrice()`

**Location:** Lines 9-26

**Current (BGN):**
```php
public function calculateAdditionalDeliveryPrice($weight)
{
    $additionalPrice = 0;
    if ($weight <= 3) {
        $additionalPrice = 1.03;        // BGN
    } else if ($weight <= 6) {
        $additionalPrice = 2.97;        // BGN
    } else if ($weight <= 10) {
        $additionalPrice = 2.97;        // BGN
    } else if ($weight <= 20) {
        $additionalPrice = 6.86;        // BGN
    } else if ($weight > 20) {
        $additionalPrice = 9.78;        // BGN
    }
    return $additionalPrice;
}
```

**Change to (EUR):**
```php
public function calculateAdditionalDeliveryPrice($weight)
{
    $additionalPrice = 0;
    if ($weight <= 3) {
        $additionalPrice = 0.53;        // EUR (1.03 / 1.95583)
    } else if ($weight <= 6) {
        $additionalPrice = 1.52;        // EUR (2.97 / 1.95583)
    } else if ($weight <= 10) {
        $additionalPrice = 1.52;        // EUR (2.97 / 1.95583)
    } else if ($weight <= 20) {
        $additionalPrice = 3.51;        // EUR (6.86 / 1.95583)
    } else if ($weight > 20) {
        $additionalPrice = 5.00;        // EUR (9.78 / 1.95583)
    }
    return $additionalPrice;
}
```

### Conversion Reference

| Weight | BGN | EUR (÷1.95583) |
|--------|-----|----------------|
| ≤3kg | 1.03 | 0.53 |
| ≤6kg | 2.97 | 1.52 |
| ≤10kg | 2.97 | 1.52 |
| ≤20kg | 6.86 | 3.51 |
| >20kg | 9.78 | 5.00 |

---

## File 2: `app/Libraries/SpeedyRest.php`

### Method: `calculateDelivery()`

**Location:** Lines 101-108

**Current:**
```php
'cod' => [
    'amount' => $amount,
    "processingType" => "POSTAL_MONEY_TRANSFER",
],
'declaredValue' => [
    'amount' => $declared_value ?? $amount,
    'fragile' => true
]
```

**No direct changes needed** - amounts will be in EUR after database migration.

Verify Speedy API accepts EUR for these fields.

---

## File 3: `app/Http/Controllers/Api/SpeedyController.php`

### Price Calculation

**Location:** Lines 73-75

**Current:**
```php
$additionalPrice = $this->speedyCalculationService->calculateAdditionalDeliveryPrice($request->weight);
$finalPrice = $calculations['calculations'][0]['price']['total'] + $additionalPrice;
return response()->json(['success' => true, 'price' => priceFormat($finalPrice)]);
```

**No changes needed** - uses the service method which will be updated.

---

## File 4: `app/Http/Controllers/Admin/OrderWaybillController.php`

### Speedy Waybill Generation

**Location:** Lines 158-260

Review `generateSpeedyWaybill()` method. The amounts:
- `$request->amount` (COD)
- `$request->declared_value` (insurance)

Will be in EUR after migration. No direct changes needed.

---

## Testing Checklist

### Speedy Sandbox Testing
- [ ] Test delivery calculation with COD
- [ ] Test delivery calculation without COD
- [ ] Test waybill generation
- [ ] Verify weight surcharges are correct
- [ ] Check API response currency

### Test Cases

| Weight | COD | Expected Surcharge |
|--------|-----|-------------------|
| 2kg | 50.00 EUR | 0.53 EUR |
| 5kg | 100.00 EUR | 1.52 EUR |
| 15kg | 200.00 EUR | 3.51 EUR |
| 25kg | 300.00 EUR | 5.00 EUR |

---

## API Currency Handling

Verify Speedy API response structure. After EUR adoption:

```json
{
  "calculations": [{
    "price": {
      "total": 8.50,
      "currency": "EUR"
    }
  }]
}
```

---

## Checklist

- [ ] Contact Speedy support for EUR confirmation
- [ ] Update weight surcharges in `SpeedyCalculationService.php`
- [ ] Verify `SpeedyRest.php` COD handling
- [ ] Test delivery calculations
- [ ] Test waybill generation
- [ ] Verify surcharges are applied correctly
- [ ] Monitor first EUR shipments

---

## Speedy Support Contact

When contacting Speedy, ask:
- Will API automatically handle EUR after Bulgaria's adoption?
- Any changes to COD amount handling?
- Will response prices be in EUR?
- Any changes to authentication or endpoints?
