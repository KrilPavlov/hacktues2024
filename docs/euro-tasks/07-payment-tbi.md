# Task 07: TBI Bank Leasing Integration

## Objective
Update TBI Bank leasing integration to work with EUR prices directly.

**Note:** TBI API already uses EUR internally. The code currently converts BGN to EUR before sending. After migration, prices are already in EUR, so conversion must be removed.

---

## Files to Modify

1. `app/Libraries/TBI/TBI.php`

---

## File: `app/Libraries/TBI/TBI.php`

### Method: `getTbiData()`

**Location:** Lines 201-228

**Current:**
```php
public function getTbiData($order, $period, $downPayment = 0)
{
    $products = $this->getItemData($order->itemsRelation);

    // Convert downPayment from BGN to EUR
    $downPaymentEur = convertInEurFloat(abs($downPayment));
    $products[] = ['name' => 'Самоучастие', 'qty' => 1, 'price' => -abs($downPaymentEur), 'category' => 0];

    if(!$order->free_delivery && $order->delivery_price){
        // Convert delivery_price from BGN to EUR
        $deliveryPriceEur = convertInEurFloat($order->delivery_price);
        $products[] = ['name' => 'Доставка', 'qty' => 1, 'price' => $deliveryPriceEur, 'category' => 0];
    }

    $data = [
        'orderid' => strval($order->number),
        // ... other fields
        'items' => $products,
        'period' => $period,
        'currency' => 'EUR'
    ];
    return $data;
}
```

**Change to:**
```php
public function getTbiData($order, $period, $downPayment = 0)
{
    $products = $this->getItemData($order->itemsRelation);

    // Post-EUR: downPayment is already in EUR
    $downPaymentEur = abs($downPayment);
    $products[] = ['name' => 'Самоучастие', 'qty' => 1, 'price' => -abs($downPaymentEur), 'category' => 0];

    if(!$order->free_delivery && $order->delivery_price){
        // Post-EUR: delivery_price is already in EUR
        $deliveryPriceEur = $order->delivery_price;
        $products[] = ['name' => 'Доставка', 'qty' => 1, 'price' => $deliveryPriceEur, 'category' => 0];
    }

    $data = [
        'orderid' => strval($order->number),
        // ... other fields
        'items' => $products,
        'period' => $period,
        'currency' => 'EUR'
    ];
    return $data;
}
```

---

### Method: `constructTbiOrderProduct()`

**Location:** Lines 336-348

**Current:**
```php
private function constructTbiOrderProduct($order_item)
{
    // Convert price from BGN to EUR
    $priceEur = convertInEurFloat($order_item->price);

    return [
        'name' => $order_item->itemRelation->name,
        'qty' => $order_item->quantity,
        'price' => $priceEur,
        'category' => $order_item->itemRelation->getFirstCategory()->id,
        'imageLink' => $order_item->itemRelation->getImagePath(),
        'currency' => 'EUR'
    ];
}
```

**Change to:**
```php
private function constructTbiOrderProduct($order_item)
{
    // Post-EUR: price is already in EUR
    return [
        'name' => $order_item->itemRelation->name,
        'qty' => $order_item->quantity,
        'price' => $order_item->price,
        'category' => $order_item->itemRelation->getFirstCategory()->id,
        'imageLink' => $order_item->itemRelation->getImagePath(),
        'currency' => 'EUR'
    ];
}
```

---

### Method: `getItemData()`

**Location:** Check for any conversion logic

Search for `convertInEurFloat` calls and remove them:

```php
// If this pattern exists:
$price = convertInEurFloat($item->price);

// Change to:
$price = $item->price;
```

---

## API Currency Parameter

The API already expects EUR:
```php
'currency' => 'EUR'
```

**No change needed** - keep this as 'EUR'.

---

## Testing Checklist

### TBI Sandbox Testing
- [ ] Test RegisterApplication with EUR prices
- [ ] Verify installment calculations are correct
- [ ] Test full leasing flow
- [ ] Check payment confirmation webhooks
- [ ] Verify order amounts match

### Test Calculations

| Item Price (EUR) | Down Payment | Expected Financed |
|------------------|--------------|-------------------|
| 100.00 | 20.00 | 80.00 |
| 500.00 | 100.00 | 400.00 |
| 1000.00 | 0.00 | 1000.00 |

---

## Checklist

- [ ] Update `getTbiData()` - remove conversion for downPayment
- [ ] Update `getTbiData()` - remove conversion for delivery_price
- [ ] Update `constructTbiOrderProduct()` - remove price conversion
- [ ] Search for any other `convertInEurFloat` calls in TBI.php
- [ ] Test in TBI sandbox environment
- [ ] Verify installment calculations
- [ ] Monitor first production leasing applications

---

## Contact TBI (If Needed)

TBI already uses EUR, but notify them of the transition:
- Confirm no changes needed on their side
- Verify test environment is available
- Get updated API documentation if any
