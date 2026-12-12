# Database design (E-R) — `boyner_outdoor`

Created by `database/boyner.sql` (re-runnable: it drops and recreates the database). Character set `utf8mb4`,
collation `utf8mb4_unicode_ci`, engine InnoDB, so Turkish characters work on Homebrew MySQL and on XAMPP (MariaDB).

The basket is **not** stored in the database. It lives in the PHP session:
`$_SESSION['basket']["<product_id>_<size>"] = ['product_id' => ..., 'size' => ..., 'qty' => ...]`.

## E-R diagram

```mermaid
erDiagram
    BRANDS ||--o{ PRODUCTS : "makes"
    CATEGORIES ||--o{ PRODUCTS : "groups"
    PRODUCTS ||--|{ PRODUCT_IMAGES : "has photos"
    PRODUCTS ||--|{ PRODUCT_SIZES : "has sizes"

    USERS {
        int id PK
        varchar username UK
        varchar password_hash
        varchar full_name
        varchar email
    }
    BRANDS {
        int id PK
        varchar name
    }
    CATEGORIES {
        int id PK
        varchar name
    }
    PRODUCTS {
        int id PK
        int brand_id FK
        int category_id FK
        varchar name
        text description
        decimal price
        decimal old_price "NULL = no discount"
        varchar gender
        varchar color
        varchar badge "NULL = no badge"
        decimal rating
        varchar main_image
    }
    PRODUCT_IMAGES {
        int id PK
        int product_id FK
        varchar image_file
        int sort_order
    }
    PRODUCT_SIZES {
        int id PK
        int product_id FK
        varchar size
        int stock
    }
```

`USERS` has no relation to the other tables: it is only used for login on `index.php`.

## Tables

| Table | Column | Type | Key / rule | Meaning |
| --- | --- | --- | --- | --- |
| users | id | INT AUTO_INCREMENT | PK | User number |
| | username | VARCHAR(50) | UNIQUE, NOT NULL | Login name |
| | password_hash | VARCHAR(255) | NOT NULL | Result of PHP `password_hash` |
| | full_name | VARCHAR(100) | NOT NULL | Shown in the menu after login |
| | email | VARCHAR(100) | NOT NULL | Contact e-mail |
| brands | id | INT AUTO_INCREMENT | PK | Brand number |
| | name | VARCHAR(100) | NOT NULL | e.g. Adidas, Salomon |
| categories | id | INT AUTO_INCREMENT | PK | Category number |
| | name | VARCHAR(100) | NOT NULL | Outdoor Ayakkabı, Outdoor Bot |
| products | id | INT AUTO_INCREMENT | PK | Product number (passed by GET to `shopping.php`) |
| | brand_id | INT | FK → brands.id | Brand of the product |
| | category_id | INT | FK → categories.id | Category of the product |
| | name | VARCHAR(255) | NOT NULL | Product name |
| | description | TEXT | NOT NULL | 2-3 sentence description |
| | price | DECIMAL(10,2) | NOT NULL | Current price (TL) |
| | old_price | DECIMAL(10,2) | NULL allowed | Price before discount; NULL = not discounted |
| | gender | VARCHAR(10) | NOT NULL | Kadın / Erkek |
| | color | VARCHAR(50) | NOT NULL | Colour text |
| | badge | VARCHAR(50) | NULL allowed | e.g. Waterproof; NULL = no badge |
| | rating | DECIMAL(2,1) | NOT NULL, default 0 | 0.0–5.0; 0 = not rated yet |
| | main_image | VARCHAR(100) | NOT NULL | File in `images/products/` shown on the list |
| product_images | id | INT AUTO_INCREMENT | PK | Row number |
| | product_id | INT | FK → products.id (ON DELETE CASCADE) | Owner product |
| | image_file | VARCHAR(100) | NOT NULL | File in `images/products/` |
| | sort_order | INT | NOT NULL | 1, 2, 3 — display order |
| product_sizes | id | INT AUTO_INCREMENT | PK | Row number |
| | product_id | INT | FK → products.id (ON DELETE CASCADE), UNIQUE with size | Owner product |
| | size | VARCHAR(5) | NOT NULL | Shoe size, e.g. 42 |
| | stock | INT | NOT NULL, default 0 | Pieces in stock; 0 = out of stock |

## Relationships

- **brands 1 — N products**: every product has exactly one brand; a brand can have many products.
- **categories 1 — N products**: every product is in exactly one category; a category has many products.
- **products 1 — N product_images**: every product has 3 photos (sort_order 1..3). Photo 1 is also `main_image`.
- **products 1 — N product_sizes**: each product has its sizes (Kadın 36–40, Erkek 40–45). The pair
  (product_id, size) is unique.

## Seed data

| Table | Rows |
| --- | --- |
| users | 2 (see `docs/demo-login.md`) |
| brands | 13 |
| categories | 2 (Outdoor Ayakkabı 21, Outdoor Bot 9) |
| products | 30 |
| product_images | 90 |
| product_sizes | 170 (4 of them with stock 0) |

Category rule used for the seed: a product whose name contains "Bot" is "Outdoor Bot", every other product is
"Outdoor Ayakkabı".
