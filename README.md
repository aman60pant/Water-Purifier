# 💧 Water Purifier Management System

## 📖 Project Overview

This project is a **full-scale web-based management system** developed for a water purifier business.
It goes beyond a simple website, serving as a comprehensive **ERP-like solution** that includes customer management, sales tracking, accounting, inventory control, installments, and role-based portals.
The system is built using **PHP** and is deployed for **real business operations**.

---

## 🧩 System Modules

The application consists of multiple functional modules working together:

### 👤 Customer Module

* **Registration & Login:** Secure access for customers.
* **Dashboard:** View personal account details.
* **Installments:** Track payment history and upcoming dues.
* **Profile Management:** Update contact and account information.

### 💼 Sales Module

* **Sales Dashboard:** Performance tracking for sales staff.
* **Profile Management:** Manage sales representative profiles.
* **Salary & Payments:** Track earnings and commissions.
* **Customer Handling:** Tools for sales staff to manage their leads.

### 🛡️ Manager & Admin Module

* **Office Admin Dashboard:** Centralized control of the system.
* **Manager Portal:** Oversee operations and staff.
* **Role-Based Access Control (RBAC):** Secure access levels.
* **Product Management:** Manage raw materials and final products.

### 💰 Accounting Module

* **Payment Processing:** Handle installment payments.
* **Invoicing:** Generate receipts and invoices dynamically.
* **Salary Management:** Process staff salaries.
* **Financial Reports:** Track payments and revenue.

### 📦 Vendor & Inventory Module

* **Vendor Management:** Create and manage supplier profiles.
* **Procurement:** Track raw material purchases and dispatch.
* **Stock Management:** Monitor inventory levels.
* **Vendor Payments:** Track outstanding payments to suppliers.

---

## 📂 Folder Structure

### `admin/`

Contains admin-level logic and management files.

### `ajax/`

Includes libraries like Font Awesome (`libs/font-awesome/4.7.0`).

### `css/` & `fonts/`

Stylesheets and font files used for the UI design and layout.

### `images/`

Stores image assets used throughout the application.

### `include/`

Reusable components like `header.php`, `footer.php`, and shared layouts.

### `js/`

JavaScript files for frontend interactions and AJAX calls.

### `vendor/`

Composer-managed dependencies and third-party libraries.

### `receipts/`

Stores generated receipts and invoice-related files.

### `s/`

Supporting files required for internal system functionality.

---

## ⚙️ Core PHP Files

### Entry & Authentication

* `index.php`: Main entry point of the application.
* `login.php`, `logout.php`: General user authentication.
* `customer_login.php`, `customer_logout.php`: Specific auth flow for customers.

### Dashboards & Portals

* `customer_dashboard.php`: Client-facing interface.
* `office-admin-dashboard.php`: Admin control panel.
* `manager-portal.php`: Manager operational view.
* `account_dashboard.php`: Accounting department view.

### Logic & Processing

* `account_payment.php`: Processes payments.
* `account_installment_details.php`: Manages installment plans.
* `generate_invoice.php`: Logic to create PDF/HTML invoices.
* `generate_installment_receipt.php`: Generates receipts for specific payments.
* `fetch_*.php`: **AJAX endpoints** to fetch dynamic data (prices, balances, products).
* `check_mail.php`, `check_phone_and_fetch.php`: Validation utilities.

### Configuration & Security

* `.htaccess`: Server configuration and access control.
* `composer.json`, `composer.lock`: Dependency management.
* `php-error.log`: Server-side error logging.

---

## 🛠 Tech Stack

* **Backend:** PHP 🐘
* **Frontend:** HTML, CSS, JavaScript
* **Database:** MySQL (Backend data storage)
* **Dependency Manager:** Composer

---

## 👨‍💻 My Role

* **Full-Stack Development:** Worked on both frontend UI and backend logic.
* **Role-Based Logic:** Implemented distinct dashboards and workflows for Admins, Managers, Sales, and Customers.
* **Financial Features:** Handled complex logic for **installment payments**, **receipt generation**, and accounting integration.
* **System Integration:** Connected inventory, sales, and accounting modules for seamless data flow.
* **Maintenance:** Updated and maintained a large, production-level codebase with many interconnected files.

---

## 🎯 What This Project Demonstrates

* Ability to work on **large-scale PHP applications**.
* Deep understanding of **business workflows** (Sales -> Inventory -> Accounting).
* Experience with **backend logic** for financial transactions and installments.
* Competence in handling **production systems** and **legacy codebases**.

---

## 🔮 Future Improvements

* [ ] Codebase modularization for better maintainability.
* [ ] Improved backend security and input validation.
* [ ] Transition to an **API-based architecture** for scalability.
* [ ] Enhanced error handling and logging.
* [ ] UI modernization for a better user experience.
