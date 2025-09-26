Of course. Here is a README file in English that explains how to set up and test the PHP project on a local server, and what its functionalities are.

# PHP Stock Management System

This is a simple PHP project for managing product inventory. It allows users to view a list of products, see their current stock levels, and add or remove stock for each product. The project uses PHP, MySQL, and the Eloquent ORM for database interactions.

## Features

- **Product Listing**: View a list of all products with their description, price, and current stock.
- **Stock Editing**: A dedicated page to edit the stock for each product.
- **Stock Operations**: Add (entry) or remove (exit) stock quantities.
- **Stock Validation**:
  - **Frontend**: Real-time validation using JavaScript to prevent incorrect data submission.
  - **Backend**: Server-side validation to ensure data integrity.
- **Stock History**: All stock movements are recorded in the database.
- **User Feedback**: Success and error messages are displayed to the user.

## Prerequisites

Before you begin, ensure you have the following installed on your local machine:

- A local web server environment (e.g., XAMPP, WAMP, MAMP, or Docker).
- PHP
- MySQL (or MariaDB)
- Composer for dependency management.

## Setup Instructions

Follow these steps to set up the project on your local server:

### 1\. Database Setup

1. Open your MySQL client (like phpMyAdmin, Sequel Pro, or the command line).
2. Create a new database named `desafio`.
3. Import the `dump.sql` file into the `desafio` database. This will create the `produtos` and `estoques` tables and populate them with initial data.

### 2\. Project Files

1. Clone or download this repository to a directory on your local machine.
2. Move the project files to the appropriate directory for your local web server (e.g., `htdocs` in XAMPP).

### 3\. Install Dependencies

1. Open a terminal or command prompt in the root directory of the project.

2. Run the following command to install the required PHP packages using Composer:

   ```bash
   composer install
   ```

### 4\. Configure Database Connection

1. Open the `bootstrap.php` file.

2. Update the database connection details if they are different from the default:

   ```php
   $capsule->addConnection([
     'driver' => 'mysql',
     'host' => 'localhost',
     'database' => 'desafio',
     'username' => 'root',
     'password' => 'muitosegura' // Change this to your MySQL root password
   ]);
   ```

## How to Test the Project

1. Start your local web server.
2. Open your web browser and navigate to the project's URL (e.g., `http://localhost/your-project-folder/`).
3. You should see the main page (`index.php`) which lists the products and their current stock levels.

### Testing Scenarios

- **View Products**: The main page should display a list of products from the database.
- **Navigate to Edit Stock**: Click on any product in the list to go to the "Edit Stock" page.
- **Test Form Validation (Frontend)**:
  - Try to submit the form with empty fields. The "Confirm" button should remain disabled.
  - Select "Saída" (Exit) and enter a quantity greater than the current stock. An error message should appear.
  - Enter a negative number in the quantity field. An error message should appear.
- **Add Stock (Entrada)**:
  1. On the "Edit Stock" page, select "Entrada" (Entry).
  2. Enter a positive number for the quantity.
  3. Click "Confirmar".
  4. You should be redirected to the main page with a success message, and the product's stock should be updated.
- **Remove Stock (Saída)**:
  1. Select a product with a stock greater than zero.
  2. On the "Edit Stock" page, select "Saída" (Exit).
  3. Enter a quantity less than or equal to the current stock.
  4. Click "Confirmar".
  5. You should be redirected to the main page with a success message, and the stock should be updated.
- **Test Backend Validation**: Attempt to bypass the frontend validation (e.g., by disabling JavaScript) and submit invalid data. The backend validation in `cadastrar_estoque.php` should catch the errors and display an error message. For example, try to make a stock exit greater than the available amount.

## Project Structure

- `index.php`: The main page that lists all products and their stock.
- `editar_estoque.php`: The page for adding or removing stock for a specific product.
- `cadastrar_estoque.php`: The server-side script that handles the form submission from `editar_estoque.php`.
- `bootstrap.php`: Initializes the database connection and autoloads dependencies.
- `dump.sql`: The SQL file to set up the database schema and initial data.
- `App/Model/Produto.php`: The Eloquent model for the `produtos` table.
- `App/Model/Estoque.php`: The Eloquent model for the `estoques` table.
- `_header.include.php`: Contains common HTML header elements, including CSS and favicons.
