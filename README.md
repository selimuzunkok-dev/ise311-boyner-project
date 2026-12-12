# ISE311 Term Project - Team 1: Boyner Spor & Outdoor

A small copy of the "Spor & Outdoor" part of boyner.com.tr, written with PHP, MySQL, HTML, CSS and JavaScript only.

## Pages

| File | What it does |
| --- | --- |
| `config.php` | Starts the session and connects to the database |
| `index.php` | Welcome page and login (users come from the database, there is no registration) |
| `products.php` | 30 products from the database, with search, three filters (gender, brand, category) and sorting |
| `shopping.php` | One product: photos, description, price, colour, size, "add to basket" |
| `summary.php` | The basket: increase, decrease, delete, total price |
| `logout.php` | Ends the session |

Shared parts are in `includes/` (header, footer, helper functions). Styles are in `css/`: `style.css` is shared,
and each page has its own small file. The JavaScript is in `js/main.js`.

## How to run it (XAMPP)

1. Copy this folder into `C:\xampp\htdocs\` (so it becomes `htdocs\ise311-boyner`).
2. Start Apache and MySQL in the XAMPP control panel.
3. Open phpMyAdmin, choose Import and select `database/boyner.sql`. It creates the database `boyner_outdoor`.
4. If your MySQL `root` user has a password, write it into `$db_pass` in `config.php`.
5. Open `http://localhost/ise311-boyner/` and log in with a demo user from `docs/demo-login.md`.

So far it was only run on macOS with the PHP built-in server and MySQL. It has not been tried on XAMPP / Windows yet:
if something does not work there, please write it in the group.

## Other files

- `database/boyner.sql`: tables and sample data. `docs/database.md`: the tables and the E-R diagram.
- `docs/test-log.md`: the tests we ran. `docs/screens/`: screenshots of every page.
- `fonts/Jost.ttf`: the font of the site (free, SIL Open Font License, see `fonts/OFL.txt`).
- `images/products/`: product photos. `images/site/`: icons and banners.
