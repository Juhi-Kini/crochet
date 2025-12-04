# Crochet Website

A small PHP-based crochet patterns website with user profiles, an admin panel, a shop, and a chatroom. This repository is intended to run on a local LAMP-like environment (XAMPP on Windows).

**Main purpose**: Host and manage crochet patterns, let users browse and purchase items, interact in a chatroom, and allow admin management.

**Quick links**
- Project root: `README.md`
- Homepage files: `homepage/`
- Admin panel: `homepage/admin_panel/`
- Chatroom: `homepage/chatroom/`
- Profile and auth: `homepage/profile/`
- Shop: `homepage/shop/`
- Images and uploads: `img/` and `homepage/img/uploads/`

## Features
- Public pattern gallery and downloads
- User registration, login, and profile pages
- Admin panel for messages, orders, users
- Integrated payment libraries (Instamojo, Razorpay included in `instamojo/` and `razorpay/`)
- Simple chatroom and contact pages
- Shopping cart and checkout flow

## Requirements
- Windows with XAMPP (Apache + PHP + MySQL)
- PHP 7.4+ (or compatible with included libraries)
- Composer (for autoloading if you update dependencies)

## Local setup
1. Install XAMPP and start Apache + MySQL.
2. Place this project inside your XAMPP `htdocs` folder, e.g. `C:\xampp\htdocs\project`.
3. Create a MySQL database and import any needed schema (not included). Note: inspect the project for SQL files or export from current environment if available.
4. Edit database connection files to match your DB credentials. Common files to update:
   - `homepage/profile/db_connect.php`
   - `homepage/chatroom/db_config.php`
   - `img/popular/db_connect.php`
   - other `db_connect.php` / `db_config.php` files under subfolders
5. (Optional) Install composer autoload files if you modify vendor dependencies:

```powershell
cd C:\xampp\htdocs\project
composer install
```

## Running locally
- Start XAMPP Apache and MySQL.
- Open a browser and go to `http://localhost/project/homepage/index.html` (or `http://localhost/project/` depending on your setup).

## Important files and folders
- `homepage/` — main website pages, separated responsibilities (profile, admin_panel, chatroom, etc.)
- `img/uploads/images/` — uploaded pattern images
- `homepage/profile/` — registration, login, reset password
- `homepage/shop/` — cart, checkout, payment handlers
- `instamojo/`, `razorpay/` — included payment SDKs
- `vendor/` — Composer dependencies (autoload available)

## Security & maintenance notes
- Do not commit database passwords or sensitive credentials. Use local-only config or environment variables where possible.
- Sanitize and validate all file uploads and user input before storing or displaying.
- Ensure file permissions are secure for upload directories.

## Contributing
- If you want to contribute, fork the repo, make your changes, and open a pull request with a description of the change and any setup steps.

## License
- No license specified in this repository. Add a `LICENSE` file if you want to publish under an open-source license.

## Contact / Next steps
- If you want, I can:
  - add a central `.env` loader and central DB config to avoid duplicate credentials
  - run a quick scan for hard-coded credentials
  - add setup SQL or example seed data
