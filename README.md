# DentalStock AI - Inventory Forecasting System

An AI-powered inventory forecasting system for dental supplies that predicts stock-out dates, recommends reorder quantities, calculates potential cost savings, and detects usage anomalies.

## Features

- **CSV Data Import**: Upload product usage data in CSV format
- **AI Forecasting**: Predicts stock-out dates based on historical usage patterns
- **Reorder Recommendations**: Calculates optimal reorder quantities considering lead times
- **Cost Savings Analysis**: Identifies overstocking opportunities to reduce capital tied up in inventory
- **Anomaly Detection**: Flags unusual usage patterns (spikes and drops) using statistical analysis
- **Clean Dashboard**: Real-time overview of inventory health and critical items

## Tech Stack

- **Framework**: Laravel 12
- **Frontend**: Blade components with Tailwind CSS 4
- **Testing**: Pest PHP
- **Database**: SQLite (development) / MySQL (production)

## Architecture

### Services
- `ForecastingService`: Generates stock predictions and calculates metrics
- `AnomalyDetectionService`: Detects unusual usage patterns using Z-score analysis
- `CsvImportService`: Handles CSV parsing and data import

### Traits
- `HasForecasting`: Model-level forecasting calculations
- `ParsesCsv`: Reusable CSV parsing functionality
- `CalculatesStatistics`: Statistical calculations (mean, median, std dev, etc.)

### Reusable Components
- `<x-button>`: Configurable button with variants and sizes
- `<x-card>`: Content card with header/footer slots
- `<x-badge>`: Status badges with color variants
- `<x-stats-card>`: Dashboard statistics display
- `<x-alert>`: Dismissible alerts
- `<x-table>`: Data tables
- `<x-input>`: Form inputs with validation

## Installation

```bash
# Clone the repository
git clone <repository-url>
cd zenone

# Install dependencies
composer install
npm install

# Setup environment
cp .env.example .env
php artisan key:generate

# Run migrations
php artisan migrate

# Seed demo data (optional)
php artisan db:seed

# Build assets
npm run build

# Start the server
php artisan serve
```

## Running Tests

```bash
# Run all tests
./vendor/bin/pest

# Run with coverage
./vendor/bin/pest --coverage

# Run specific test file
./vendor/bin/pest tests/Unit/Services/ForecastingServiceTest.php
```

## CSV Format

The import accepts CSV files with the following columns:

### Required
- `sku`: Product SKU (unique identifier)
- `date`: Usage date (YYYY-MM-DD)
- `quantity`: Units used

### Optional
- `name`: Product name
- `category`: Product category
- `unit_cost`: Cost per unit
- `current_stock`: Current inventory level
- `minimum_stock`: Minimum stock threshold
- `lead_time_days`: Supplier lead time

## API Endpoints

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/` | Dashboard |
| GET | `/products` | List products |
| GET | `/products/{id}` | Product details |
| POST | `/products/{id}/forecast` | Generate forecast |
| GET | `/import` | Import page |
| POST | `/import` | Process CSV import |
| GET | `/forecasts` | List forecasts |
| POST | `/forecasts/regenerate` | Regenerate all |
| GET | `/anomalies` | List anomalies |
| POST | `/anomalies/{id}/acknowledge` | Acknowledge |
| POST | `/anomalies/detect` | Run detection |

## Forecasting Algorithm

The forecasting system uses:

1. **Daily Average Calculation**: Rolling average of usage over configurable lookback period
2. **Stock-Out Prediction**: `current_stock / daily_average_usage`
3. **Reorder Quantity**: `(daily_average × coverage_days) + safety_stock + (daily_average × lead_time)`
4. **Urgency Classification**: Based on days until stockout relative to lead time

## Anomaly Detection

Uses statistical analysis to identify unusual patterns:

1. Calculate mean and standard deviation of recent usage
2. Apply Z-score to each data point
3. Flag values exceeding threshold (default: 2 standard deviations)
4. Classify as "spike" (above mean) or "drop" (below mean)

## License

MIT License
