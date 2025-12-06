# JAMIN - User Stories 1 & 2 Implementation

## Setup Instructions

### 1. Database Setup
Execute the SQL scripts in the following order in your MySQL client (PhpMyAdmin):

```sql
-- First, create the database and tables
source database/createscript/jamin_database.sql;

-- Then, create the stored procedures
source database/createscript/stored_procedures.sql;
```

Or copy-paste the contents of each file into your MySQL client.

### 2. Environment Configuration
Update your `.env` file with your database credentials:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=jamin
DB_USERNAME=root
DB_PASSWORD=
```

### 3. Install Dependencies
```bash
composer install
npm install
npm run build
```

### 4. Start the Application
```bash
php artisan serve
```

The application will be available at `http://localhost:8000`

## Features Implemented

### User Story 1: Overzicht Leveranciers
- View all suppliers with product count
- Suppliers sorted by product count (descending)
- Click to view products delivered by each supplier
- Handle case where supplier has no products

### User Story 2: Toevoegen Producten
- Add new product delivery from supplier
- Automatically updates magazine stock
- Validate product is still active
- Show error for inactive products

## Navigation
- **Homepage**: `http://localhost:8000/`
- **Suppliers Overview**: `http://localhost:8000/leverancier/`
- **Add Delivery**: Click on supplier → Click on product → Add delivery

## Database Tables (6 total)
1. `Leverancier` - Suppliers
2. `Product` - Products
3. `Allergeen` - Allergens
4. `ProductPerAllergeen` - Product-Allergen relationships
5. `Magazijn` - Warehouse stock
6. `ProductPerLeverancier` - Delivery records

## All Tables Include System Fields
- `IsActief` (BIT) - Status flag
- `Opmerking` (VARCHAR(255)) - Comments
- `DatumAangemaakt` (DATETIME(6)) - Created timestamp
- `DatumGewijzigd` (DATETIME(6)) - Modified timestamp

## Git Commits (10+)
1. Database create script with tables and stored procedures
2. PDO-based models for Leverancier, Product, and ProductDelivery
3. Controllers for User Stories 1 and 2
4. Views for User Story 1 - Leveranciers overview
5. Views for User Story 2 - Product delivery form
6. Routes for User Stories 1 and 2
7. Links to User Stories on homepage
8. Database schema documentation
9. Implementation notes and testing checklist
10. Setup README

## Technology Stack
- **Framework**: Laravel 11
- **PHP Database Access**: PDO (No Eloquent ORM)
- **Database**: MySQL with Stored Procedures
- **Frontend**: Blade templates with Tailwind CSS

## Important Notes
- All business logic is implemented using Stored Procedures (not Eloquent)
- PDO is used for all database interactions
- Follow MVC architectural pattern
- All required system fields are present in database tables
- Automatic redirects implemented for error scenarios

