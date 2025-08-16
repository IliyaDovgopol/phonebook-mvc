# Phonebook (PHP MVC)

Simple training project: sign up / log in, contact list, **AJAX** contact creation (no page reload), avatar upload, Bootstrap layout.

## Stack

* PHP 8.1+ (PDO + sessions), Composer (PSR-4 autoload)
* MySQL 8 (Docker)
* Bootstrap 5 (CDN)

## 1) Clone & install

```bash
git clone <repo-url> phonebook
cd phonebook
composer install
# If you don’t have composer.json yet, use the snippet below, then:
composer dump-autoload
```

**composer.json (minimal)**

```json
{
  "autoload": { "psr-4": { "App\\": "app/" } }
}
```

## 2) Start MySQL with Docker

```bash
docker run --name mysql8 -e MYSQL_ROOT_PASSWORD=secret \
  -e MYSQL_DATABASE=phonebook \
  -p 3306:3306 -d mysql:8.0 \
  --character-set-server=utf8mb4 --collation-server=utf8mb4_unicode_ci
```

## 3) Create DB schema

```bash
docker exec -it mysql8 mysql -uroot -psecret phonebook -e "
CREATE TABLE IF NOT EXISTS users (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  login VARCHAR(32)  NOT NULL UNIQUE,
  email VARCHAR(255) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS contacts (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id INT UNSIGNED NOT NULL,
  first_name VARCHAR(100) NOT NULL,
  last_name  VARCHAR(100) NOT NULL,
  phone VARCHAR(32) NULL,
  email VARCHAR(255) NULL,
  image_path VARCHAR(255) NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX (user_id),
  CONSTRAINT fk_contacts_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;"
```

## 4) App config

Create `config/config.php`:

```php
<?php
return [
  'dsn'      => 'mysql:host=127.0.0.1;port=3306;dbname=phonebook;charset=utf8mb4',
  'user'     => 'root',
  'password' => 'secret',
  'upload_dir'    => __DIR__ . '/../public/uploads',
  'max_upload_mb' => 5,
];
```

## 5) Uploads folder

```bash
mkdir -p public/uploads
```

(Windows: create `public\uploads`.)

## 6) Run the PHP dev server

### Option A: with a router

Create `router.php` in the project root:

```php
<?php
$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$file = __DIR__ . '/public' . $path;
if ($path !== '/' && is_file($file)) return false;
require __DIR__ . '/public/index.php';
```

Start:

```bash
php -S 127.0.0.1:8000 router.php
```

### Option B: serve /public directly

```bash
php -S 127.0.0.1:8000 -t public
```

## 7) URLs

* Login: `http://127.0.0.1:8000/`
* Register: `http://127.0.0.1:8000/register`
* Contacts (list **+ inline AJAX form**): `http://127.0.0.1:8000/contacts`

## 8) Features

* Sessions + simple auth
* Register / login / logout
* User’s contact list
* **Create contact via AJAX** (no reload)
* Image upload to `public/uploads`
* Global layout `views/layouts/main.php` with Bootstrap 5 (CDN)

## 9) Project structure (essentials)

```
phonebook/
├─ public/
│  ├─ index.php 
│  └─ uploads/          
├─ app/
│  ├─ Controllers/
│  │  ├─ AuthController.php
│  │  └─ ContactController.php
│  ├─ Models/
│  │  ├─ User.php
│  │  └─ Contact.php
│  ├─ Core/
│  │  ├─ Router.php
│  │  ├─ Controller.php
│  │  └─ DB.php
├─ views/
│  ├─ layouts/main.php
│  ├─ auth/login.php
│  ├─ auth/register.php
│  └─ contacts/index.php
├─ config/
│  └─ config.php       
├─ sql/
│  └─ schema.sql
├─ composer.json
├─ composer.lock
└─ README.md

```

## 10) Troubleshooting

* **PDO driver missing**
  `PDOException: could not find driver` → enable `pdo_mysql` in your PHP.

* **Access denied**
  Check `config/config.php` credentials match the Docker env (`root` / `secret`).

* **Session lost after redirect**
  Ensure you set `$_SESSION['user_id']` before `header('Location: ...')`.
  Optionally call `session_write_close()` before redirect.

* **404 on images**
  Files must be in `public/uploads`, and DB/HTML should store web paths like `/uploads/filename.png`.

* **MIME check**
  `finfo` requires the `fileinfo` extension. The code falls back to `getimagesize()` if missing.

## 11) (Optional) Adminer (DB GUI)

```bash
docker run --name adminer -p 8080:8080 -d --restart=unless-stopped adminer
```

Open `http://127.0.0.1:8080`
Server: `mysql8` • User: `root` • Pass: `secret` • DB: `phonebook`

---

That’s it. Launch the server, open `/register`, create a user, then go to `/contacts` and add contacts via the inline form (AJAX).
