# FoodLabelTrack

## What you need

- PHP 7 or newer (8 recommended), with PDO MySQL
- MySQL, running on this computer

`backend/config.php` holds the database password. It is listed in `.gitignore`. Do not commit it.

The steps below are for Windows. You do them once. After that, see [Run it](#run-it).

## 1. Install PHP and MySQL

In PowerShell (approve any admin prompts):

```powershell
winget install PHP.PHP.8.3
```

```powershell
winget install Oracle.MySQL
```

If a **MySQL Configurator** window opens, close it. Step 4 does that setup instead.

## 2. Open PowerShell as Administrator

Close PowerShell and open a new one with right-click → **Run as administrator**. It has to be a new window so it can find `php`.

## 3. Turn on PDO MySQL

The Windows PHP download comes with its MySQL driver switched off. These commands make a `php.ini` from PHP's template and switch the driver on:

```powershell
$dir = Split-Path (Get-Command php).Source
Copy-Item "$dir\php.ini-development" "$dir\php.ini"
(Get-Content "$dir\php.ini") -replace '^;extension_dir = "ext"', 'extension_dir = "ext"' -replace '^;extension=pdo_mysql', 'extension=pdo_mysql' | Set-Content "$dir\php.ini"
```

Check that it worked. This should print `pdo_mysql`:

```powershell
php -m | findstr pdo_mysql
```

## 4. Set up MySQL

In the same Administrator window:

```powershell
& "C:\Program Files\MySQL\MySQL Server 8.4\bin\mysqld.exe" --initialize-insecure
```

```powershell
& "C:\Program Files\MySQL\MySQL Server 8.4\bin\mysqld.exe" --install MySQL84
```

```powershell
net start MySQL84
```

The last command should print *"The MySQL84 service was started successfully."* MySQL now runs as a Windows service and starts with Windows. Its `root` user has no password, which is fine for a database on your own computer.

## 5. Create the database, tables and app user

Go to the project folder, the one that has `index.html`, `frontend`, `backend` and `database` in it. Use your own path:

```powershell
cd "C:\path\to\FoodLabelTrack"
```

Tip: type `cd ` and drag the folder from File Explorer into the PowerShell window to paste its path.

```powershell
& "C:\Program Files\MySQL\MySQL Server 8.4\bin\mysql.exe" -u root -e "CREATE DATABASE IF NOT EXISTS foodlabeltrack CHARACTER SET utf8mb4"
```

```powershell
Get-Content database\schema.sql -Raw | & "C:\Program Files\MySQL\MySQL Server 8.4\bin\mysql.exe" -u root foodlabeltrack
```

```powershell
& "C:\Program Files\MySQL\MySQL Server 8.4\bin\mysql.exe" -u root -e "CREATE USER IF NOT EXISTS 'foodlabel'@'localhost' IDENTIFIED BY 'your-password'; CREATE USER IF NOT EXISTS 'foodlabel'@'127.0.0.1' IDENTIFIED BY 'your-password'; GRANT ALL PRIVILEGES ON foodlabeltrack.* TO 'foodlabel'@'localhost'; GRANT ALL PRIVILEGES ON foodlabeltrack.* TO 'foodlabel'@'127.0.0.1'; FLUSH PRIVILEGES;"
```

The app signs in to MySQL as `foodlabel`, not `root`. If you pick a password other than `your-password`, use the same one in `backend/config.php`.

`database/schema.sql` creates four tables and fills one of them:

- `users`: username, email, and password hash. Usernames and emails are not stored twice.
- `nutrients`: the 12 FDA nutrients with their unit, Daily Value, and whether they are a limit or a goal. Filled in by the schema.
- `entries`: one food a user ate, with the date, servings, name, brand, and serving size.
- `entry_nutrients`: that food's label, the amount of each nutrient in one serving.

Deleting a user removes that user's entries. **Running `schema.sql` again deletes all data**, because it drops the tables first.

## 6. Connect the app

If `backend/config.php` doesn't exist yet, create it:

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

## Run it

Every time, in any PowerShell (it doesn't need to be Administrator), go to the project folder:

```powershell
cd "C:\path\to\FoodLabelTrack"
```

```powershell
php -S localhost:8000
```

Keep that window open. Open http://localhost:8000 and register. Do not open the `.html` files directly, because PHP can't run that way.

## If something goes wrong

| Problem | Fix |
|---|---|
| `php` is not recognized | Open a new PowerShell window after installing PHP. |
| `php -m` doesn't show `pdo_mysql` | Run step 3 again. `php --ini` shows which `php.ini` PHP loads. |
| `Can't connect to MySQL server on 'localhost:3306'` | MySQL isn't running. In an Administrator PowerShell run `net start MySQL84`. |
| The app says "The database is not available." | MySQL isn't running, or the password in `backend/config.php` doesn't match the `foodlabel` user. |
| `Address already in use` | Something else uses port 8000. Run `php -S localhost:8001` and open http://localhost:8001. |
