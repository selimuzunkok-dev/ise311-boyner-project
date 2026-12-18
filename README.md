# ISE311 Term Project - Team 1: Boyner Spor & Outdoor

Term project for ISE311 Internet Programming (Atılım University, Fall 2026). A small shop based on the "Spor & Outdoor" part of boyner.com.tr (Outdoor Ayakkabı), written with PHP, MySQL, HTML, CSS and JavaScript.

> Course project only; not affiliated with Boyner.

## Pages

| File | What it does |
| --- | --- |
| `Config.php` | Starts the session and connects to the database |
| `Index.php` | Welcome page, a copy of boyner.com.tr/spor-outdoor-x-c5; the account icon opens the login window (users come from the database, there is no registration); `Index.php?logout=1` logs out |
| `Header.php`, `Footer.php` | Boyner header, menu and footer, included by every page |
| `Products.php` | 30 products from the database with search, two filters (gender, category) and price sorting |
| `Shopping.php` | One product: 3 photos, price, colour, size, description, "Sepete Ekle" |
| `Summary.php` | The basket: increase, decrease, delete and the total price |

Styles are in `css/style.css`, photos in `images/`, the database in `database/boyner.sql`.

## Setup (XAMPP or WampServer)

1. Copy this folder into `htdocs` (XAMPP) or `www` (WampServer) as `ise311-boyner`.
2. Start Apache and MySQL, open phpMyAdmin, choose Import and select `database/boyner.sql`. It creates the database `boyner_outdoor` with the tables `users` and `products`.
3. If your MySQL `root` user has a password, write it into `$password` in `Config.php`.
4. Open `http://localhost/ise311-boyner/Index.php`.

## Demo logins

| Username | Password |
| --- | --- |
| demo | demo123 |
| ayse | ayse2026 |
