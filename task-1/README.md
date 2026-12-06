
# Clearwave - Laravel Web Application

## Project Overview

Clearwave is a responsive web application developed as part of a Field Training assignment.

The project started as an HTML, CSS, and JavaScript website and was converted into a Laravel application.

The website supports both Arabic and English and includes database-driven pricing plans.

## Technologies Used

- Laravel 12
- PHP 8.2+
- HTML5
- CSS3
- JavaScript
- Blade Templates
- SQLite
- Git and GitHub

## Main Features

### 1. Laravel Integration

The original HTML website was converted into a Laravel application using:

- Routes
- Controllers
- Blade Templates
- Laravel Asset Management

The homepage is managed by `HomeController`.

### 2. Multilingual Support

The application supports:

- English (`/en`)
- Arabic (`/ar`)

Localization is handled using:

- mcamara/laravel-localization

Static website translations are stored in:

- `lang/en/site.php`
- `lang/ar/site.php`

The Arabic version includes RTL layout support.

### 3. Database-Driven Pricing

Pricing plans are stored in an SQLite database.

The main database tables are:

- `plans`
- `plan_translations`

The application includes three initial pricing plans:

- Starter
- Professional
- Enterprise

Prices and plan settings are stored in the `plans` table.

Plan names, descriptions, and features are stored in the `plan_translations` table.

### 4. Database Translations

The application uses:

- astrotomic/laravel-translatable

This package allows pricing plans to display translated content according to the selected language.

### 5. Dynamic Pricing

The pricing section supports:

- Monthly billing
- Annual billing
- Dynamic prices loaded from the database
- Arabic and English plan descriptions
- Translated plan features

JavaScript handles the monthly and annual pricing toggle.

### 6. Responsive Design

The website supports desktop, tablet, and mobile layouts.

The application includes:

- Responsive navigation
- Mobile menu
- Language switcher
- Interactive mobile application carousel
- Pricing cards
- Testimonials
- Integrations
- FAQ accordion

## Project Structure

Important files and directories:

- `routes/web.php` - Application routes
- `app/Http/Controllers/HomeController.php` - Homepage controller
- `app/Models/Plan.php` - Pricing plan model
- `app/Models/PlanTranslation.php` - Plan translation model
- `resources/views/pages/home.blade.php` - Homepage view
- `lang/ar/site.php` - Arabic translations
- `lang/en/site.php` - English translations
- `database/migrations/` - Database migrations
- `database/seeders/PlanSeeder.php` - Initial pricing data
- `public/css/` - Stylesheets
- `public/js/` - JavaScript files
- `public/images/` - Website images

## Installation

### Requirements

- PHP 8.2 or later
- Composer
- PHP SQLite extensions enabled

### Step 1: Install Dependencies

Open a terminal inside the `task-1` directory and run:

```bash
composer install
```

### Step 2: Environment Configuration

Create an `.env` file from `.env.example`.

On Windows PowerShell:

```powershell
Copy-Item .env.example .env
```

Generate the application key:

```bash
php artisan key:generate
```

### Step 3: Configure SQLite

Create a file named `database.sqlite` inside the `database` directory if it does not already exist.

Configure the following values in `.env`:

```env
DB_CONNECTION=sqlite
DB_DATABASE=database/database.sqlite
```

Clear the configuration cache:

```bash
php artisan config:clear
```

### Step 4: Run Migrations

```bash
php artisan migrate
```

### Step 5: Insert Pricing Plans

```bash
php artisan db:seed --class=PlanSeeder
```

This command inserts the initial pricing plans and their Arabic and English translations.

### Step 6: Run the Application

```bash
php artisan serve
```

Open the application in your browser:

English:
http://127.0.0.1:8000/en

Arabic:
http://127.0.0.1:8000/ar

Note: If PHP is not available in the system PATH on Windows, use the full path to the PHP executable.

## Database Design

### plans

Stores the main plan information:

- id
- slug
- monthly_price
- annual_monthly_price
- is_popular
- is_active
- sort_order
- timestamps

### plan_translations

Stores translated plan information:

- id
- plan_id
- locale
- name
- description
- features

The `locale` field supports `ar` and `en`.

## Testing

The project was tested for:

- Arabic and English localization
- RTL layout
- Responsive mobile design
- Monthly and annual pricing
- Dynamic database pricing
- FAQ interactions
- Navigation functionality

The database connection was verified by changing a plan price in SQLite and confirming that the updated value appeared on the website.

## Notes

- The project does not include user authentication.
- Pricing plans are managed through Laravel models, migrations, and seeders.
- Local `.env` files and SQLite database files are not included in the repository.
- Database tables and initial plan data can be recreated using migrations and the PlanSeeder.
- The original frontend design was adapted for Laravel while retaining its core styling and interactive features.

## Credits

Original frontend template: TemplateMo 622 Clearwave

https://templatemo.com/tm-622-clearwave

Laravel implementation, database integration, and multilingual support were completed as part of the Field Training project.
