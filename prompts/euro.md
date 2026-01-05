# Currency Migration Analysis: BGN to EUR (Bulgaria 2026)

## Context
Analyze this project for required changes to migrate from Bulgarian Lev (BGN) to Euro (EUR) starting January 1, 2026. The official conversion rate is 1.95583 BGN = 1 EUR.

## Analysis Requirements

### 1. DATABASE ANALYSIS
- Identify all tables with price/currency columns
- Find monetary value fields (prices, amounts, totals, discounts, taxes, fees, shipping costs)
- Locate currency code storage (BGN, currency_code, etc.)
- Check for hardcoded exchange rates
- Review historical data retention requirements
- Identify constraints, indexes, and triggers involving monetary values
- Search for delivery/shipping cost calculations stored in database

### 2. APPLICATION CODE SCAN
**Backend (PHP/Laravel):**
- Currency formatters and helpers
- Price calculation logic
- Tax computation functions (VAT calculations)
- Discount/promotion engines
- Payment gateway integrations
- Invoice/receipt generation
- Reports and exports
- Seeders and factories with price data
- Config files with currency settings
- Shipping cost calculators
- Order processing workflows

**Frontend (Vue.js/Blade):**
- Currency display components
- Price formatting filters/composables
- Form inputs for monetary values
- Validation rules for prices
- Client-side calculations
- Checkout flow currency displays
- Cart total calculations

### 3. THIRD-PARTY INTEGRATIONS

**CRITICAL: Check each integration for:**
- API request/response currency fields
- Hardcoded BGN references in API calls
- Amount formatting requirements (cents vs. stotinki)
- Webhook/callback handlers with monetary data
- Error messages containing currency
- Test/sandbox vs. production currency settings

**Shipping Integrations:**

**Speedy:**
- Cash on delivery (COD) amounts
- Shipping cost calculations
- Insurance value declarations
- COD currency parameter in API requests
- Shipping label generation with prices
- Tracking data with monetary values

**Econt:**
- COD amount fields
- Declared value for shipments
- Shipping price calculations
- API currency parameters
- Payment collection reports
- Return shipping costs

**Payment Gateways:**

**Stripe:**
- Amount formatting (Stripe uses smallest currency unit - cents)
- Currency parameter in payment intents
- Metadata with currency information
- Webhook handling for payments
- Refund processing
- Subscription pricing
- Product prices in Stripe dashboard
- Tax calculations
- Invoice generation

**TBI Bank:**
- Payment request amount fields
- Currency codes in transaction data
- Response parsing for amounts
- Settlement reports
- Installment calculations
- Credit/debit card processing

**Unicredit Bulbank:**
- ePay/Borica gateway integration
- Transaction amount formatting
- Currency field in payment requests
- Payment confirmation responses
- Reconciliation files
- Virtual POS terminal settings

**Plati Posle (Buy Now Pay Later):**
- Order amount submissions
- Installment calculations
- Interest/fee computations
- Payment schedule generation
- Credit limit checks (likely in BGN)
- Contract/agreement generation
- Payment confirmation webhooks

**ERP Integration:**
- Product price sync
- Invoice data exchange
- Order value transmission
- Financial reports export/import
- Inventory valuation
- Cost price updates
- Profit margin calculations
- Currency field mappings

**Other Payment/Financial Services to Check:**
- ePay.bg
- PayPal (if used)
- Bank transfer details in invoices
- Accounting software exports
- POS system integrations

### 4. DOCUMENTS & TEMPLATES
- Invoice templates (PDF, email)
- Quote/proforma documents
- Order confirmations
- Delivery notes with COD amounts
- Financial reports
- Export formats (CSV, Excel, XML)
- Email templates mentioning prices
- Contract templates
- Terms & conditions with pricing
- Return/refund policy documents

### 5. CONFIGURATION & CONSTANTS
- .env currency settings
- Config files (app.php, services.php, payment.php, shipping.php)
- Hardcoded currency symbols or codes (лв, BGN, lev, leva)
- Default currency values
- Locale settings (bg_BG)
- Minimum order amounts
- Free shipping thresholds
- Payment gateway credentials (sandbox vs. prod)

### 6. USER INTERFACE ELEMENTS
- Currency selectors/dropdowns
- Price input fields and labels
- Display of totals, subtotals
- Currency symbols (лв, BGN, etc.)
- Shipping cost displays
- COD fee calculations shown to user
- Help text and tooltips
- Error messages mentioning currency
- Admin panels with price management
- Order management interfaces

### 7. BUSINESS LOGIC CONSIDERATIONS
- Multi-currency support requirements
- Historical data handling (pre/post conversion)
- Rounding rules (EUR uses 2 decimal places, consider psychological pricing)
- Price migration strategy (direct conversion vs. repricing)
- Transition period requirements (dual display Jan-Jun 2026?)
- COD limits and fees in new currency
- Free shipping thresholds adjustment
- Payment installment recalculations
- Minimum order values
- Shipping insurance values
- Tax calculation precision

### 8. LEGAL & COMPLIANCE
- Dual pricing display requirements (if mandated during transition)
- Invoice legal requirements with EUR
- Consumer protection law compliance
- Price conversion transparency
- Terms of service updates
- Privacy policy (if storing financial data)

### 9. AUTOMATED PROCESSES & CRON JOBS
- Scheduled reports with monetary values
- Automatic invoicing
- Payment reminders
- Price updates/sync jobs
- Exchange rate fetchers (if any)
- Financial reconciliation scripts

## Output Format

Provide a structured report with:

### 1. **Critical Changes** (must be done before Jan 1, 2026):
Group by category:
- **Database Changes**
- **Payment Gateway Updates** (per integration)
- **Shipping Integration Updates** (per service)
- **Code Changes** (backend/frontend)
- **Configuration Updates**
- **Document Templates**

For each item:
- File path / Database table
- Line number/function name
- Current implementation
- Required change
- Risk level (High/Medium/Low)
- Dependencies

### 2. **Integration-Specific Checklist**:
For each integration (Speedy, Econt, Stripe, etc.):
- Configuration changes needed
- API documentation to review
- Test environment setup requirements
- Contact person/support to notify
- Certification/approval requirements

### 3. **Testing Checklist**:
- Unit tests to update
- Integration tests to create
- Manual testing scenarios:
    - Full checkout flow (each payment method)
    - COD orders (each courier)
    - Refunds and returns
    - Invoice generation
    - Admin price management
    - Reports and exports
    - Edge cases (rounding, minimum amounts, etc.)

### 4. **Migration Strategy Recommendations**:
- Database migration scripts approach
- Data conversion requirements
- Dual-running period strategy
- Rollback plan
- Deployment sequence
- Communication plan (customers, staff)

### 5. **Risk Assessment**:
- High-risk areas (payment processing, COD)
- Potential breaking changes
- Third-party dependencies to verify with vendors
- Data loss prevention measures
- Transaction safety during migration

### 6. **Timeline Estimate**:
- Development effort per component (hours)
- Integration testing time
- Vendor communication timeline
- UAT period
- Suggested implementation phases
- Buffer for unexpected issues

### 7. **Things That Might Be Missed**:
Scan for less obvious locations:
- JavaScript/Vue global variables
- CSS content with currency symbols
- Validation rules (min/max prices)
- Database seeders/dumps
- Log messages with prices
- Cache keys containing currency
- URL parameters with amounts
- Social media integration (prices in OG tags)
- Analytics tracking (revenue in GTM/GA)
- Customer portal historical orders
- Saved payment methods
- Gift cards/vouchers with BGN values

## Project Context to Provide
[AI AGENT: Request this information if not provided]
- Framework versions (Laravel X.X, Vue X.X, PHP X.X)
- Which integrations from the list are actively used
- Current payment gateway(s)
- Courier services in use
- Any existing multi-currency support
- Database type (MySQL/MariaDB version)
