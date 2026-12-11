# NEWSAPP_codeigniter4 – DailyNews

NEWSAPP_codeigniter4 is a news management web application developed using the CodeIgniter 4 PHP framework and MySQL. The project provides functionality for displaying news articles, browsing categories, searching for articles and managing news content through an administrative section.

## Features

- **Home Page:** Displays news articles.
- **Article Details:** View individual news articles.
- **Category:** Browse news articles by category.
- **Search:** Search for available articles.
- **Login:** User authentication.
- **Signup:** User registration.
- **Admin Dashboard:** Access administrative functionality.
- **Manage Articles:** View and manage existing articles.
- **Add Articles:** Add new news articles.

## Technologies Used

- PHP
- CodeIgniter 4
- MySQL
- HTML
- CSS
- JavaScript
- Composer

## Framework Version

CodeIgniter 4.7.6

## Database

Database name: `dailynews`

The application uses MySQL with the following tables:

- `articles`
- `categories`
- `users`

## Installation and Setup

1. Install XAMPP and Composer.
2. Clone or download this repository.
3. Open the project folder in Terminal.
4. Install the project dependencies:

```bash
composer install
```

5. Create a `.env` file using the provided `env` file:

```bash
cp env .env
```

6. Configure the database connection in `.env` according to your local MySQL setup.
7. Create the `dailynews` database and ensure the required tables are available.
8. Start the CodeIgniter development server:

```bash
php spark serve
```

9. Open the application in your browser:

```text
http://localhost:8080
```

## Purpose

This project was developed to understand the implementation of a PHP web application using the CodeIgniter 4 framework. It demonstrates framework-based application development, database connectivity, routing, controllers, models and views.

## Project Status

Academic project – developed as part of learning PHP and the CodeIgniter 4 framework.
> [!WARNING]
> - The end of life date for PHP 7.4 was November 28, 2022.
> - The end of life date for PHP 8.0 was November 26, 2023.
> - The end of life date for PHP 8.1 was December 31, 2025.
> - If you are still using below PHP 8.2, you should upgrade immediately.
> - The end of life date for PHP 8.2 will be December 31, 2026.

Additionally, make sure that the following extensions are enabled in your PHP:

- json (enabled by default - don't turn it off)
- [mysqlnd](http://php.net/manual/en/mysqlnd.install.php) if you plan to use MySQL
- [libcurl](http://php.net/manual/en/curl.requirements.php) if you plan to use the HTTP\CURLRequest library

  ## Student Details

- Name: Jhansi C Mohitha
- Registration Number: 24UG00355
- University: Chanakya University
