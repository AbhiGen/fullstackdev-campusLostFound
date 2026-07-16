# Campus Lost Property Management System

A web-based portal developed in **PHP, MySQL, HTML5, and CSS3** designed to centralize lost and found activities on a college campus. It allows students to report lost items and administrators (security or campus office staff) to log found items, verify claims, and manage listings.

---

## 🚀 Key Features

### 👨‍🎓 Student Portal
* **Secure Registration & Login**: Custom validation checks with bcrypt-hashed passwords.
* **Report Lost Items**: Form to submit detailed property descriptions, location lost, category, and date.
* **Manage Reports**: A **View My Reports** dashboard where students can view, edit, or delete their submitted lost claims.
* **Public Gallery**: Browse items found across campus and contact admins to claim them.

### 👮 Administrator Portal
* **Dashboard Metrics**: Real-time counter widgets displaying total lost items, found items, returned items, and available items using SQL aggregate queries.
* **Add Found Property**: Log newly recovered items with location, date, description details, and images.
* **Manage Property Listings**: Consolidated table listing all items with options to mark items as "Returned", edit details, upload a replacement image, or delete records.

### 🔒 Security & Performance
* **SQL Injection Protection**: Isolation of input values using MySQLi prepared statements.
* **Cross-Site Scripting (XSS) Prevention**: Output validation using `htmlspecialchars()`.
* **Session Leak Protection**: Multi-role session clearing on login (student login automatically clears admin session states and vice-versa) to prevent privilege contamination.
* **Claim Helpline & Inquiries**: Standardized card display with a helpline contact (`+91 98765 43210`) and dynamic inquiry email links (`mailto`) to hide admin management URLs.

---

## 🔑 Default Credentials

### 1. Administrator Account
* **Login URL**: `http://localhost/CampusLostFound/admin_login.php`
* **Email**: `admin@gmail.com`
* **Password**: `admin123`

### 2. Student Account (Pre-populated)
* **Login URL**: `http://localhost/CampusLostFound/login.php`
* **Email**: `abhiram@gmail.com`
* **Password**: `password123`
*(You can also register a new student account using the signup form).*

---

## 🛠️ Installation & Setup

### Prerequisites
* A local web server stack (e.g., **WAMP Server** or **XAMPP**) with Apache, MySQL, and PHP active.

### Step-by-Step Configuration
1. **Move Files**: Place the project folder under the web root directory (e.g., `C:\wamp64\www\CampusLostFound`).
2. **Start Server**: Open WAMP/XAMPP and verify Apache and MySQL services are running.
3. **Database Initialization**:
   * Open phpMyAdmin (`http://localhost/phpmyadmin/`).
   * Select the **SQL** tab in phpMyAdmin.
   * Open the [db_setup.sql](db_setup.sql) file located in the project root.
   * Copy the queries inside `db_setup.sql`, paste them into the SQL query field, and click **Go** to create the `campus_lost_found` database, tables, and pre-populated test data.
4. **Access Portal**: Open your browser and navigate to:
   `http://localhost/CampusLostFound/`

---

## 🎓 Coursework Exercises Directory
To fulfill database connection, command prompt, and app interface coursework requirements, a standalone [exercises/](exercises/) folder is included:
* **Guide** ([exercises_guide.md](exercises/exercises_guide.md)): Step-by-step instructions for SQL CMD operations and phpMyAdmin.
* **PHP-HTML Demo** ([phpconnect.php](exercises/phpconnect.php)): A single-file demonstration script showing MySQL connection, record insert via forms, and table listing.
* **Python Search Demo** ([db_search.py](exercises/db_search.py)): Python script that uses `mysql-connector-python` to connect to MySQL and execute query searches on found items.
