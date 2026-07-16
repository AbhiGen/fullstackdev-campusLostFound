# 03. Database Design - Campus Lost Property Management System

## 1. Database Schema Overview
The system uses a relational database named `campus_lost_found`. It stores credentials, user accounts, and lost/found item listings across three central tables.

## 2. Table Structures

### Table 1: `students`
Stores credentials and registry details of students.
| Column Name | Data Type | Key Type | Null | Default / Extra | Description |
| :--- | :--- | :--- | :--- | :--- | :--- |
| `id` | INT | Primary Key | No | AUTO_INCREMENT | Unique identifier for each student. |
| `name` | VARCHAR(100) | - | No | - | Full name of the student. |
| `email` | VARCHAR(100) | Unique | No | - | Institutional email address. |
| `password` | VARCHAR(255) | - | No | - | Hashed password. |
| `created_at` | TIMESTAMP | - | No | CURRENT_TIMESTAMP | Date and time of student signup. |

---

### Table 2: `items`
Stores the records of lost and found properties reported by users and administrators.
| Column Name | Data Type | Key Type | Null | Default / Extra | Description |
| :--- | :--- | :--- | :--- | :--- | :--- |
| `id` | INT | Primary Key | No | AUTO_INCREMENT | Unique item listing identifier. |
| `title` | VARCHAR(150) | - | No | - | Brief title of the item. |
| `description` | TEXT | - | No | - | Detailed text about the item (e.g. brand, color). |
| `category` | VARCHAR(50) | - | No | - | E.g. Electronics, Books, Wallets, Keys. |
| `type` | ENUM('lost', 'found')| - | No | - | Identifies item state. |
| `status` | ENUM('pending', 'approved', 'claimed', 'returned')| - | No | 'pending' | Current claim or display status. |
| `location` | VARCHAR(100) | - | No | - | Building or room where lost/found. |
| `item_date` | DATE | - | No | - | Date the event occurred. |
| `image_path` | VARCHAR(255) | - | Yes | NULL | File system path to the uploaded image. |
| `student_id` | INT | Foreign Key | Yes | NULL | References `students(id)`. |
| `created_at` | TIMESTAMP | - | No | CURRENT_TIMESTAMP | Listing creation timestamp. |

---

### Table 3: `found_items`
Stores found items recovered on campus grounds, managed by the college administration (Module 6, 7, 8).
| Column Name | Data Type | Key Type | Null | Default / Extra | Description |
| :--- | :--- | :--- | :--- | :--- | :--- |
| `id` | INT | Primary Key | No | AUTO_INCREMENT | Unique identifier for the found listing. |
| `item_name` | VARCHAR(255) | - | No | - | Brief description of the item name. |
| `category` | VARCHAR(100) | - | No | - | Category (e.g., Electronics, Wallets & Keys). |
| `description` | TEXT | - | No | - | Description details (color, brand, serial number). |
| `location` | VARCHAR(255) | - | No | - | Place where item was found on campus. |
| `date_found` | DATE | - | No | - | Date item was recovered. |
| `image` | VARCHAR(255) | - | Yes | NULL | Filename of the uploaded image inside uploads/. |
| `status` | VARCHAR(50) | - | No | 'Available' | Current availability status (Available, Returned). |

---

### Table 4: `admins`
Stores the login credentials of university security personnel or department heads.
| Column Name | Data Type | Key Type | Null | Default / Extra | Description |
| :--- | :--- | :--- | :--- | :--- | :--- |
| `id` | INT | Primary Key | No | AUTO_INCREMENT | Administrative record ID. |
| `username` | VARCHAR(50) | Unique | No | - | Admin username for login panel. |
| `password` | VARCHAR(255) | - | No | - | Hashed password for admin. |
| `created_at` | TIMESTAMP | - | No | CURRENT_TIMESTAMP | Timestamp of creation. |

## 3. Relationships
- **One-to-Many Relationship**: A student can report multiple items. Therefore, `items.student_id` is a Foreign Key referencing `students.id`.
- If an admin reports a found item directly, it is logged in the `found_items` table directly, which lists administrative findings for the public gallery.
