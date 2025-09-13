# Furniture Express

Furniture Express is a web application that allows users to browse and purchase furniture online.

## Features

-   User authentication and authorization
-   Product catalog with search and filtering
-   Product details page with reviews and ratings
-   Shopping cart and checkout process
-   Order management and tracking
-   Admin panel for managing products and blogs.
-   Responsive design for mobile and tablet devices
-   A blog page that shows various articles.

## Technical Requirements

-   PHP 8.2 or higher
-   Laravel 12.x or higher
-   MySQL 8.x or higher
-   Node.js 16.x or higher
-   npm 7.x or higher
-   Composer 2.x or higher
-   fakerphp/faker ^1.23
-   laravel/pint ^1.24
-   laravel/sanctum ^4.2
-   laravel/tinker ^2.10
-   laravel/ui ^4.6 # VERY IMPORTANT
-   mockery/mockery ^1.6
-   nunomaduro/collision ^8.6
-   pestphp/pest ^4.0
-   pestphp/pest-plugin-laravel ^4.0

## Installation

1. Clone the repository
2. Run `composer install` to install the dependencies
3. Run `npm install` to install the frontend dependencies
4. Run `php artisan key:generate` to generate the application key
5. Run `php artisan migrate` to run the database migrations
6. Run `php artisan db:seed` to seed the database with sample data
7. Run `php artisan storage:link` to create the storage symbolic link
8. Run `npm run dev` to build the frontend assets
9. Run `php artisan serve` to start the development server

## Configuration

The application uses environment variables to configure the database connection, mail server, and other settings. You can set these variables in the `.env` file or in your system's environment variables.

1. Database config
   In .env ensure:

    DB_CONNECTION=mysql
    DB_HOST=127.0.0.1
    DB_PORT=3306
    DB_DATABASE=shop
    DB_USERNAME=root
    DB_PASSWORD=

## Troubleshooting

1. Images Not Loading: Ensure php artisan storage:link was run and images exist in public/storage/images/.
2. Admin Access Denied: Confirm the logged-in user has is_admin = 1 in the users table.
3. Database Errors: Ensure database.sqlite exists and is writable, or switch to MySQL by updating .env and running php artisan migrate.
4. Cart Error ("Error adding to cart"):
   Ensure you’re logged in (cart actions require authentication).
   Check the browser console for JavaScript errors.
   Verify the CSRF token is present in app.blade.php

(<meta name="csrf-token" content="{{ csrf_token() }}">).

Confirm the /cart/add/{product} endpoint returns a JSON response for AJAX requests

## Security

The application uses Laravel's built-in security features, including CSRF protection, password hashing, and secure session management.

## License

The application is licensed under the MIT License. See the `LICENSE` file for more information.

## Contributing

Contributions are welcome! Please fork the repository and submit a pull request with your changes.

## Acknowledgments

The application uses the following open-source libraries:

-   Laravel (https://laravel.com/)
-   Bootstrap (https://getbootstrap.com/)
-   Font Awesome (https://fontawesome.com/)

Contributor emails:

-   Kimura Mutahi - kimuramutahi@protonmail.com
-   Lorna Arwa - lornaarwa@gmail.com
-   Anna Muoki - muokianna10@gmail.com
-   Terry Mwikali
