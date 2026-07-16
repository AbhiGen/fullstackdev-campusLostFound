# Exercises Integration Guide: Database, Server & Application Layers

This document serves as the guide for the exercises requested in the coursework slide, showcasing the implementation steps and code patterns across all five development layers.

---

## 📋 Coursework Slide Requirements Map

| Layers | Exercise Requirement | Implementation File / Method |
| :--- | :--- | :--- |
| **Database management system** | MySQL commands from command prompt | Command-line client instructions |
| **Database management system** | MYSQL commands from PHP Myadmin | phpMyAdmin GUI & SQL execution guide |
| **Frontend scripting / Web server** | PHP scripts and HTML for database operations | [phpconnect.php](file:///c:/wamp64/www/CampusLostFound/exercises/phpconnect.php) |
| **Business logic / App server** | Python to connect to MySQL and search | [db_search.py](file:///c:/wamp64/www/CampusLostFound/exercises/db_search.py) |
| **Full stack programming** | Do your own mini project | "Campus Lost & Found Portal" architecture |

---

## 🗄️ Layer 1 & 2: Database Management System

### Exercise A: MySQL Commands from Command Prompt
To connect and run queries against MySQL directly via command line client:

1. **Locate your MySQL Executable**:
   In WAMP, the MySQL executable is typically located in `C:\wamp64\bin\mysql\mysql[version]\bin\mysql.exe`.
2. **Log in from CMD / PowerShell**:
   Open Command Prompt/PowerShell and connect to your local database engine as the `root` user:
   ```cmd
   C:\wamp64\bin\mysql\mysql8.4.7\bin\mysql.exe -u root -p
   ```
   *(Press **Enter** when prompted for a password, as WAMP default has no password for root).*

3. **Useful Command Line Queries**:
   ```sql
   -- 1. View all databases on the server
   SHOW DATABASES;

   -- 2. Select the campus portal database
   USE campus_lost_found;

   -- 3. Show all tables inside database
   SHOW TABLES;

   -- 4. Check the structure of the students table
   DESCRIBE students;

   -- 5. Select all recorded found items
   SELECT id, item_name, category, status FROM found_items;

   -- 6. Exit client terminal
   EXIT;
   ```

---

### Exercise B: MySQL Commands from phpMyAdmin
To run operations using the phpMyAdmin graphical web administration tool:

1. **Open phpMyAdmin**:
   Navigate to `http://localhost/phpmyadmin/` in your browser.
2. **Access SQL Editor**:
   * Select the **campus_lost_found** database from the left-hand column sidebar.
   * Click on the **SQL** tab in the main top-navigation menu.
3. **Execute Setup Scripts**:
   You can copy the contents of the database setup file [db_setup.sql](file:///c:/wamp64/www/CampusLostFound/db_setup.sql) and paste them directly into the text editor, then click **Go** in the bottom-right corner to recreate the database tables.

---

## 🌐 Layer 3: Frontend Scripting / Web Server Functions
* **Requirement**: Using PHP scripts and HTML files for database operations (Phpconnect).

We have developed a standalone, simplified demonstration file: [phpconnect.php](file:///c:/wamp64/www/CampusLostFound/exercises/phpconnect.php).

### Core Features of `phpconnect.php`:
1. **Connection Initializer**: Initiates a link to MySQL database:
   ```php
   $conn = mysqli_connect("localhost", "root", "", "campus_lost_found");
   ```
2. **Insert Form Operation**: When a user inputs fields in the HTML layout, PHP processes a sanitization logic and executes an `INSERT INTO` query to append records.
3. **Select Table Rendering**: PHP retrieves all database rows via `SELECT` query and iterates through them dynamically to render an HTML data grid.

**To Run the Demo**:
Navigate to `http://localhost/CampusLostFound/exercises/phpconnect.php` in your web browser.

---

## 🐍 Layer 4: Business Logic / App Server Interface
* **Requirement**: Using Python to connect to MySQL and search for elements.

We have created the Python search utility script: [db_search.py](file:///c:/wamp64/www/CampusLostFound/exercises/db_search.py).

### How to Run `db_search.py`:
1. Open PowerShell or Command Prompt.
2. Install the official MySQL connector library:
   ```bash
   pip install mysql-connector-python
   ```
3. Execute the Python script, passing your search term as a parameter:
   ```bash
   python c:\wamp64\www\CampusLostFound\exercises\db_search.py "wallet"
   ```
   *(Or just run `python db_search.py` and the script will prompt you to type in a search term).*

---

## 🚀 Layer 5: Full Stack Programming (Mini-Project)
* **Requirement**: Do your own mini project.

Your **Campus Lost Property Management System** is a complete full-stack web application implementing all requirements:
1. **Database Layer (MySQL)**: Stores relational data schemas for users (`students`), reports (`lost_items`), and property recoveries (`found_items`).
2. **Server-Side Application Logic (PHP)**:
   * Handles user registration, sessions, and multi-user authentication (`admin` vs. `student`).
   * Performs operations like file upload validation and MIME security checkers.
   * Leverages SQL prepared statements to protect the application from security injection attacks.
3. **Frontend Presentation (HTML5 & CSS3)**:
   * Styled cleanly with professional layout systems (CSS flexbox and responsive grid).
   * Fully styled forms, status badges, and dashboards with load animations.
