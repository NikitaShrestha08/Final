# Brew & Bean - Coffee Shop eCommerce System

Welcome to the **Brew & Bean** eCommerce system, a premium coffee shop application built with PHP and MySQL. This project provides a complete solution for managing orders, products, and customer interactions with a modern, responsive user interface.

## Live Demo
Check out the live version of the application here:
[**Brew & Bean Live Site**](https://student.heraldcollege.edu.np/~NP03CS4A240055/coffee/public/index.php)

## GitHub Repository
Explore the source code and contribute:
[**GitHub Repository**](https://github.com/NikitaShrestha08/Final)

---

## Features

### For Customers
- **Browse Menu**: View a variety of coffee drinks, beans, and pastries with detailed descriptions and prices.
- **Cart System**: Add items to your cart, adjust quantities, and manage your selections.
- **Secure Checkout**: Place orders securely (simulated for this project).
- **User Accounts**: Register and log in to track your order history.
- **Responsive Design**: Optimized for both desktop and mobile devices.

### For Administrators
- **Dashboard**: View real-time statistics on sales, orders, and customer activity.
- **Order Management**: Track and update order statuses (Pending, Preparing, Ready, Completed).
- **Product Management**: Add, edit, and delete products and categories.
- **Image Upload**: Upload product images directly from the admin panel.

## Technology Stack

- **Backend**: PHP 8.x (Native, no framework), PDO for database interactions.
- **Frontend**: HTML5, CSS3 (Custom styling), JavaScript (ES6+).
- **Database**: MySQL.
- **Security**:
    - **XSS Prevention**: Output escaping using helper functions.
    - **SQL Injection Prevention**: Full use of PDO Prepared Statements.
    - **Password Hashing**: Bcrypt for secure password storage.

## Installation for Local Development

1.  **Clone the Repository**:
    ```bash
    git clone https://github.com/NikitaShrestha08/Final.git
    ```
2.  **Database Setup**:
    - Import the `database.sql` file into your MySQL database (e.g., via phpMyAdmin).
    - Update the database credentials in `config/db.php`.
3.  **Configure Paths**:
    - Adjust the `WEB_ROOT` constant in `config/db.php` if you are not running it from the root of your web server or a `/coffee` subdirectory.
4.  **Run**:
    - Serve the application using XAMPP, Apache, or the PHP built-in server.
    - Access `public/index.php` in your browser.

## License
This project is for educational purposes.

## Login Credentials

### Admin Login
- **Email**: `admin@coffeeshop.com`
- **Password**: `password`

### Customer Login
- **Registration**: Please register a new account on the login page to access customer features.
- **Note**: You can access the login page via the "Sign In" button in the header.

## Known Issues
- **Payment Processing**: The checkout process is simulated. No actual payment gateway is integrated.
- **Email Sending**: Contact form submissions are saved to the database but do not trigger real email delivery in this environment.


