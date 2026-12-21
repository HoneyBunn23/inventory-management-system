# Inventory Management System – Group 7

ISB37904 Software Quality and Configuration Management, Universiti Kuala Lumpur
Lab group L01-B05, Group 7

This project extends the open-source [Inventory Management System by KryptonB](https://github.com/KryptonB/inventory-management-system) (MIT licence, see `LICENSE.md`) with three new features.

## Team and features

| Member | Feature | Branch |
|---|---|---|
| Nurfarah Hani binti Mohd Shuife (Farah) | Manage Category, and integration of all features | `feature-manage-category` |
| Nur Syazwany binti Zaimee (Wany) | Sales Analytics | `feature-sales-analytics` |
| Wan Muhammad Haziq bin Wan Mohd Amir (Haz) | Vendor Branch Management | `feature-branch-management` |

## How we work

- Each feature is built on its own branch.
- A branch joins `main` only through a pull request that another member has reviewed and approved.
- Haz's and Wany's pull requests add their feature code. Farah's pull request is merged last: it adds Manage Category and connects all three features to the main screen (`index.php` and `assets/js/scripts.js`).

## How to run

1. Install XAMPP, then start Apache and MySQL.
2. Put this folder at `C:\xampp\htdocs\inventory-management-system`.
3. In phpMyAdmin, create a database called `shop_inventory` and import `inc/config/shop_inventory.sql`.
4. Once the feature branches are merged, also import `inc/config/branch.sql` and `inc/config/category.sql`.
5. In `inc/config/constants.php`, check that:
   - `ROOT_URL` is `http://localhost/inventory-management-system/`
   - `DB_USER` and `DB_PASSWORD` match your MySQL (the XAMPP default is `root` with an empty password)
6. Open `http://localhost/inventory-management-system/login.php` and log in with username `guest` and password `1234`.

## Built with

PHP, MySQL/MariaDB, Bootstrap 4, jQuery, DataTables and Chart.js.
