## Objective

Fix the promo code discount display to show amounts in both EUR and BGN currencies instead of only showing Bulgarian leva.

## Context

After extensive testing of Euro-related changes on the website, it was discovered that promo code discount values are currently displayed only in Bulgarian leva (лв.). The system needs to display discount amounts in both Euro and Bulgarian leva formats to provide proper currency context for users.

## Requirements

- Display promo code discount amounts in dual currency format
- Show EUR amount first, followed by BGN equivalent
- Use the format: € XX.XX / XX.XX лв.
- Ensure proper currency conversion calculations are applied
- Maintain existing promo code functionality
- Apply changes consistently across all areas where promo code discounts are displayed

## Success Criteria

- Promo code discounts display in the specified dual format (€ XX.XX / XX.XX лв.)
- Currency conversion between EUR and BGN is accurate
- All promo code discount displays throughout the site show both currencies
- Existing promo code validation and application logic remains functional
- No visual layout issues are introduced by the currency format change

## Out of Scope

- Changes to promo code creation or management functionality
- Modifications to base currency conversion rates
- Updates to other discount types (non-promo code discounts)
- Mobile-specific formatting adjustments beyond the standard dual currency display
