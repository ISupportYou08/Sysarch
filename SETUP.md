# SysArch — Complete Setup & Transfer Guide

## Table of Contents

1. [About This Project](#1-about-this-project)
2. [What You Need (Prerequisites)](#2-what-you-need-prerequisites)
3. [How to Check If You Have PHP and MySQL](#3-how-to-check-if-you-have-php-and-mysql)
4. [How to Install PHP and MySQL (If Missing)](#4-how-to-install-php-and-mysql-if-missing)
5. [Step 1 — Transfer Files to the New Device](#5-step-1--transfer-files-to-the-new-device)
6. [Step 2 — Set Up the Database](#6-step-2--set-up-the-database)
7. [Step 3 — Run the Application](#7-step-3--run-the-application)
8. [Step 4 — Log In](#8-step-4--log-in)
9. [Troubleshooting](#9-troubleshooting)
10. [Project File Reference](#10-project-file-reference)

---

## 1. About This Project

SysArch is a **web-based system access portal** built with PHP and MySQL. It includes:

- User registration and login with password strength validation
- Password reset (expiry and forgot-password flow)
- Account lockout after failed login attempts
- A dashboard with sidebar navigation
- Service request management
- Live tracking for service requests
- Messaging / notifications inbox
- Help desk and dispute tickets
- User account settings
- Activity logging (audit trail)

---

## 2. What You Need (Prerequisites)

| Requirement       | Version      | Why                                      |
|-------------------|-------------|------------------------------------------|
| **PHP**           | 8.0 or newer | Runs the application code               |
| **MySQL**         | 8.0 or newer | Stores user accounts, logs, and data     |
| **Web browser**   | Any modern   | To open and use the web interface        |

PHP must have these extensions **enabled**:
- `pdo_mysql` — to connect to MySQL from PHP
- `mysqli` — (optional, used by some tools)
- `mbstring` — for string handling

---

## 3. How to Check If You Have PHP and MySQL

### Check PHP

Open **Command Prompt** (cmd.exe) and type:

```
php -v
```

- If you see `PHP 8.x.x`, PHP is installed.
- If you see `'php' is not recognized`, PHP is NOT installed.

### Check MySQL

```
mysql --version
```

- If you see `mysql Ver 8.x`, MySQL is installed.
- If you see `'mysql' is not recognized`, MySQL is NOT installed.

### Check if MySQL is running

```
sc query MySQL80
```

- Look for `STATE : 4 RUNNING` in the output.
- If it says `STOPPED`, start it with: `net start MySQL80`

### Check PHP MySQL extension

```
php -m | findstr pdo
```

- You should see `pdo` and `pdo_mysql` in the output.

---

## 4. How to Install PHP and MySQL (If Missing)

### Option A — Install XAMPP (easiest, includes both)

XAMPP is a single package that includes PHP, MySQL, and Apache.

1. Go to [https://www.apachefriends.org](https://www.apachefriends.org)
2. Download **XAMPP for Windows** (PHP 8.x version)
3. Run the installer — use the default settings
4. Open the **XAMPP Control Panel**
5. Click **Start** next to **Apache**
6. Click **Start** next to **MySQL**

PHP and MySQL are now installed at:
- PHP: `C:\xampp\php\php.exe`
- MySQL: `C:\xampp\mysql\bin\mysql.exe`

> **Important:** After installing XAMPP, add PHP to your PATH so `php` works in any terminal:
> 1. Open **System Properties** → **Environment Variables**
> 2. Under **System variables**, find `Path`, click **Edit**
> 3. Add `C:\xampp\php`
> 4. Click OK, restart your terminal

### Option B — Install them separately

- **PHP**: Download from [https://windows.php.net/download](https://windows.php.net/download) (non-thread-safe ZIP), extract to `C:\php`, add `C:\php` to PATH.
- **MySQL**: Download from [https://dev.mysql.com/downloads/installer](https://dev.mysql.com/downloads/installer), run installer, choose "Developer Default".

---

## 5. Step 1 — Transfer Files to the New Device

1. Copy the **entire `SysArch` folder** to the target device.
2. Use a USB drive, cloud storage (Google Drive, Dropbox), or network share.
3. Place the folder somewhere easy to access, such as:
   - `C:\Projects\SysArch`
   - `C:\xampp\htdocs\SysArch` (if using XAMPP)
   - `Desktop\SysArch`

The folder structure inside must stay intact. Do not move individual files — move the entire folder.

---

## 6. Step 2 — Set Up the Database

### 6a. Make sure MySQL is running

**Using XAMPP:** Open XAMPP Control Panel → click **Start** next to MySQL.

**Using standalone MySQL:**
```
net start MySQL80
```

### 6b. Verify you can connect to MySQL

```
mysql -u root
```

- If you set a password during MySQL installation, use: `mysql -u root -p`
- You should see the `mysql>` prompt. Type `exit` and press Enter to quit.

> If you get `Access denied`, your MySQL root user has a password. You'll need to update `config/database.php` with that password (see step 6c).

### 6c. Update database credentials (if needed)

Open the file **`config/database.php`** in a text editor (Notepad, VS Code, etc.).

Change these lines to match your MySQL setup:

```php
define('DB_HOST', 'localhost');   // usually stays 'localhost'
define('DB_PORT', '3306');        // usually stays '3306'
define('DB_NAME', 'sysarch_db');  // name of the database to create
define('DB_USER', 'root');        // your MySQL username
define('DB_PASS', '');            // your MySQL password (leave empty if none)
```

**Common scenarios:**
- **XAMPP default (no password):** `root` / empty password — no changes needed
- **MySQL installed with password:** set `DB_PASS` to the password you chose
- **Different port:** change `DB_PORT` if MySQL is on a non-standard port

### 6d. Create the database and tables

Open **Command Prompt** (cmd.exe) as Administrator, then navigate to the project folder:

```
cd C:\path\to\SysArch
```

Run the SQL setup files **in this order**:

```
mysql -u root < sql\setup.sql
```

If your MySQL has a password, add `-p`:

```
mysql -u root -p < sql\setup.sql
```

Then run the second file:

```
mysql -u root < sql\migration_logs.sql
```

**What these files do:**
- `setup.sql` — creates the database `sysarch_db` and the tables: `users`, `password_resets`, `login_attempts`
- `migration_logs.sql` — adds the `audit_logs` table for activity tracking

### 6e. (Optional) Add test users

```
mysql -u root < sql\seed.sql
```

This creates 3 test users so you can log in immediately.

---

## 7. Step 3 — Run the Application

Choose **one** of these two methods.

### Option A: PHP Built-in Development Server (easiest, no Apache needed)

This starts a lightweight web server directly from PHP.

**Step 3a.** Open **Command Prompt** (cmd.exe)

**Step 3b.** Navigate to the project folder:

```
cd C:\path\to\SysArch
```

**Step 3c.** Start the server:

```
php -S localhost:8000
```

You should see:

```
Listening on http://localhost:8000
Document root is C:\path\to\SysArch
Press Ctrl-C to quit.
```

**Step 3d.** Open your browser and go to:

```
http://localhost:8000
```

**Step 3e.** To stop the server, go back to the terminal and press **Ctrl + C**.

---

### Option B: XAMPP / WAMP (for permanent deployment)

**Step 3a.** Move the `SysArch` folder into the web server's document root:

- **XAMPP:** `C:\xampp\htdocs\SysArch`
- **WAMP:** `C:\wamp64\www\SysArch`

**Step 3b.** Open the **XAMPP Control Panel** and start **Apache** and **MySQL**.

**Step 3c.** Open your browser and go to:

```
http://localhost/SysArch
```

---

## 8. Step 4 — Log In

If you ran `sql\seed.sql`, you can log in with any of these accounts:

| Username    | Password    |
|-------------|-------------|
| admin       | Hrm@2026!   |
| jdelacruz   | Hrm@2026!   |
| mreyes      | Hrm@2026!   |

If you did NOT seed the database, click **"Create an account"** on the login page to register a new user.

### Navigation overview

| Sidebar Icon | Page            | What it does                           |
|--------------|-----------------|----------------------------------------|
| 🏠           | Dashboard       | Home screen with summary and quick actions |
| ⏱            | Requests        | View and create service requests       |
| 📍           | Tracking        | Live tracking of active requests       |
| 💬           | Messages        | System notifications and messages      |
| ❓           | Disputes        | Submit help tickets and track them     |
| ⚙            | Settings        | Account profile and security settings  |
| 📋           | Activity Logs   | Chronological audit of your actions    |

---

## 9. Troubleshooting

### "localhost refused to connect"

| Cause                          | Fix |
|--------------------------------|-----|
| PHP server is not running      | Re-run `php -S localhost:8000` from the project folder |
| Wrong port                     | Make sure your browser URL matches the port you started |
| Port 8000 is already in use    | Use a different port: `php -S localhost:8080` |
| Firewall blocking              | Allow PHP through Windows Firewall, or use `localhost` instead of `127.0.0.1` |

### "Database connection failed" / "PDOException"

| Cause                          | Fix |
|--------------------------------|-----|
| MySQL is not running           | Start MySQL via XAMPP or `net start MySQL80` |
| Wrong credentials              | Check `DB_USER` and `DB_PASS` in `config/database.php` |
| Database does not exist        | Run `sql\setup.sql` again via `mysql -u root < sql\setup.sql` |
| Port mismatch                  | If MySQL runs on a different port, update `DB_PORT` in `config/database.php` |

### "'php' is not recognized"

PHP is not installed or not in your PATH.

- **Fix:** Install PHP (see Section 4 above), or use the full path: `C:\xampp\php\php -S localhost:8000`

### "'mysql' is not recognized"

MySQL client is not in your PATH.

- **Fix:** Use the full path to mysql: `"C:\xampp\mysql\bin\mysql" -u root < sql\setup.sql`

### Blank white page when opening the site

| Cause                          | Fix |
|--------------------------------|-----|
| PHP error with display_errors off | Run `php -S localhost:8000` from the terminal to see error output |
| Missing PHP extension          | Run `php -m` and verify `pdo_mysql` is listed |

---

## 10. Project File Reference

```
SysArch/
│
├── config/
│   └── database.php       ← Database credentials & password validation rules
│
├── sql/
│   ├── setup.sql          ← Creates database, users, password_resets, login_attempts tables
│   ├── migration_logs.sql ← Creates audit_logs table for activity tracking
│   └── seed.sql           ← Inserts 3 test users (password: Hrm@2026!)
│
├── includes/
│   └── functions.php      ← Helper: logActivity(), getInitials(), sessionCheck(), getRecentLogs()
│
├── auth/
│   ├── login.php          ← AJAX login handler (JSON API)
│   ├── logout.php         ← Destroys session and redirects to login
│   ├── register.php       ← AJAX registration handler (JSON API)
│   ├── forgot-password.php← Sends password reset email (AJAX)
│   └── reset-password.php ← Validates token and updates password (AJAX)
│
├── css/
│   └── style.css          ← Styles for login, register, forgot/reset password pages
│
├── index.php              ← Login page (public)
├── register.php           ← Registration page (public)
├── forgot-password.php    ← Forgot password page (public)
├── reset-password.php     ← Password reset page (public)
├── dashboard.php          ← Main dashboard (requires login)
├── requests.php           ← Service request list & new request form (requires login)
├── tracking.php           ← Live request tracking page (requires login)
├── messages.php           ← Messages & notifications (requires login)
├── disputes.php           ← Help desk & dispute tickets (requires login)
├── settings.php           ← Account & security settings (requires login)
├── logs.php               ← Activity audit log viewer (requires login)
│
└── dashboard/
    └── customer-dashboard.html  ← Original design reference file (not used directly)
```
