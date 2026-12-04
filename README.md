# FoodLabelTrack

A daily food log (CS 174, team Salty Water). Add what you ate by barcode or by typing in the Nutrition Facts label, and see your % of the FDA Daily Values for 12 nutrients.

**Live site:** https://robertnicholson.info/cs174/saltywater/frontend/index.html

**Test account:** email `johnsmith@mail.com`, password `123456789`

## Requirements

- PHP 7+ with the `pdo_mysql` and `openssl` extensions (openssl is needed for barcode lookup)
- MySQL 8
- Internet connection (barcode lookup uses the [Open Food Facts API](https://world.openfoodfacts.org))

## Setup (Windows)

In an **Administrator** PowerShell:

```powershell
winget install PHP.PHP.8.3
winget install Oracle.MySQL
```

Close that window and open a new Administrator PowerShell. Turn on the PHP extensions:

```powershell
$dir = Split-Path (Get-Command php).Source
Copy-Item "$dir\php.ini-development" "$dir\php.ini"
(Get-Content "$dir\php.ini") -replace '^;extension_dir = "ext"', 'extension_dir = "ext"' -replace '^;extension=pdo_mysql', 'extension=pdo_mysql' -replace '^;extension=openssl', 'extension=openssl' | Set-Content "$dir\php.ini"
```

Start MySQL and create the database. Run these from the project folder:

```powershell
$mysql = "C:\Program Files\MySQL\MySQL Server 8.4\bin"
& "$mysql\mysqld.exe" --initialize-insecure
& "$mysql\mysqld.exe" --install MySQL84
net start MySQL84
& "$mysql\mysql.exe" -u root -e "CREATE DATABASE foodlabeltrack CHARACTER SET utf8mb4; CREATE USER 'foodlabel'@'127.0.0.1' IDENTIFIED BY 'your-password'; GRANT ALL PRIVILEGES ON foodlabeltrack.* TO 'foodlabel'@'127.0.0.1';"
Get-Content database\schema.sql -Raw | & "$mysql\mysql.exe" -u root foodlabeltrack
```

**Mac** (Homebrew PHP already has both extensions):

```bash
brew install php mysql
brew services start mysql
mysql -u root -e "CREATE DATABASE foodlabeltrack CHARACTER SET utf8mb4; CREATE USER 'foodlabel'@'127.0.0.1' IDENTIFIED BY 'your-password'; GRANT ALL PRIVILEGES ON foodlabeltrack.* TO 'foodlabel'@'127.0.0.1';"
mysql -u root foodlabeltrack < database/schema.sql
```

Create `backend/config.php` (it is in `.gitignore`):

```php
<?php
return [
    "host" => "127.0.0.1",
    "port" => 3306,
    "dbname" => "foodlabeltrack",
    "username" => "foodlabel",
    "password" => "your-password",
];
```

## Run

From the project folder:

```powershell
php -S localhost:8000
```

Open http://localhost:8000. The database starts empty, so **register an account** to log in.

## Pages

| Page | What it does |
|---|---|
| Register / Log in | Create an account and log in |
| Dashboard | Today's foods and % Daily Value; change servings or delete a food |
| Add food | Look up a 12-digit barcode on Open Food Facts and save it |
| Add food manually | Type in a Nutrition Facts label |
| History | Pick a past day and see its foods and % Daily Value |
| Account | Change username, email or password |

Backend endpoints are in `backend/`: `register.php`, `login.php`, `logout.php`, `session.php`, `account.php`, `add_food.php`, `manual.php`, `history.php`.

## Test

1. Register, log in. A wrong password shows an error.
2. Add food → barcode `049000028911`, press **Look Up**. It appears on the dashboard.
3. Barcode `000000000000` → "product not found".
4. **Add Food Manually** → name, serving size, servings, date, some nutrients → **ADD**.
5. On the dashboard, update a food's servings and delete one; the % Daily Value table changes.
6. History → pick a past day. A future date is rejected.
7. Account → change username and password. Then log out.

## Known limitations

- Barcode lookup only accepts 12-digit (UPC) barcodes, typed in by hand.
- Open Food Facts amounts are per 100 g/ml, and its data can be incomplete.
- After adding food, the app shows a plain "Added to your History" page.
- The add-food forms are validated in the browser only and have no CSRF token.

## Outside resources

- [Open Food Facts API](https://openfoodfacts.github.io/openfoodfacts-server/api/) (product data, ODbL license)
- [FDA Daily Values, 21 CFR 101.9](https://www.ecfr.gov/current/title-21/chapter-I/subchapter-B/part-101/subpart-A/section-101.9)
- [PHP manual](https://www.php.net/manual/en/), [MDN Web Docs](https://developer.mozilla.org/)
- No outside libraries or frameworks.
