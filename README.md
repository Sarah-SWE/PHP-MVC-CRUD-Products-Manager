# PHP MVC CRUD — Products Manager

A simple CRUD web app built with **plain PHP** and a custom **MVC structure** (no framework). You can add, view, edit and delete products stored in a MySQL database.

## Features

- Create, read, update and delete products
- Custom router with clean URLs (`/products/edit/5`)
- MVC separation: models, views, controllers

## Tech Stack

- PHP 7.4+ (`mysqli` / `MysqliDb`)
- MySQL / MariaDB
- Apache with `mod_rewrite` (XAMPP)
- Bootstrap 4

## Getting Started

**1. Clone the project**

```bash
git clone [https://github.com/Sarah-SWE/PHP-MVC-CRUD-Products-Manager.git](https://github.com/Sarah-SWE/PHP-MVC-CRUD-Products-Manager.git)
```

**2. Create the database**

```sql
CREATE DATABASE my_mvcproject CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE my_mvcproject;

CREATE TABLE products (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  name        VARCHAR(255)  NOT NULL,
  price       DECIMAL(10,2) NOT NULL,
  description TEXT          NOT NULL,
  qty         INT           NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

**3. Edit the settings** in `app/config/config.php`

```php
define('URL',    '[http://mymvc.local/](http://mymvc.local/)');  // must end with a slash
define('HOST',   'localhost');
define('USER',   'root');
define('PASS',   '');
define('DBNAME', 'my_mvcproject');
```

**4. Point your web server to the `public/` folder**

Apache virtual host example:

```apache
<VirtualHost *:80>
    ServerName mymvc.local
    DocumentRoot "C:/xampp/htdocs/crud_mvc_php/public"
    <Directory "C:/xampp/htdocs/crud_mvc_php/public">
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

Then add this line to your hosts file and restart Apache:

```
127.0.0.1   mymvc.local
```

Open `http://mymvc.local/` in your browser.

## Project Structure

```
crud_mvc_php/
├── public/          # Web root: index.php, .htaccess, assets
└── app/
    ├── config/      # Settings and helper functions
    ├── core/        # App (router), DB, View
    ├── controllers/ # HomeController, ProductsController
    ├── models/      # Product
    ├── views/       # Pages and shared header/footer
    └── Libs/DB/     # MysqliDb library
```

## Routes

| URL                     | Action                  |
| ----------------------- | ----------------------- |
| `/`                     | Home page               |
| `/products`             | List all products       |
| `/products/add`         | Add product form        |
| `/products/edit/{id}`   | Edit product form       |
| `/products/delete/{id}` | Delete a product        |

Database access uses [PHP-MySQLi-Database-Class](https://github.com/ThingEngineer/PHP-MySQLi-Database-Class), included in `app/Libs/DB/`.
