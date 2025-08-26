# Furniture Express

Furniture Express is a web application that allows users to browse and purchase furniture online.

## Features

-   User authentication and authorization
-   Product catalog with search and filtering
-   Product details page with reviews and ratings
-   Shopping cart and checkout process
-   Order management and tracking
-   Admin panel for managing products, orders, and users
-   Responsive design for mobile and tablet devices

## Technical Requirements

-   PHP 8.2 or higher
-   Laravel 12.x or higher
-   MySQL 8.x or higher
-   Node.js 16.x or higher
-   npm 7.x or higher
-   Composer 2.x or higher

## Installation

1. Clone the repository
2. Run `composer install` to install the dependencies
3. Run `npm install` to install the frontend dependencies
4. Run `php artisan key:generate` to generate the application key
5. Run `php artisan migrate` to run the database migrations
6. Run `php artisan db:seed` to seed the database with sample data
7. Run `npm run dev` to build the frontend assets
8. Run `php artisan serve` to start the development server

## Configuration

The application uses environment variables to configure the database connection, mail server, and other settings. You can set these variables in the `.env` file or in your system's environment variables.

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
-   jQuery (https://jquery.com/)
