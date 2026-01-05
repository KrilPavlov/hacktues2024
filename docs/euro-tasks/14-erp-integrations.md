# Task 14: ERP & Marketplace Integrations

## Objective
Update external integrations (Gensoft, Emag, Linsonmoto) for EUR pricing.

**Note:** ERP and marketplace integrations deal with database values (EUR only). The dual display format (`10.00 € / 19.56 лв.`) is handled separately in frontend tasks (see Task 12, 16).

---

## 1. Gensoft ERP

### Files:
- `app/Libraries/Gensoft.php`
- `app/Console/Commands/SyncGensoft.php`

### Current Behavior:
- Syncs `WholeSalePrice` from Gensoft
- Calculates retail: `value = (WholeSalePrice / 0.65)`
- Stores in `Item.price` and `Item.value`

### Required Action:

**IMPORTANT:** Coordinate with Gensoft about EUR transition.

Options:
1. **Gensoft sends EUR prices** - No code changes, prices stored directly
2. **Gensoft continues BGN, convert on sync** - Add conversion logic temporarily

### If Gensoft sends BGN during transition:

```php
// In SyncGensoft.php - temporary during transition
$priceEur = $gensoftPrice / 1.95583;
$item->price = round($priceEur, 2);
```

**Remove this after Gensoft switches to EUR.**

### Checklist:
- [ ] Contact Gensoft about EUR transition timeline
- [ ] Confirm their API will send EUR prices
- [ ] Update sync command if temporary conversion needed
- [ ] Test sync after their EUR switch
- [ ] Verify wholesale price formula still applies

---

## 2. Emag Marketplace

### Files:
- `app/Services/Admin/EmagService.php`
- `app/Console/Commands/SyncEmagQty.php`

### Current Behavior:
- Uses `priceForEmag()`: `price * 1.20` (20% markup)
- Syncs stock and prices to Emag API

### Method: `priceForEmag()` in `app/Models/Item.php`

**Location:** Line 1166

**Current:**
```php
public function priceForEmag()
{
    return $this->price * 1.20;
}
```

**No change needed** - the 20% markup applies regardless of currency.

### Emag API Currency:

**IMPORTANT:** Check with Emag about their EUR transition.

- Emag Bulgaria may automatically switch to EUR
- Verify API accepts EUR prices
- Check for any currency parameter in API calls

### Checklist:
- [ ] Check Emag EUR transition timeline
- [ ] Verify API currency handling
- [ ] Test product uploads after EUR migration
- [ ] Monitor first EUR listings
- [ ] Verify price display on Emag

---

## 3. Linsonmoto Import

### Files:
- `app/Console/Commands/Import/LinsonmotoImport.php`
- `app/Jobs/DownloadFeedJob.php`
- `app/Jobs/StageProductsJob.php`
- `app/Jobs/ProcessProductChunkJob.php`
- `app/Jobs/CheckExistingItemInLinsonmotoJob.php`

### Current Behavior:
- Downloads XML feed from Linsonmoto
- Extracts `sale_price` and stores in `Item.price`

### Required Action:

**IMPORTANT:** Verify Linsonmoto feed currency after EUR adoption.

### If feed sends BGN during transition:

```php
// In StageProductsJob.php or ProcessProductChunkJob.php
$priceEur = $linsonmotoPrice / 1.95583;
$item->price = round($priceEur, 2);
```

**Remove this after Linsonmoto switches to EUR.**

### Checklist:
- [ ] Contact Linsonmoto about feed currency
- [ ] Verify `sale_price` field will be EUR
- [ ] Update import job if conversion needed
- [ ] Test import after their EUR switch
- [ ] Verify imported product prices

---

## 4. Export Commands

### Facebook Export
**File:** `app/Console/Commands/ExportFacebook.php`

Uses `getFinalPrice()` - will work with EUR after model updates.

### XML Exports
**Files:**
- `app/Console/Commands/ExportProductsXml.php`
- `app/Console/Commands/ExportProductsB2bXml.php`
- `app/Console/Commands/ExportProductsB2bCsv.php`

Use `getFinalPrice()` - will work with EUR after model updates.

### Fixed Delivery Cost

Check for hardcoded delivery costs:

**Current (BGN):**
```php
$deliveryCost = 3.95;
```

**Change to (EUR):**
```php
$deliveryCost = 2.02; // 3.95 / 1.95583
```

---

## 5. Prices Export (Excel)

### File: `app/Exports/PricesExport.php`

**Current:**
```php
return priceFormat($item->getFinalPrice() / 1.2);  // Remove VAT
```

**No change needed** - uses model method and VAT calculation.

---

## Timeline Coordination

| Provider | Contact Date | EUR Date | Status |
|----------|--------------|----------|--------|
| Gensoft | [ ] | [ ] | Unknown |
| Emag | [ ] | [ ] | Unknown |
| Linsonmoto | [ ] | [ ] | Unknown |

---

## Temporary Conversion Flag (Optional)

If external systems transition at different times:

```php
// config/integrations.php
return [
    'gensoft_currency' => env('GENSOFT_CURRENCY', 'EUR'),
    'linsonmoto_currency' => env('LINSONMOTO_CURRENCY', 'EUR'),
];

// In sync commands:
if (config('integrations.gensoft_currency') === 'BGN') {
    $price = $price / 1.95583;
}
```

---

## Master Checklist

### Gensoft
- [ ] Contact Gensoft support
- [ ] Confirm EUR transition date
- [ ] Update sync command if needed
- [ ] Test sync
- [ ] Remove temporary conversion after full transition

### Emag
- [ ] Check Emag EUR timeline
- [ ] Verify API currency handling
- [ ] Test product sync
- [ ] Monitor listings

### Linsonmoto
- [ ] Contact Linsonmoto
- [ ] Verify feed currency
- [ ] Update import if needed
- [ ] Test import
- [ ] Remove temporary conversion after full transition

### Exports
- [ ] Update delivery cost in XML exports
- [ ] Regenerate all feeds after database migration
- [ ] Verify export files have correct EUR prices
