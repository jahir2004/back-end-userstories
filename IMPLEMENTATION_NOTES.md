# BE-Opdracht 02 - Implementation Notes

## Technology Stack
- **Framework**: Laravel (MVC)
- **Database Access**: PDO (Pure PHP Data Objects - No Eloquent ORM)
- **Database**: MySQL
- **Database Optimization**: Stored Procedures for business logic

## User Story 1: Overzicht Leveranciers (Suppliers Overview)

### Scenario 1: Successful supplier overview with product count
- **Route**: `/leverancier/`
- **Controller**: `LeverancierController@index`
- **View**: `leverancier/overzicht.blade.php`
- **Database**: `SP_GetLeveranciersOverzicht()` - Returns all suppliers sorted by product count DESC
- **Features**:
  - Displays all active suppliers
  - Shows product count for each supplier
  - Sorted by product count in descending order
  - Click on 📦 icon to view delivered products

### Scenario 2: Error - Supplier has no delivered products
- **Route**: `/leverancier/{id}/producten`
- **Controller**: `LeverancierController@showProducts`
- **View**: `leverancier/geen-producten.blade.php`
- **Database**: `SP_LeverancierHeeftProducten()` - Checks if supplier has products
- **Features**:
  - Shows error message: "Dit bedrijf heeft tot nu toe geen producten geleverd aan Jamin"
  - Automatic redirect after 3 seconds to supplier overview

## User Story 2: Toevoegen Producten (Add Product Deliveries)

### Scenario 1: Successfully add new product delivery
- **Route**: `/delivery/create/{leverancierId}/{productId}`
- **Controller**: `ProductDeliveryController@create` / `store`
- **View**: `delivery/create.blade.php`
- **Database**: `SP_AddProductDelivery()` - Adds delivery and updates magazine stock
- **Features**:
  - Form fields: Aantal producteenheden, Datum eerstvolgende levering
  - Updates `Magazijn` table with new stock count
  - Updates `ProductPerLeverancier` table with delivery info
  - Redirects back to delivered products view

### Scenario 2: Error - Product is inactive
- **Route**: `/delivery/create/{leverancierId}/{productId}`
- **Controller**: `ProductDeliveryController@store`
- **View**: `delivery/create.blade.php`
- **Database**: `SP_ValidateProductForDelivery()` - Checks if product is active
- **Features**:
  - Validates product IsActief flag before adding delivery
  - Shows error message: "Het product [Naam] van de leverancier [Naam] wordt niet meer geproduceerd"
  - Automatic redirect after 4 seconds to delivered products view

## Database Access Pattern

All models use PDO with prepared statements:
```php
$query = 'CALL SP_ProcedureName(?)';
$stmt = $this->pdo->prepare($query);
$stmt->execute([$parameter]);
return $stmt->fetchAll();
```

## Stored Procedures
All business logic is implemented in stored procedures for:
- Data validation
- Transaction safety
- Performance optimization
- Reusability

## Files Structure
```
database/createscript/
├── jamin_database.sql          # Create tables + data
├── stored_procedures.sql       # All stored procedures
└── SCHEMA_DOCUMENTATION.md     # Schema info

app/Models/
├── Leverancier.php             # PDO-based supplier model
├── Product.php                 # PDO-based product model
└── ProductDelivery.php         # PDO-based delivery model

app/Http/Controllers/
├── LeverancierController.php   # User Story 1 logic
└── ProductDeliveryController.php # User Story 2 logic

resources/views/
├── leverancier/
│   ├── overzicht.blade.php     # Wireframe-01
│   ├── geleverde-producten.blade.php  # Wireframe-02
│   └── geen-producten.blade.php       # Wireframe-03
└── delivery/
    └── create.blade.php        # Wireframe-04
```

## Testing Checklist

- [ ] Database tables created with all system fields
- [ ] Stored procedures working correctly
- [ ] User Story 1, Scenario 1: View all suppliers with product count (sorted DESC)
- [ ] User Story 1, Scenario 1: Click on supplier to see delivered products
- [ ] User Story 1, Scenario 2: Supplier with no products shows error message + auto-redirect
- [ ] User Story 2, Scenario 1: Add delivery successfully updates stock
- [ ] User Story 2, Scenario 2: Inactive product shows error message + auto-redirect
- [ ] Homepage has links to both user stories
- [ ] All routes working correctly
- [ ] Git commits completed (minimum 10)

