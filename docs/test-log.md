# Test log

ISE311 Team 1, Boyner Spor & Outdoor clone. Tests run on 11 December 2026.

## 1. Environment

- macOS, PHP 8.6.0 built-in server (`php -S localhost:8311`, `display_errors=1`, `error_reporting=E_ALL`).
- MySQL 26.10 (Homebrew), database `boyner_outdoor` loaded from `database/boyner.sql`.
- Requests with `curl` and a cookie file; clicks and screenshots with headless Google Chrome 158.
- Demo users: see `docs/demo-login.md`.
- The built-in server answers a missing file with `index.php` and status 200, so every test checks the page
  content, not only the status code.

## 2. Requirements

| Requirement | Where in the code | Met |
| --- | --- | --- |
| Only PHP, JavaScript, CSS, HTML; MySQL | All files; `css/style.css` plus one small CSS file per page, one `js/main.js`; no `http`, `@import` or library in the code (the SVG icons only carry the `xmlns` name) | Yes |
| `config.php`: database connection | `config.php` 12-17 (`mysqli_connect`, `die`) | Yes |
| `index.php`: welcome + login with a database user, no registration | `index.php` 9-31 (query and `password_verify`), welcome 49-100, login form 74-97 | Yes |
| `products.php`: 30 products with info and image from the database | `products.php` 44-76, cards from `includes/functions.php` 31-57 | Yes |
| Search | `products.php` 17-19 and 50-53 | Yes |
| Classification and at least 2 filters | gender 22-27, brand 29-33, category 34-38, SQL 55-64 | Yes (3 filters) |
| `shopping.php`: description, price, colour or size | `shopping.php` 140 (price), 159 (colour), 165-178 (sizes), 216 (description) | Yes |
| More images | `shopping.php` 110-115 (3 photos per product), click swaps the photo: `js/main.js` 42-50 | Yes |
| Add to basket | `shopping.php` 19-48 | Yes |
| `summary.php`: basket lines, +, −, delete, total | `summary.php` 12-31 (buttons), 77-139 (lines), 141-165 (totals) | Yes |
| Images on every page | header icons on every page; page photos in all four pages | Yes |
| Parameters with session and login | `$_SESSION['user_id']`, `full_name` (`index.php` 24-25), `basket` (`shopping.php` 39-44), `last_list` (`products.php` 8); GET `id`, `q`, `gender[]`, `brand[]`, `category[]`, `sort` | Yes |
| Menu system | `includes/header.php` 57-92 (menu and hover dropdown), footer page links `includes/footer.php` | Yes |
| Every page links back | breadcrumb + `.back-link`: `index.php` 38-44, `products.php` 81-87, `shopping.php` 82-90, `summary.php` 49-55 | Yes (index has no back link when logged out; the login form is the first page) |

## 3. Tests

| # | Area | What was done | Expected | Result |
| --- | --- | --- | --- | --- |
| 1 | Login | Pressed "Giriş Yap" with both fields empty | Form not sent, both fields red with a message | Pass |
| 2 | Login | Filled only the username and pressed the button | Only the password field red | Pass |
| 3 | Login | Correct username, wrong password | "Kullanıcı adı veya şifre hatalı." | Pass |
| 4 | Login | Correct username and password | Redirect to `products.php`, name in the header | Pass |
| 5 | Login | Looked for a registration link on `index.php` | None | Pass |
| 6 | Access | Opened `products.php`, `shopping.php?id=1`, `summary.php` logged out | 302 to `index.php` for all three | Pass |
| 7 | Access | Clicked "Çıkış Yap", then opened `summary.php` | Back on `index.php`; `summary.php` gives 302 to `index.php` | Pass |
| 8 | Products | Opened the list with no filter | 30 cards, database count 30 | Pass |
| 9 | Search | `q=terrex`, `q=salomon`, `q=zzzz` | 10 / 2 / 0 cards, same as SQL; 0 shows "Seçimlerine uygun sonuç bulamadık." | Pass |
| 10 | Filter | Gender Kadın, then Erkek | 10 and 20 cards, same as SQL | Pass |
| 11 | Filter | Category Outdoor Bot, then Outdoor Ayakkabı | 9 and 21 cards, same as SQL | Pass |
| 12 | Filter | Brands 1 + 10; Kadın + Adidas; Erkek + Bot + brand 12; terrex + Kadın | 14, 3, 2, 3 cards, same as SQL | Pass |
| 13 | Filter | Clicked the Adidas checkbox | Form sent at once, 10 cards, box stays ticked | Pass |
| 14 | Sort | Chose "Fiyat - Yüksekten Düşüğe" in the list | Form sent, first price 9.199 TL (highest Adidas) | Pass |
| 15 | Sort | `sort=price_asc` and `sort=price_desc` on all 30 | First / last price 2.950 TL and 12.499,99 TL, the SQL min and max | Pass |
| 16 | Search | Typed in the search box without pressing the button, then pressed "Filtrele" | No reload while typing; after the button 10 cards | Pass |
| 17 | Menu | Hovered "Spor & Outdoor" | Dropdown opens and stays open while the mouse is on it | Pass |
| 18 | Menu | Opened the addresses of the menu links Kadın and brand 3 | 10 cards and 1 card, same as SQL | Pass |
| 19 | Detail | Clicked a card on the filtered list | `shopping.php?id=22` opens | Pass |
| 20 | Detail | Product 5: price, old price, discount and colour | 5.449 TL, 5.949 TL, 500 TL İndirim, Siyah; same as the database row | Pass |
| 21 | Detail | Clicked the second small photo | Large photo changes to that photo | Pass |
| 22 | Detail | Star rating of products 1, 2, 4, 5 (ratings 5.0, 4.6, 4.0, 0.0) | 5, 5, 4 blue stars; no stars for 0.0 | Pass |
| 23 | Detail | `shopping.php?id=99999` and `?id=abc` | "Ürün bulunamadı." with a back link, no PHP message | Pass |
| 24 | Basket | Pressed "SEPETE EKLE" with no size chosen | Browser stops the form (`required`); a POST without size gives the red message | Pass |
| 25 | Basket | Product 1 size 38 (sold out) | Option shows "38 - Tükendi" and is disabled; a forced POST gives the red message | Pass |
| 26 | Basket | Added product 1 size 36 | Green message "Ürün sepete eklendi (beden: 36)", header count 1 | Pass |
| 27 | Basket | Added the same product and size twice | One line with quantity 2 | Pass |
| 28 | Basket | Pressed + twice, − three times | 1 → 2 → 3 → 2 → 1, stays at 1 | Pass |
| 29 | Basket | Pressed "Sil", answered Cancel, then OK | Cancel keeps the line; OK removes it and shows "Sepetin boş görünüyor" | Pass |
| 30 | Basket | Pressed + on a line that was already deleted (old page) | Nothing changes, no PHP message | Pass |
| 31 | Totals | Basket: 2 × product 5 + 1 × product 1 | Toplam 16.497 TL, Sepet Tutarı 17.997 TL; SQL gives 16497.00 and 17997.00 | Pass |
| 32 | Back links | Opened all four pages | Each has a breadcrumb and a back link | Pass |
| 33 | Back links | Opened `products.php?category[]=2&sort=price_asc`, then a product | Back link is that same filtered list | Pass |
| 34 | Images | Counted `<img>` on index / products / shopping / summary | 21 / 34 / 7 / 4; all 107 image addresses on the site return an image file | Pass |
| 35 | SQL injection | Six usernames such as `' OR '1'='1`, `admin'#`, `\' OR 1=1 -- `, a `UNION SELECT` | All refused with the normal error message | Pass |
| 36 | SQL injection | Search `'`, `' OR 1=1 -- `, `\' OR 1=1 -- `, `x' UNION SELECT * FROM users -- ` | No PHP or SQL error, no user data; `'` finds the one product with an apostrophe | Pass |
| 37 | SQL injection | `gender[]` with quotes; `brand[]=1) OR (1=1`; `category[]=1 OR 1=1`; `brand[]=abc` | Gender: 0 cards; numbers are cut by `(int)`: 10, 21, 0 cards | Pass |
| 38 | SQL injection | `sort=price_asc; DROP TABLE products`; `id=5 OR 1=1`; `id=0 UNION SELECT 1` | Default order; product 5; "Ürün bulunamadı" | Pass |
| 39 | SQL injection | POST `size=40' OR '1'='1` and `size=\' OR 1=1 -- `; POST `key=x' OR '1'='1` | Red size message; basket unchanged | Pass |
| 40 | HTML escaping | `q=<script>alert(1)</script>`, `size=<b>x</b>` in the address | Printed as text (`&lt;script&gt;`) | Pass |
| 41 | Warnings | About 110 requests: every page logged out, logged in with an empty and a full basket, with and without each parameter, after add / + / − / delete | No PHP warning or notice on any page reached through the site | Pass |
| 42 | Layout | 19 page states at 1280 × 800, 1366 × 768 and 1440 × 900 | No sideways scroll (scroll width − window width = 0), 4 cards per row | Pass |
| 43 | JavaScript | Console during the click tests and the 1440 screenshot run | No error | Pass |

## 4. Known limits

- Hand-edited addresses that send a text where an array is expected (or the other way round) print PHP messages,
  for example `products.php?gender=Erkek` (warning) or `products.php?q[]=x` (fatal error). The site's own links and
  forms never send these.
- `%` and `_` in the search box work as SQL wildcards (`q=%` lists all 30 products).
- There is no stock limit on the quantity in the basket.
