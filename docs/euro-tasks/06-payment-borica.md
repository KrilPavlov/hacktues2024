# Task 06: Borica Payment Gateway

## Objective
Update Borica payment integration to use EUR.

---

## Files to Modify

1. `app/Libraries/Borica.php`
2. `app/Http/Controllers/BoricaController.php`
3. `config/borica.php`

---

## Pre-requisites (IMPORTANT)

Before making code changes:

1. **Contact Borica support** to enable EUR processing on your terminal
2. **Get EUR sandbox credentials** for testing
3. **Verify terminal configuration** supports EUR transactions

---

## File 1: `config/borica.php`

**Location:** Line 10

**Current:**
```php
'currency' => env('BORICA_CURRENCY', 'BGN'),
```

**Change to:**
```php
'currency' => env('BORICA_CURRENCY', 'EUR'),
```

**Also update `.env`:**
```env
BORICA_CURRENCY=EUR
```

---

## File 2: `app/Libraries/Borica.php`

### Currency Property

**Location:** Line 70

**Current:**
```php
$this->currency = config('borica.currency');
```

**No change needed** - pulls from config which will be 'EUR'.

### Payment Data

**Location:** Line 138

**Current:**
```php
'CURRENCY' => $this->currency,
```

**No change needed** - uses the property set from config.

### Amount Format

**Location:** Throughout file

**Current format:**
```php
$this->amount  // float with 2 decimals
```

**No change needed** - EUR uses same 2-decimal format as BGN.

---

## File 3: `app/Http/Controllers/BoricaController.php`

### Response Handling

**Location:** Lines 70-117

Review the payment response handler. The `CURRENCY` field in responses will now be 'EUR'.

**Check:** Ensure no hardcoded 'BGN' validation exists:

```php
// If this exists, update it:
if ($request->CURRENCY != 'BGN') { ... }

// Change to:
if ($request->CURRENCY != 'EUR') { ... }
```

### Signature Verification

**Location:** Lines 119-157

The signature includes currency. Since Borica will send 'EUR', no code changes needed if config is correct.

---

## File 4: `app/Http/Controllers/CheckoutController.php`

### Borica Payment Section

**Location:** Lines 336-358

**Current:**
```php
if ($request->payment == 4) {
    $borica = new Borica;
    if ($request->mail == 'test@weband.bg') {
        $borica->setAmount(number_format(0.01, 2, '.', ''));
    } else {
        $borica->setAmount(number_format($order->amount, 2, '.', ''));
    }
    // ...
}
```

**No change needed** - amount format is already correct for EUR.

---

## Testing Checklist

### Sandbox Testing
- [ ] Configure Borica sandbox for EUR
- [ ] Test successful payment
- [ ] Test failed payment
- [ ] Test refund (if applicable)
- [ ] Verify signature validation
- [ ] Check callback/webhook handling

### Test Cases

| Test | Amount | Expected |
|------|--------|----------|
| Minimum payment | 0.01 EUR | Success |
| Normal payment | 50.00 EUR | Success |
| Large payment | 1000.00 EUR | Success |
| Invalid card | Any | Proper error |

---

## Rollback Plan

If issues arise, revert to BGN:

1. Update `.env`: `BORICA_CURRENCY=BGN`
2. Clear config cache: `php artisan config:clear`

---

## Checklist

- [ ] Contact Borica support for EUR terminal setup
- [ ] Obtain EUR sandbox credentials
- [ ] Update `config/borica.php` default to EUR
- [ ] Update `.env` with `BORICA_CURRENCY=EUR`
- [ ] Review `BoricaController.php` for hardcoded BGN
- [ ] Test in sandbox environment
- [ ] Get production EUR terminal activated
- [ ] Deploy and monitor first EUR transactions

---

## Borica Support Contact

When contacting Borica, request:
- EUR currency activation on terminal ID: `[YOUR_TERMINAL_ID]`
- EUR sandbox environment access
- Updated technical documentation for EUR
- Timeline for production EUR activation
