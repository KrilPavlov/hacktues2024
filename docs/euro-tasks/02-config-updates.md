# Task 02: Configuration Updates

## Objective
Update all configuration files to use EUR instead of BGN.

---

## Files to Modify

### 1. `config/app.php`

**Location:** Line 16

**Current:**
```php
'bgn_to_eur' => env('BGN_TO_EUR', 1.95583),
```

**Change to:**
```php
// Remove this line entirely, or keep for backwards compatibility:
'bgn_to_eur' => 1, // No conversion needed post-EUR adoption
```

---

### 2. `config/website.php`

**Location:** Lines 40-41

**Current:**
```php
'eur_bgn_rate' => 1.95583,
'bgn_eur_rate' => 0.51129
```

**Change to:**
```php
// Remove these lines entirely, or set to 1:
'eur_bgn_rate' => 1,
'bgn_eur_rate' => 1
```

---

### 3. `config/borica.php`

**Location:** Line 10

**Current:**
```php
'currency' => env('BORICA_CURRENCY', 'BGN'),
```

**Change to:**
```php
'currency' => env('BORICA_CURRENCY', 'EUR'),
```

---

### 4. `.env` file (Production)

**Current values to update:**
```env
BGN_TO_EUR=1.95583
BORICA_CURRENCY=BGN
```

**Change to:**
```env
# BGN_TO_EUR=1  # Can be removed
BORICA_CURRENCY=EUR
```

---

### 5. `.env.example` file

Update for documentation purposes:
```env
# Currency (EUR after Jan 2026)
BORICA_CURRENCY=EUR
```

---

## Verification Commands

After making changes, clear config cache:

```bash
php artisan config:clear
php artisan config:cache
```

Verify values:
```bash
php artisan tinker
>>> config('app.bgn_to_eur')
>>> config('website.eur_bgn_rate')
>>> config('borica.currency')
```

---

## Checklist

- [ ] Update `config/app.php` - remove or neutralize `bgn_to_eur`
- [ ] Update `config/website.php` - remove rate configs
- [ ] Update `config/borica.php` - change default to EUR
- [ ] Update production `.env` file
- [ ] Update `.env.example` for documentation
- [ ] Clear and rebuild config cache
- [ ] Verify all config values return expected results

---

## Notes

- These changes should be deployed **before** the database migration
- Ensure Borica terminal is configured for EUR before changing `BORICA_CURRENCY`
- Keep old values commented out initially for quick rollback if needed
