# FoodLabelTrack

Web app that turns food labels into useful information. A signed-in user can register, look up a barcode, save that product, and open it again from History.

## What you need

- PHP 8, with PDO MySQL
- MySQL, running on this computer
- A network connection for barcode lookup (Open Food Facts)

`backend/config.php` holds the database password. It is listed in `.gitignore`. Do not commit it.

## Start MySQL

Official MySQL install on this Mac:

```bash
sudo /usr/local/mysql/support-files/mysql.server start
```

That prompt is your Mac login password. Typed characters do not show.

Homebrew MySQL:

```bash
brew services start mysql
```

## Create the local database

From the project folder, sign in to MySQL as an account that can create databases (often `root`):

```bash
mysql -u root -p
```

If `mysql` is not on your PATH and MySQL is installed under `/usr/local/mysql`:

```bash
/usr/local/mysql/bin/mysql -u root -p
```

In the MySQL prompt, create the database, the app user, and the tables. Pick your own password and use that same password in `config.php`.

```sql
SOURCE backend/schema.sql;

CREATE USER IF NOT EXISTS 'foodlabel'@'localhost' IDENTIFIED BY 'your-password';
GRANT ALL PRIVILEGES ON foodlabeltrack.* TO 'foodlabel'@'localhost';
FLUSH PRIVILEGES;
```

`backend/schema.sql` creates the `foodlabeltrack` database and two tables:

- `users` — name, email, and password hash
- `products` — one user's saved barcode, name, brand, ingredients, and nutrients. The same user and barcode are not stored twice. Deleting a user removes that user's products.

## Connect the app

```bash
cp backend/config.example.php backend/config.php
```

Edit `backend/config.php`:

```php
return [
    "host" => "localhost",
    "dbname" => "foodlabeltrack",
    "username" => "foodlabel",
    "password" => "your-password",
];
```

## Start the site

From the project folder (the folder that contains `index.php`):

```bash
php -S 127.0.0.1:8080
```

Open http://127.0.0.1:8080

Leave that command running while you test. Stop it with Ctrl+C.

## Test

1. Open the site and choose **Register**. Create an account. Registration returns you to the login page.
2. Log in. The dashboard should greet you by name.
3. Open **Account**, change the name, and save. Log in again with the new name if you also changed the email.
4. Open **Input** and look up barcode `3017620422003`. The page should show Nutella, the brand, ingredients, and nutrients per 100 g.
5. Click **Save**. The message is "Saved to history." The page does not reload. Save the same product again. The message is "This product is already in your history."
6. Open **History**. Click the Nutella row. You should see the saved name, brand, ingredients, nutrients, barcode, and date.
7. Click **Delete**. History should say "No saved products yet."
8. Register a second account and open **History**. It should not list the first account's products.
9. Log out. Input and History should send you to the login page.

A barcode with no Open Food Facts record, such as `0000000000000`, should say that no product was found. An empty barcode should ask you to fill in the required field.
