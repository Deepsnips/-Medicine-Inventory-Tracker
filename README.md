# Medicine Inventory & Expiry Tracker

A comprehensive Symfony-based application for managing medicine inventory, tracking expiry dates, monitoring stock levels, and managing suppliers.

## Features

### ✅ Stock Management
- **Stock In**: Record incoming stock with batch numbers
- **Stock Out**: Track outgoing stock from batches
- **Real-time Inventory**: Automatic stock calculation based on batches

### ✅ Expiry Alerts
- **Expired Batches**: View all expired batches with days expired
- **Expiring Soon**: Alerts for batches expiring within 30 days
- **Dashboard Warnings**: Visual alerts on the main dashboard

### ✅ Low Stock Warnings
- **Configurable Thresholds**: Set low stock threshold per medicine
- **Automatic Detection**: System automatically identifies low stock items
- **Dashboard Alerts**: Low stock medicines displayed prominently

### ✅ Supplier Management
- **CRUD Operations**: Create, read, update, and delete suppliers
- **Contact Information**: Store supplier contact details
- **Movement History**: Track all stock movements per supplier

### ✅ Batch Number Tracking
- **Unique Batch Numbers**: Track each batch individually
- **Expiry Date Tracking**: Monitor expiry dates per batch
- **Quantity Management**: Track quantities per batch
- **Manufacture Date**: Optional manufacture date tracking

## Installation

1. **Clone or navigate to the project directory:**
   ```bash
   cd medicine-inventory-tracker
   ```

2. **Install dependencies:**
   ```bash
   composer install
   ```

3. **Configure database:**
   The project uses SQLite by default. The database file will be created at `var/data.db` automatically.

   To use a different database, update `.env.local`:
   ```env
   DATABASE_URL="mysql://user:password@127.0.0.1:3306/medicine_inventory?serverVersion=8.0"
   ```

4. **Run migrations:**
   ```bash
   php bin/console doctrine:migrations:migrate
   ```

5. **Start the development server:**
   ```bash
   php -S localhost:8000 -t public
   ```

   Or use Symfony CLI:
   ```bash
   symfony server:start
   ```

6. **Access the application:**
   Open your browser and navigate to `http://localhost:8000`

## Project Structure

```
medicine-inventory-tracker/
├── src/
│   ├── Controller/          # Application controllers
│   │   ├── DashboardController.php
│   │   ├── MedicineController.php
│   │   ├── SupplierController.php
│   │   ├── BatchController.php
│   │   └── StockMovementController.php
│   ├── Entity/               # Database entities
│   │   ├── Medicine.php
│   │   ├── Supplier.php
│   │   ├── Batch.php
│   │   └── StockMovement.php
│   ├── Form/                 # Form types
│   │   ├── MedicineType.php
│   │   ├── SupplierType.php
│   │   ├── BatchType.php
│   │   └── StockMovementType.php
│   └── Repository/            # Data repositories
│       ├── MedicineRepository.php
│       ├── SupplierRepository.php
│       ├── BatchRepository.php
│       └── StockMovementRepository.php
├── templates/                # Twig templates
│   ├── base.html.twig
│   ├── dashboard/
│   ├── medicine/
│   ├── supplier/
│   ├── batch/
│   └── stock_movement/
└── migrations/               # Database migrations
```

## Usage Guide

### Adding a Medicine
1. Navigate to **Medicines** → **Add New Medicine**
2. Fill in the medicine details (name, manufacturer, unit price, etc.)
3. Set the low stock threshold
4. Click **Create Medicine**

### Recording Stock In
1. Navigate to **Stock Movements** → **Record New Movement**
2. Select **Stock In** as the movement type
3. Select the medicine
4. Enter a batch number (or create a new one)
5. Enter the quantity
6. Optionally select a supplier
7. Click **Record Movement**

### Recording Stock Out
1. Navigate to **Stock Movements** → **Record New Movement**
2. Select **Stock Out** as the movement type
3. Select the medicine
4. Select the batch to deduct from
5. Enter the quantity
6. Click **Record Movement**

### Managing Suppliers
1. Navigate to **Suppliers** → **Add New Supplier**
2. Fill in supplier details
3. Suppliers can be linked to stock movements

### Viewing Alerts
- **Dashboard**: View all alerts including low stock and expiry warnings
- **Expired Batches**: Navigate to **Batches** → **Expired Batches**
- **Expiring Soon**: Navigate to **Batches** → **Expiring Soon**

## Database Schema

### Medicine
- ID, Name, Description, Manufacturer
- Unit Price, Low Stock Threshold
- Created At

### Supplier
- ID, Name, Contact Person
- Email, Phone, Address
- Created At

### Batch
- ID, Batch Number
- Medicine (Foreign Key)
- Quantity, Expiry Date, Manufacture Date
- Created At

### StockMovement
- ID, Type (in/out)
- Medicine, Supplier, Batch (Foreign Keys)
- Quantity, Batch Number, Notes
- Created At

## Technologies Used

- **Symfony 6.4**: PHP framework
- **Doctrine ORM**: Database abstraction layer
- **Twig**: Template engine
- **SQLite**: Default database (can be changed to MySQL/PostgreSQL)

## Development

### Running Tests
```bash
php bin/phpunit
```

### Clearing Cache
```bash
php bin/console cache:clear
```

### Creating New Migrations
```bash
php bin/console doctrine:migrations:diff
php bin/console doctrine:migrations:migrate
```

## License

This project is open-source and available for educational and commercial use.

## Support

For issues or questions, please create an issue in the project repository.
