# Daily News

A small news website built with plain PHP, MySQL, and CSS. It includes a public news site and an administrator area for managing articles.

## Features

- List published articles on the home page.
- Browse articles by category and search article titles, summaries, and content.
- View individual published articles.
- Sign in to the administrator area.
- Create, edit, publish, and delete articles.
- Upload JPG, PNG, or WebP article images up to 5 MB.
- Keep articles as drafts so they do not appear on the public site.

## Requirements

- XAMPP with Apache and MySQL/MariaDB.
- PHP with PDO MySQL and Fileinfo enabled.
- A web browser.

## Local setup with XAMPP

1. Copy this project folder into `C:\xampp\htdocs\news_xamp`.
2. Start Apache and MySQL from the XAMPP Control Panel.
3. Import [`database.sql`](database.sql) using phpMyAdmin or the MySQL command line.
4. Check the database settings in [`db/db.php`](db/db.php). The defaults are for a local XAMPP installation:
   - Host: `127.0.0.1`
   - Database: `daily_news_db`
   - Username: `root`
   - Password: blank
5. Make sure PHP file uploads are enabled and the `images` folder is writable by Apache.
6. Open [http://localhost/news_xamp/](http://localhost/news_xamp/) in your browser.
7. Open [http://localhost/news_xamp/login.php](http://localhost/news_xamp/login.php) to create the first administrator account. When the `admins` table is empty, the page displays the account-creation form. Choose a unique username and a strong password of at least 8 characters.

## Main pages

| Page | URL |
| --- | --- |
| Home | `http://localhost/news_xamp/` |
| Categories | `http://localhost/news_xamp/category.php` |
| Search | `http://localhost/news_xamp/searchpage.php` |
| Admin login | `http://localhost/news_xamp/login.php` |
| Admin dashboard | `http://localhost/news_xamp/admin.dash.php` |

The dashboard and article form require an administrator to be signed in.

## Project files

- `index.php` — public home page.
- `category.php` — category list and category article pages.
- `searchpage.php` — article search.
- `singlearticle.php` — published article detail page.
- `login.php` — administrator sign-in and first-account setup.
- `admin.dash.php` — administrator article list and delete actions.
- `adminform.php` — administrator article creation and editing form.
- `db/db.php` — PDO database connection and uploaded-image cleanup helper.
- `database.sql` — database and table definitions.
- `images/` — sample and uploaded article images.
- `style.css` — simple traditional page styling.

## Security and deployment notes

- The database schema does not include administrator accounts or passwords. Create the first admin through the local login page.
- Do not commit a live database export, passwords, or other private data.
- The default database connection settings are for local XAMPP only. Configure secure database credentials before deploying anywhere else.
- Use a unique, strong administrator password. Do not reuse a local test password on another environment.
- This project is intended as a basic local website and has not been hardened for public production hosting.
