# Econt & Speedy Shipping Providers Implementation Guide

This document provides a comprehensive guide for implementing Econt and Speedy courier shipping integrations for an e-commerce checkout flow. The guide is designed to be framework-agnostic and focuses on business logic, API patterns, and data flows.

---

## Table of Contents

1. [Overview](#overview)
2. [Environment Configuration](#environment-configuration)
3. [Econt API Integration](#econt-api-integration)
4. [Speedy API Integration](#speedy-api-integration)
5. [Checkout Flow Integration](#checkout-flow-integration)
6. [Admin Waybill Management](#admin-waybill-management)
7. [Data Models](#data-models)
8. [Frontend Integration](#frontend-integration)
9. [Common Patterns](#common-patterns)

---

## Overview

Both Econt and Speedy are Bulgarian courier services that provide:
- **Two delivery modes**: Office pickup and Address delivery
- **Real-time price calculation** based on weight, COD amount, declared value
- **Waybill/label generation** for shipments
- **Shipment tracking**
- **Waybill cancellation**

### Key Concepts

| Concept | Description |
|---------|-------------|
| **Office Delivery** | Customer picks up package at courier office |
| **Address Delivery** | Courier delivers to customer's address |
| **COD (Cash on Delivery)** | Customer pays for goods upon delivery |
| **Declared Value** | Insurance value for the shipment |
| **Waybill/Label** | Shipping document with tracking number |

---

## Environment Configuration

### Econt Required Variables
```env
ECONT_URL=https://ee.econt.com/services/     # API base URL (use demo.econt.com for testing)
ECONT_USER=your_username                       # API credentials
ECONT_PASSWORD=your_password
ECONT_SENDER_OFFICE_CODE=1056                  # Default sending office code
SENDER_NAME="Your Company Name"                # Sender display name
SENDER_PHONE=0888888888                        # Sender phone number
```

### Speedy Required Variables
```env
SPEEDY_USER=your_username                      # API credentials
SPEEDY_PASS=your_password
```

### Additional Business Configuration
```env
SENDER_AGENT="Your Agent Name"                 # Agent name for waybills (Econt)
```

---

## Econt API Integration

### API Base Details
- **Authentication**: HTTP Basic Auth
- **Content-Type**: JSON
- **Country Code**: `BGR` (Bulgaria)

### API Endpoints

| Endpoint | Method | Description |
|----------|--------|-------------|
| `Nomenclatures/NomenclaturesService.getCities.json` | POST | Get all cities |
| `Nomenclatures/NomenclaturesService.getOffices.json` | POST | Get offices (optionally by city) |
| `Nomenclatures/NomenclaturesService.getStreets.json` | POST | Get streets for a city |
| `Shipments/LabelService.createLabel.json` | POST | Create/Calculate label |
| `Shipments/LabelService.deleteLabels.json` | POST | Cancel waybill |
| `Shipments/ShipmentService.getShipmentStatuses.json` | POST | Track shipment |

### Get Cities
```json
// Request
{
  "countryCode": "BGR"
}

// Response
{
  "cities": [
    {
      "id": 12345,
      "name": "София",
      "nameEn": "Sofia",
      "postCode": "1000"
    }
  ]
}
```

### Get Offices by City
```json
// Request
{
  "countryCode": "BGR",
  "cityID": 12345
}

// Response
{
  "offices": [
    {
      "id": 1,
      "code": "1056",
      "name": "София - Централен",
      "address": {
        "fullAddress": "ул. Example 1"
      }
    }
  ]
}
```

### Get Streets by City
```json
// Request
{
  "cityID": 12345
}

// Response
{
  "streets": [
    {
      "id": 1,
      "name": "ул. Витошка"
    }
  ]
}
```

### Calculate Delivery Price (Office)
```json
// Request
{
  "label": {
    "senderClient": {
      "name": "Sender Name",
      "phones": ["0888888888"]
    },
    "senderOfficeCode": "1056",
    "receiverClient": {
      "name": "Receiver Name",
      "phones": ["0888888888"]
    },
    "receiverOfficeCode": "OFFICE_CODE",
    "packCount": 1,
    "shipmentType": "PACK",
    "weight": 1.5,
    "shipmentDescription": "Product description",
    "services": {
      "cdAmount": 50.00,           // COD amount
      "smsNotification": true,
      "payAfterAccept": 1,          // Pay after inspection
      "declaredValueAmount": 50.00,
      "declaredValueCurrency": "BGN",
      "cdPayOptionsTemplate": "CD206040"  // Payment template ID
    },
    "paymentSenderMethod": "cash"   // Sender pays delivery
  },
  "mode": "calculate"               // Use "create" to actually create label
}

// Response (success)
{
  "label": {
    "totalPrice": 5.50,
    "discountAmount": -0.50,        // Negative = discount applied
    "shipmentNumber": "12345678"    // Only when mode=create
  }
}

// Response (error)
{
  "message": "Error message",
  "innerErrors": [
    {
      "message": "Detailed error"
    }
  ]
}
```

### Calculate Delivery Price (Address)
```json
// Request - same as office but with receiverAddress instead of receiverOfficeCode
{
  "label": {
    "senderClient": {...},
    "senderOfficeCode": "1056",
    "receiverClient": {...},
    "receiverAddress": {
      "city": {
        "country": { "code3": "BGR" },
        "name": "София",
        "postCode": "1000"
      },
      "other": "ул. Витошка 100"    // Full address as string
    },
    "packCount": 1,
    "shipmentType": "PACK",
    "weight": 1.5,
    "services": {...}
  },
  "mode": "calculate"
}
```

### Create Waybill (Full Request)
```json
{
  "label": {
    "senderClient": {
      "name": "Company Name",
      "phones": ["0888888888"],
      "clientNumber": "YOUR_CLIENT_NUMBER"  // Econt client number
    },
    "senderAgent": {
      "name": "Agent Name",
      "phones": ["0888888888"]
    },
    "senderOfficeCode": "1056",
    "sendDate": "2024-01-15",
    "holidayDeliveryDay": "workday",
    "receiverClient": {
      "name": "Customer Name",
      "phones": ["0899999999"],
      "smsNo": "0899999999"
    },
    "receiverOfficeCode": "OFFICE_CODE",    // OR receiverAddress for address delivery
    "packCount": 1,
    "shipmentType": "PACK",
    "weight": 1.5,
    "shipmentDescription": "Order #123",
    "services": {
      "cdAmount": 50.00,
      "smsNotification": true,
      "declaredValueAmount": 50.00,
      "declaredValueCurrency": "BGN",
      "cdPayOptionsTemplate": "CD206040"
    },
    "payment": {
      "side": "SENDER",               // Who pays delivery
      "method": "CREDIT",             // Payment method
      "key_word": "YOUR_CLIENT_NUMBER"
    },
    "payAfterAccept": 1,
    "juridicalEntity": false,         // true if receiver is company
    "packingListType": "digital",
    "packingList": [
      {
        "inventoryNum": "Order #123",
        "description": "Product description",
        "weight": 1.5,
        "count": 1,
        "price": 50.00
      }
    ]
  },
  "mode": "create"
}

// Response
{
  "label": {
    "shipmentNumber": "12345678901",
    "totalPrice": 5.50,
    "pdfURL": "https://..."           // Direct link to PDF label
  }
}
```

### Payment Configuration
```
// Sender pays delivery (common for free delivery)
"paymentSenderMethod": "credit"   // or "cash"
"method": "YOUR_CLIENT_NUMBER"

// Receiver pays delivery
"paymentReceiverMethod": "cash"
```

### Cancel Waybill
```json
// Request
{
  "shipmentNumbers": ["12345678901"]
}

// Response
{
  "results": [
    { "error": null }    // null = success
  ]
}
```

### Track Shipment
```json
// Request
{
  "shipmentNumbers": ["12345678901"]
}
```

---

## Speedy API Integration

### API Base Details
- **Base URL**: `https://api.speedy.bg/v1`
- **Authentication**: Username/password in request body
- **Content-Type**: JSON
- **Country ID**: `100` (Bulgaria)

### API Endpoints

| Endpoint | Method | Description |
|----------|--------|-------------|
| `/location/site` | POST | Search cities |
| `/location/office` | POST | Get offices |
| `/location/street` | POST | Get streets |
| `/calculate` | POST | Calculate delivery price |
| `/shipment` | POST | Create shipment |
| `/shipment/cancel` | POST | Cancel shipment |
| `/print` | POST | Generate PDF label |
| `/track` | POST | Track shipment |

### Search Cities
```json
// Request
{
  "userName": "username",
  "password": "password",
  "countryId": 100,
  "name": "Sofia",
  "region": null
}

// Response
{
  "sites": [
    {
      "id": 68134,
      "name": "СОФИЯ",
      "postCode": "1000",
      "region": "СОФИЯ (СТОЛИЦА)"
    }
  ]
}
```

### Get Offices
```json
// Request
{
  "userName": "username",
  "password": "password",
  "name": "",               // Search query
  "siteName": "СОФИЯ",
  "siteId": 68134
}

// Response
{
  "offices": [
    {
      "id": 1,
      "type": "OFFICE",     // Filter by this - only show "OFFICE" type
      "name": "София - Централен",
      "address": {
        "fullAddressString": "ул. Example 1"
      }
    }
  ]
}
```

**Important**: Filter offices by `type === "OFFICE"` to exclude APT machines.

### Get Streets
```json
// Request
{
  "userName": "username",
  "password": "password",
  "siteId": 68134,
  "name": "Витошка"
}

// Response
{
  "streets": [
    {
      "id": 1,
      "name": "ул. Витошка"
    }
  ]
}
```

### Calculate Delivery Price
```json
// Request (Office Delivery)
{
  "userName": "username",
  "password": "password",
  "recipient": {
    "privatePerson": true,
    "pickupOfficeId": 123
  },
  "service": {
    "autoAdjustPickupDate": true,
    "serviceIds": [505],            // Standard service ID
    "additionalServices": {
      "cod": {
        "amount": 50.00,
        "processingType": "POSTAL_MONEY_TRANSFER"
      },
      "declaredValue": {
        "amount": 50.00,
        "fragile": true
      }
    }
  },
  "content": {
    "parcelsCount": 1,
    "totalWeight": 1.5
  },
  "payment": {
    "courierServicePayer": "SENDER"   // or "RECIPIENT"
  }
}

// Request (Address Delivery) - change recipient structure
{
  "recipient": {
    "privatePerson": true,
    "addressLocation": {
      "siteId": 68134,
      "postCode": 1000
    }
  }
}

// Response
{
  "calculations": [
    {
      "price": {
        "total": 6.50
      }
    }
  ]
}

// Response (error)
{
  "error": {
    "message": "Error description"
  }
}
```

### Create Shipment
```json
// Request
{
  "userName": "username",
  "password": "password",
  "recipient": {
    "clientName": "Customer Name",
    "phone1": { "number": "0899999999" },
    "privatePerson": true,            // false for companies
    "contactName": "Contact Person",  // Required if privatePerson=false
    "pickupOfficeId": 123             // OR "address": {...} for address delivery
  },
  "service": {
    "autoAdjustPickupDate": true,
    "serviceId": 505,
    "additionalServices": {
      "cod": {
        "amount": 50.00,
        "processingType": "POSTAL_MONEY_TRANSFER"
      },
      "declaredValue": {
        "amount": 50.00,
        "fragile": true
      },
      "obpd": {                       // Open before payment
        "option": "OPEN",
        "returnShipmentServiceId": 505,
        "returnShipmentPayer": "SENDER"
      }
    }
  },
  "content": {
    "parcelsCount": 1,
    "totalWeight": 1.5,
    "contents": "Product description",
    "package": "пакет"
  },
  "payment": {
    "courierServicePayer": "SENDER"   // or "RECIPIENT"
  },
  "shipmentNote": "Delivery notes"
}

// Response
{
  "id": "123456789",
  "parcels": [
    { "id": "987654321" }
  ]
}
```

### Address Delivery Recipient Structure
```json
{
  "recipient": {
    "clientName": "Customer Name",
    "phone1": { "number": "0899999999" },
    "privatePerson": true,
    "address": {
      "siteId": 68134,
      "addressNote": "ул. Витошка 100, ап. 5"
    }
  }
}
```

### Print Label (PDF)
```json
// Request
{
  "userName": "username",
  "password": "password",
  "paperSize": "A6",
  "parcels": [
    { "parcel": { "id": "987654321" } }
  ]
}

// Response: Binary PDF content
```

### Cancel Shipment
```json
// Request
{
  "userName": "username",
  "password": "password",
  "shipmentId": "123456789",
  "comment": "Cancellation reason"
}
```

### Track Shipment
```json
// Request
{
  "userName": "username",
  "password": "password",
  "parcels": [{ "id": "987654321" }]
}
```

---

## Checkout Flow Integration

### 1. Delivery Method Selection

The checkout should support these delivery options:
- Standard delivery (fixed price from database)
- Econt to Office
- Econt to Address
- Speedy to Office
- Speedy to Address

### 2. Dynamic Form Fields by Delivery Type

| Delivery Type | Required Fields |
|---------------|-----------------|
| Econt Office | City (searchable), Office (searchable) |
| Econt Address | City (searchable), Street (searchable or text), Building number |
| Speedy Office | City (searchable), Office (searchable) |
| Speedy Address | City (searchable), Address (text) |

### 3. Price Calculation Flow

```
1. User selects delivery method
2. User fills location fields (city, office/address)
3. Frontend calls price calculation API
4. Backend returns calculated price
5. Price is displayed and added to order total
```

### 4. Calculation Request Parameters

| Parameter | Description |
|-----------|-------------|
| `delivery_method` | "office" or "address" |
| `city_id` | Selected city ID |
| `office` | Office ID (for office delivery) |
| `post_code` | Postal code |
| `street` | Street address (for address delivery) |
| `weight` | Total cart weight |
| `amount` | Order total (for COD) |
| `declared_value` | Insurance value (usually = amount) |
| `free_delivery` | Boolean flag |

### 5. Final Price Calculation Logic

```
// Econt
final_price = api_total_price + abs(discount_amount)

// Speedy (with additional markup)
final_price = api_total_price + additional_weight_surcharge
```

### Speedy Weight-Based Additional Pricing
This is a custom business rule for adding markup to Speedy prices:

```javascript
function calculateAdditionalPrice(weight) {
  if (weight <= 3)  return 1.03;
  if (weight <= 6)  return 2.97;
  if (weight <= 10) return 2.97;
  if (weight <= 20) return 6.86;
  return 9.78;  // > 20kg
}
```

---

## Admin Waybill Management

### Waybill Creation Flow

1. Admin opens order details
2. Selects courier (Econt/Speedy)
3. Selects delivery method (office/address)
4. Fills/confirms recipient details
5. Specifies weight, declared value, package count
6. Optionally changes who pays delivery (sender/recipient)
7. Submits to create waybill
8. System stores tracking number and updates order status

### Required Fields for Waybill Creation

| Field | Description |
|-------|-------------|
| `courier` | "econt" or "speedy" |
| `delivery_method` | "office" or "address" |
| `client_name` | Recipient name |
| `phone` | Recipient phone |
| `city` | City ID |
| `office` | Office ID (if office delivery) |
| `street` | Street address (if address delivery) |
| `weight` | Package weight in kg |
| `amount` | COD amount |
| `declared_value` | Insurance value |
| `packages_count` | Number of packages |
| `waybill_content` | Description of contents |
| `courier_payer` | "SENDER" or "RECIPIENT" |
| `legal_person` | Boolean - is receiver a company |
| `contact_name` | Required if legal_person=true |

### Waybill Display

- **Econt**: Returns `pdfURL` in response - redirect to this URL
- **Speedy**: Call `/print` endpoint, save PDF locally, serve file

### Waybill Cancellation

```
1. Call courier API to cancel
2. Check response for errors
3. Clear tracking number from order
4. Log cancellation event
```

---

## Data Models

### Order Shipping Data

Store this information when order is placed:

```json
{
  "courier": "econt|speedy|null",
  "delivery_type": "office|address",
  "city_id": 12345,
  "city_name": "София",
  "post_code": "1000",
  "office_id": 123,
  "office_data": { /* serialized office object */ },
  "street": "ул. Витошка 100",
  "address_note": "Additional notes"
}
```

### Order Tracking Data

```json
{
  "tracking_number": "12345678901",
  "waybill_response": { /* full API response */ },
  "speedy_parcels": [{ "id": "..." }]  // Speedy may return multiple parcels
}
```

### Delivery Method Configuration

Store delivery methods in database:

```json
{
  "id": 1,
  "name": "Econt до офис",
  "courier": "econt",        // null for standard delivery
  "type": "office",          // office|address
  "price_tiers": [           // Weight-based pricing
    { "max_weight": 1, "price": 5.00 },
    { "max_weight": 5, "price": 7.00 }
  ]
}
```

---

## Frontend Integration

### Dynamic Field Visibility

```javascript
// Show/hide fields based on delivery method
function updateDeliveryFields(method) {
  const isEcont = method.courier === 'econt';
  const isSpeedy = method.courier === 'speedy';
  const isOffice = method.type === 'office';

  showElement('city-select', isEcont || isSpeedy);
  showElement('office-select', isOffice);
  showElement('street-input', !isOffice);
  showElement('street-select', isEcont && !isOffice);  // Econt has street lookup
}
```

### City Search Select (Select2-style)

```javascript
// Initialize searchable city dropdown
function initCitySelect(courier) {
  const endpoint = courier === 'econt' ? '/econt/cities' : '/speedy/cities';

  initSelect2({
    ajax: {
      url: endpoint,
      data: params => ({ q: params.term }),
      processResults: data => ({
        results: data.map(city => ({
          id: city.id,
          text: `${city.name} - ${city.post_code}`,
          postCode: city.post_code
        }))
      })
    },
    minimumInputLength: 2
  });
}
```

### Office Search Select

```javascript
function initOfficeSelect(courier, cityId) {
  const endpoint = courier === 'econt' ? '/econt/offices' : '/speedy/offices';

  initSelect2({
    ajax: {
      url: endpoint,
      data: params => ({
        q: params.term,
        city_id: cityId
      }),
      processResults: data => ({
        results: data.map(office => ({
          id: office.id,
          text: `${office.name} - ${office.address}`,
          code: office.code
        }))
      })
    },
    minimumInputLength: 0
  });
}
```

### Price Calculation on Change

```javascript
async function calculateDeliveryPrice() {
  const courier = getSelectedCourier();
  const endpoint = courier === 'econt' ? '/econt/delivery' : '/speedy/delivery';

  const response = await fetch(endpoint, {
    method: 'POST',
    body: JSON.stringify({
      delivery_method: getDeliveryMethod(),
      city_id: getCityId(),
      office: getOfficeId(),
      post_code: getPostCode(),
      street: getStreet(),
      weight: getCartWeight(),
      amount: getCartTotal(),
      declared_value: getCartTotal(),
      free_delivery: isFreeDelivery()
    })
  });

  const data = await response.json();
  if (data.success) {
    updateDeliveryPrice(data.price);
  } else {
    showError(data.message);
  }
}
```

### Reactive Updates

Trigger price recalculation when:
- Delivery method changes
- City selection changes
- Office selection changes
- Street/address changes
- Cart total changes

---

## Common Patterns

### 1. Retry Logic

Both APIs can occasionally fail. Implement retry:

```javascript
async function callWithRetry(fn, maxAttempts = 3) {
  let attempt = 0;
  while (attempt < maxAttempts) {
    const result = await fn();
    if (result) return result;
    attempt++;
  }
  throw new Error('Max retry attempts reached');
}
```

### 2. Error Extraction (Econt)

Econt returns nested errors:

```javascript
function extractEcontError(response) {
  let errorMsg = '';
  let current = response;

  while (current) {
    if (current.message) {
      errorMsg += current.message + ' ';
    }
    current = current.innerErrors?.[0];
  }

  return errorMsg.trim();
}
```

### 3. Search Filtering

Filter results client-side for better UX:

```javascript
function filterByName(items, query) {
  const lowerQuery = query.toLowerCase();
  return items.filter(item =>
    item.name.toLowerCase().includes(lowerQuery) ||
    item.nameEn?.toLowerCase().includes(lowerQuery)
  );
}
```

### 4. Office Data Serialization

Store full office object for later waybill creation:

```javascript
// When saving order
orderShipping.office_data = JSON.stringify(selectedOffice);

// When creating waybill
const office = JSON.parse(orderShipping.office_data);
```

### 5. Free Delivery Handling

```javascript
// During checkout
if (cartTotal >= freeDeliveryThreshold || hasFreeDeliveryProduct) {
  deliveryPrice = 0;
  paymentPayer = 'SENDER';  // Sender always pays when free
}

// When creating waybill with free delivery
codAmount = orderTotal;  // Don't add delivery to COD
courierPayer = 'SENDER';  // Business pays delivery
```

---

## API Response Transformations

### Econt City Resource
```json
{
  "id": "city_id",
  "text": "City Name - PostCode",
  "city_name": "City Name",
  "post_code": "1000"
}
```

### Econt Office Resource
```json
{
  "id": "office_id",
  "code": "office_code",
  "name": "Office Name",
  "text": "Office Name - Full Address",
  "address": { /* full address object */ }
}
```

### Speedy Site Resource
```json
{
  "id": "site_id",
  "text": "City Name - PostCode",
  "region": "Region Name",
  "post_code": "1000"
}
```

### Speedy Office Resource
```json
{
  "id": "office_id",
  "text": "Office Name - Full Address"
}
```

---

## Summary Checklist

### Backend Implementation
- [ ] Create Econt API client with authentication
- [ ] Create Speedy API client with authentication
- [ ] Implement city search endpoints
- [ ] Implement office search endpoints
- [ ] Implement street search endpoints (Econt)
- [ ] Implement delivery price calculation endpoints
- [ ] Implement waybill creation logic
- [ ] Implement waybill cancellation logic
- [ ] Implement PDF generation/redirect for labels
- [ ] Add error handling with retry logic

### Database
- [ ] Store courier preference in order shipping data
- [ ] Store office/address details
- [ ] Store tracking number
- [ ] Store waybill response for PDF access

### Frontend
- [ ] Dynamic form based on delivery method
- [ ] Searchable city dropdown
- [ ] Searchable office dropdown
- [ ] Real-time price calculation
- [ ] Error message display
- [ ] Loading states during API calls

### Admin Panel
- [ ] Waybill creation form
- [ ] Courier selection
- [ ] Delivery method toggle
- [ ] Price calculation preview
- [ ] PDF label viewing
- [ ] Waybill cancellation
