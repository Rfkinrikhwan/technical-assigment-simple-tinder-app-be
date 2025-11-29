# Tinder Clone Backend API

A RESTful API backend service built with Laravel for a Tinder-like dating application assignment.

## About This Project

This is a backend API service that provides endpoints for a dating application with swipe functionality. The application allows users to view recommended profiles, like or dislike people, and view their liked profiles.

## Tech Stack

-   **Framework**: Laravel 12.x
-   **PHP**: 8.2+
-   **Database**: SQLite (default) / MySQL / PostgreSQL
-   **API Documentation**: Swagger/OpenAPI (L5-Swagger)
-   **Testing**: Pest PHP
-   **Queue System**: Database-based queue driver

## Prerequisites

Before you begin, ensure you have the following installed:

-   PHP 8.2 or higher
-   Composer
-   Node.js & NPM
-   SQLite extension enabled (or MySQL/PostgreSQL if preferred)

## Installation

### Clone the Repository

```bash
git clone <repository-url>
cd tinder-clone-be
```

### Quick Setup (Automated)

Run the automated setup script:

```bash
composer setup
```

This will:

-   Install PHP dependencies
-   Copy `.env.example` to `.env`
-   Generate application key
-   Run database migrations
-   Install NPM dependencies
-   Build frontend assets

### Manual Setup

If you prefer to set up manually:

1. **Install PHP dependencies**

    ```bash
    composer install
    ```

2. **Copy environment file**

    ```bash
    cp .env.example .env
    ```

3. **Generate application key**

    ```bash
    php artisan key:generate
    ```

4. **Run database migrations**

    ```bash
    php artisan migrate
    ```

5. **Seed the database (optional)**

    ```bash
    php artisan db:seed
    ```

6. **Install NPM dependencies**
    ```bash
    npm install
    ```

## Running the Application

### Development Mode

Start all services concurrently (server, queue, logs, and vite):

```bash
composer dev
```

This will start:

-   Laravel development server (http://localhost:8000)
-   Queue worker
-   Log viewer (Pail)
-   Vite development server

### Individual Services

Alternatively, run services separately:

```bash
# Start the development server
php artisan serve

# Start the queue worker (in another terminal)
php artisan queue:work

# Start the schedule worker (in another terminal)
php artisan schedule:work

```

## API Documentation

Once the application is running, you can access the API documentation at:

```
http://localhost:8000/api/documentation
```

The API documentation is generated using Swagger/OpenAPI specification.

## Running Tests

Execute the test suite:

```bash
composer test
```

Or directly with Pest:

```bash
php artisan test
```

## Database Configuration

By default, the application uses SQLite. To use a different database:

1. Update the `.env` file with your database credentials:

    ```env
    DB_CONNECTION=mysql
    DB_HOST=127.0.0.1
    DB_PORT=3306
    DB_DATABASE=your_database_name
    DB_USERNAME=your_username
    DB_PASSWORD=your_password
    ```

2. Run migrations:
    ```bash
    php artisan migrate
    ```

## Project Structure

```
├── app/
│   ├── Http/Controllers/Api/  # API Controllers
│   ├── Models/                # Eloquent Models
│   ├── Repositories/          # Repository Pattern
│   └── Services/              # Business Logic
├── database/
│   ├── migrations/            # Database Migrations
│   └── seeders/               # Database Seeders
└── routes/
    └── api.php                # API Routes
```

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
