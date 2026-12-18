# Moonlight Curtain Shop | Final lab · Version 2

The application builds on the previous Curtain Shop Management registration forms, validation code and logo. It runs locally with PHP 8.0+ (8.2 recommended), Apache 2.4 and MySQL or MariaDB through PDO MySQL. Enable fileinfo and ctype. No Composer, npm, external fonts or internet connection are needed to run it.

## Updating an existing installation

Back up the old project outside htdocs. Extract this ZIP separately. Copy the old config/ and uploads/ folders into the extracted curtain_shop/ folder, keeping both the local connection settings and user photos. Move the new curtain_shop/ into the same htdocs location. Keep Apache and MySQL on the ports you already use. Open the same address as before, such as http://localhost:8080/curtain_shop/ . Refresh with Ctrl + F5.

The SQL file, database name and default connection settings are unchanged. No migration or re-import is needed. If the setup screen unexpectedly appears after upgrading, verify your old database name and config/local.php before choosing setup. Your existing accounts and orders belong to your local database. This download contains application code and demo data, not a backup of that database.

## New in version 2

- Home displays live category counts, three recent products ordered by ID, shop services and the existing workspace links. Service descriptions are sample copy in view/home.php. No booking is implied.
- Collection supports an AJAX search by name, color or category, with price and recency sorting. Normal form submissions remain available. Guest users see details before being asked to sign in for orders. The order form remembers a selected item across customer login.
- Admin → Categories → Add or Edit supports cover photos. Manager → Products → Add or Edit supports product photos. Use JPG, PNG or WebP, up to 2 MB, at most 6000 pixels on either axis. Only upload public product imagery. PHP creates uploads/catalog/ when needed. Back up that folder with the database. The files use the corresponding table and record ID. Removing a photo restores the default illustration. Removing a record removes its uploaded image.
- Admin → Awaiting approval opens pending users. The Users list also offers a live status filter. Seller and Customer forms show an estimated amount as quantity changes. The server checks the final price and stock.
- New MVC files include model/Catalog.php, model/Cover.php, control/storefront.php, view/cards.php, view/product.php and view/icons.php. Public filtering is implemented in assets/collection.js. The storefront uses assets/store.css.

## XAMPP quick start

1. Extract the folder so the entry point is C:\xampp\htdocs\curtain_shop\index.php. Avoid a second nested curtain_shop directory.
2. Start Apache and MySQL. Open http://localhost/curtain_shop/ and select **Set up database** once. The setup creates curtain_shop_ft, sample accounts and inventory. Use a fresh database name for this lab.
3. Alternatively use the server-level **Import** tab at http://localhost/phpmyadmin/ and select database/curtain_shop.sql. It contains CREATE DATABASE and USE. Choose one setup method. Re-importing the same file preserves existing records.
4. Choose a role on Home, enter its matching email and password, and sign in. Use Log out to change roles.

Default connection is 127.0.0.1, MySQL port 3306, user root and blank password. If needed, create config/local.php with the following content, substituting your settings. This file is excluded from Git. If you change the database name, use the setup button or change both references in the manual SQL import.

    <?php
    return ['port' => 3306, 'user' => 'root', 'password' => '', 'database' => 'curtain_shop_ft'];

If Apache uses another port, e.g. 8080, open http://localhost:8080/curtain_shop/ instead. A database permission error may require phpMyAdmin import with a local DB administrator. Apache should have write access to uploads for admin pictures. Enable AllowOverride AuthConfig or All for the included Apache 2.4 access rules. Use the project root URL, never a direct view file.

## Local demo accounts

| Role | Email | Password |
| --- | --- | --- |
| Admin | admin@curtain.test | Curtain@123 |
| Manager | manager@curtain.test | Curtain@123 |
| Seller | seller@curtain.test | Curtain@123 |
| Customer | customer@curtain.test | Curtain@123 |

Local teaching data only. The demo credentials are visible in the login page. Keep this demo on localhost. Never commit real credentials, customer details or real photos. For the photo field you can use assets/curtain_logo.png.

## Functional map

Each cell under Create, Read, Update and Delete describes an operation that can be demonstrated independently. Each role has two full CRUD modules, so the eight required operations per role do not count account login, dashboard totals, live search or status changes as separate operations.

| Role | Module | Create | Read | Update | Delete |
| --- | --- | --- | --- | --- | --- |
| Admin | Users | Add account | List and inspect users | Edit contact or approve staff | Delete unused user |
| Admin | Categories | Create category | See categories and product counts | Edit description or name | Delete empty category |
| Manager | Products | Add curtain | List stock, category and supplier | Edit stock or unit price | Delete unreferenced curtain |
| Manager | Suppliers | Add supplier | Inspect suppliers and counts | Update contact or address | Delete unused supplier |
| Seller | Clients | Add client | Read own address book | Edit client details | Delete unused client |
| Seller | Sales | Record sale | View receipt | Revise sale and payment method | Reverse sale and restore stock |
| Customer | Addresses | Add delivery address | View own addresses | Revise delivery details | Delete unused address |
| Customer | My orders | Order a curtain | Track own orders | Change pending order | Delete pending order and restore stock |

### Demonstration checklist

- Start with a temporary record in each tab. Use Add, View, Edit and Delete → Confirm delete. Use an unused record for deletion. A foreign key protects linked records. An admin cannot disable or delete their own account. Try a pending order before a seller confirms it.
- Register a customer. A Home address is created from registration. New staff registrations are Pending. In a different browser or after logout, sign in as admin and select Users → Edit → Active → Save user. A registration choice records requested duties. Only the approved role determines access.
- Login with Remember my role selected. Inspect MoonlightRole under browser storage. Log out and open Login to see the remembered category. A role card overrides the saved selection. Uncheck the option on the next successful login to remove it. MoonlightSession identifies the PHP session. Its ID changes on login and logout removes it.
- On each dashboard, type in Search and inspect the Network panel for ?page=search&module=...&q=... and its JSON rows and count. Clearing the input restores the list. Standard form submission works with JavaScript disabled.
- Use the Collection to start a customer order. Pending orders reserve stock. Editing reverses the original reservation and applies the replacement in one transaction. Seller and Manager → Online orders → Manage can confirm, cancel or deliver orders. Cancelling returns stock. Confirmed and completed orders cannot be edited by the customer. Sales are separate counter transactions. Seller revenue represents the seller's counter sales.
- Try an unavailable quantity. The previous stock and transaction should remain unchanged. Order details keep the delivery address and unit price recorded at purchase. The same product keeps its original price when edited. One sale or order represents one product and a quantity of panels.
- Test validation with empty fields, invalid phone, incorrect password and duplicate email. Disable JavaScript to demonstrate PHP validation independently. Use Profile to change a password. Click View for a printable transaction receipt.

### MVC walkthrough

| Path | Responsibility |
| --- | --- |
| index.php | Single entry, cookie/session configuration, route selection, database readiness |
| config/database.php | XAMPP connection settings |
| model/Database.php | PDO connection, schema installation, prepared statements |
| model/Account.php | Registration, login, active account checks, password hashing |
| model/Shop.php | CRUD, ownership checks, stock transactions, order status, search, catalog and aggregates |
| control/modules.php | Allowed modules per role, field definitions and server validation |
| control/dashboard.php | Dashboard, forms, delete confirmation, AJAX JSON responses, profile and photo |
| control/registrationControl.php, control/loginControl.php | Registration and login rules from the earlier lab, now using account data |
| view/ | HTML templates, shared layout, role navigation, forms and tables |
| assets/script.js, assets/shop.js | Browser validation, password controls, Fetch API and JSON rendering |
| assets/style.css | Responsive layouts and receipt print styles |
| database/curtain_shop.sql | Schema, foreign keys, installation marker and demo records |

The database includes users, categories, suppliers, products, clients, addresses, sales, orders and installation. Seller records are scoped to seller_id and customer records to customer_id. A shared controller and model handle the common CRUD patterns. Role-specific fields, joins, constraints and allowed actions determine the actual SQL and output.

### Git submission

The final-lab PDF requires a Git repository and individual work by each group member. Each member should implement, understand, test and commit their assigned work using their own account. Follow your instructor's rules on assistance. This archive alone cannot establish individual contributions or submit the repository.

For a new empty repository, open Git Bash in curtain_shop and replace YOUR_USER and YOUR_REPOSITORY with the team's actual GitHub path. Confirm the staged files with git status. Use the team's existing clone and normal branch workflow if it already has a repository.

    git init
    git add .
    git status
    git commit -m "Set up Moonlight curtain shop MVC project"
    git branch -M main
    git remote add origin https://github.com/YOUR_USER/YOUR_REPOSITORY.git
    git push -u origin main

Verify the files and commit history on GitHub before submitting the repository link. Do not upload config/local.php or private data. The demo SQL and uploads/.htaccess should be included.

### Assets

The Moonlight logo is from the supplied project. Living room photo from Unsplash, stored locally as assets/room.jpg. Source https://images.unsplash.com/photo-1616486338812-3dadae4b4ace and license https://unsplash.com/license . The local WebP images under assets/store/ are AI-generated illustrations for the demo. Upload your own photos before showing actual products to customers.
