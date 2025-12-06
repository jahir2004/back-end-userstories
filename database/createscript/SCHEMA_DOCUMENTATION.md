-- =====================================================
-- JAMIN DATABASE SCHEMA DOCUMENTATION
-- =====================================================

TABLES:
1. Leverancier - Supplier information
2. Product - Product catalog
3. Allergeen - Allergen information
4. ProductPerAllergeen - Product-Allergeen relationships
5. Magazijn - Warehouse stock information
6. ProductPerLeverancier - Product deliveries from suppliers

RELATIONSHIPS:
- Leverancier (1) -> (M) ProductPerLeverancier
- Product (1) -> (M) ProductPerAllergeen
- Product (1) -> (M) ProductPerLeverancier
- Allergeen (1) -> (M) ProductPerAllergeen
- Product (1) -> (1) Magazijn

SYSTEM FIELDS (added to all tables):
- IsActief (BIT) - Status flag
- Opmerking (VARCHAR(255)) - Comments
- DatumAangemaakt (DATETIME(6)) - Creation timestamp
- DatumGewijzigd (DATETIME(6)) - Last modified timestamp

STORED PROCEDURES:
1. SP_GetLeveranciersOverzicht - Get all suppliers with product count (User Story 1)
2. SP_GetGeleverdeProdukten - Get products delivered by supplier (User Story 1)
3. SP_LeverancierHeeftProducten - Check if supplier has delivered products (User Story 1)
4. SP_AddProductDelivery - Add new product delivery and update stock (User Story 2)
5. SP_GetProductForDelivery - Get product details for delivery form (User Story 2)
6. SP_ValidateProductForDelivery - Validate product before delivery (User Story 2)

USER STORIES IMPLEMENTED:
1. Overzicht leveranciers - Show all suppliers with product count
2. Toevoegen producten - Add new product deliveries
