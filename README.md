# Saint Paul Parish Capstone Project

A church management system built with Laravel 12 and Filament for managing church operations, members, events, and administrative tasks.

## Requirements

Before installing the project, ensure your system meets the following requirements:

- PHP >= 8.2
- Composer
- Node.js >= 18.x and NPM
- SQLite (default) or MySQL/PostgreSQL
- Git

## Installation

Follow these steps to set up the project on your local machine:

### 1. Clone the Repository

```bash
git clone <repository-url>
cd capstone-church
```

### 2. Install PHP Dependencies

```bash
composer install
```

### 3. Install Node Dependencies

```bash
npm install
```

### 4. Environment Configuration

Copy the example environment file and generate an application key:

```bash
cp .env.example .env
php artisan key:generate
```

### 5. Database Setup

The project uses SQLite by default. The database file will be created automatically when you run migrations.

If you prefer MySQL or PostgreSQL, update the `.env` file with your database credentials:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_database_name
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

### 6. Run Migrations and Seeders

```bash
php artisan migrate --seed
```

This will create all necessary database tables and seed initial data.

### 7. Create Storage Link

```bash
php artisan storage:link
```

### 8. Build Frontend Assets

```bash
npm run build
```

For development with hot reload:

```bash
npm run dev
```

## Running the Application

### Option 1: Using Laravel's Built-in Server

```bash
php artisan serve
```

The application will be available at `http://localhost:8000`

### Option 2: Using Composer Dev Script (Recommended for Development)

This runs the server, queue worker, logs, and Vite concurrently:

```bash
composer run dev
```

## Default Login Credentials

After seeding the database, you can log in with:

**Admin Account:**
- URL: `http://localhost:8000/admin`
- Email: Check the `database/seeders` directory for default admin credentials
- Password: Check the seeder files

## Key Features

- **Filament Admin Panel**: Modern admin interface for managing church operations
- **Member Management**: Track church members and their information
- **Event Management**: Organize and manage church events and activities
- **Permission System**: Role-based access control using Spatie Laravel Permission
- **Media Library**: Upload and manage media files
- **PDF Generation**: Generate reports and documents
- **Charts & Analytics**: Visualize data with Apex Charts

## Development

### Code Formatting

This project uses Laravel Pint for code formatting:

```bash
vendor/bin/pint
```

### Running Tests

Run the test suite:

```bash
php artisan test
```

Or using composer:

```bash
composer test
```

### Queue Workers

If your application uses queues, run the queue worker:

```bash
php artisan queue:work
```

## Project Structure

- `app/Filament/` - Filament admin panel resources and pages
- `app/Models/` - Eloquent models
- `database/migrations/` - Database migrations
- `database/seeders/` - Database seeders
- `resources/views/` - Blade templates
- `routes/` - Application routes

## Troubleshooting

### Vite Manifest Error

If you encounter a "Unable to locate file in Vite manifest" error:

```bash
npm run build
```

Or run in development mode:

```bash
npm run dev
```

### Permission Errors

On Unix-based systems, ensure proper permissions:

```bash
chmod -R 775 storage bootstrap/cache
```

### Clear Cache

If you encounter unexpected behavior, clear the application cache:

```bash
php artisan config:clear
php artisan cache:clear
php artisan view:clear
php artisan route:clear
```

## Tech Stack

- **Backend**: Laravel 12
- **Admin Panel**: Filament 4
- **Frontend**: Livewire 3, Alpine.js, Tailwind CSS 4
- **Database**: SQLite (default) / MySQL / PostgreSQL
- **Testing**: PHPUnit

## License

This project is proprietary software developed as a capstone project for Saint Paul Parish.

## Support

For issues or questions, please contact the development team or create an issue in the project repository.
