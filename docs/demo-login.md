# Demo logins

There is no registration page. These two users are created by `database/boyner.sql`
(passwords are stored as `password_hash` values, checked with `password_verify`).

| Username | Password | Full name |
| --- | --- | --- |
| demo | demo123 | Demo Kullanıcı |
| ayse | ayse2026 | Ayşe Yılmaz |

## Sold-out sizes (for testing "out of stock")

| product_id | size |
| --- | --- |
| 1 | 38 |
| 2 | 42 |
| 10 | 37 |
| 11 | 45 |

Reload the database at any time: `/opt/homebrew/bin/mysql -u root < database/boyner.sql`
(XAMPP: phpMyAdmin > Import > `database/boyner.sql`).
