# 07. Project Report - Campus Lost Property Management System

## 1. Project Overview
- **Project Name**: Campus Lost Property Management System
- **Technologies Used**: HTML5, CSS3 (CSS Grid & Flexbox, Google Fonts), PHP, MySQL.
- **Goal**: To establish a modern web application that manages claims, lost postings, and verified returns on a college campus.

## 2. System Architecture
The application uses a client-server architecture model.
- **Client Side**: Responsive web browser interface styled using custom CSS stylesheet.
- **Server Side**: Apache server handling PHP request logic.
- **Database**: MySQL relational database holding student registry, item lists, and administrator tables.

## 3. Development Phases
- **Phase 1: Project Setup (Completed)**: Created folder structure (`css/`, `uploads/`, `images/`), initialized database logic (`db.php`), and created routing anchors.
- **Phase 2: Home Page (Completed)**: Designed a premium landing page (`index.php`) and a global CSS stylesheet (`style.css`) incorporating responsive layout grids, responsive media queries, interactive hover transitions, and typography imports.
- **Phase 3: Student Registration (Completed)**:
  - Form layout developed inside a centered card component using new CSS utility classes.
  - Implemented client-side validations (required inputs, email pattern verification, password match JS trigger).
  - Implemented server-side validations using PHP and SQL querying via MySQLi prepared statements.
  - Hashed password records securely using `password_hash()` default settings before writing data to `students` database.
  - Built an automatic Javascript redirect targeting `login.php` running on a 2-second timeout window upon successful signup.
- **Phase 4: Student Login & Sessions (Completed)**:
  - Developed `login.php` utilizing MySQLi prepared statements to select active student credentials safely.
  - Configured secure verification using `password_verify()` against bcrypt database hashes.
  - Initialized PHP Session tracking (`session_start()`) holding variables `student_id`, `student_name`, and `student_email` upon success.
- **Phase 5: Secure Student Dashboard (Completed)**:
  - Formulated `student_dashboard.php` incorporating page authentication shields to redirect unauthenticated users back to `login.php`.
  - Added a dashboard layout showing the student's name dynamically using safe escaping (`htmlspecialchars()`).
  - Added a responsive 4-card workspace grid linking key user modules.
- **Phase 6: Session Termination (Completed)**:
  - Formulated `logout.php` to clear all variables via `session_unset()` and dismantle active server files via `session_destroy()`.
- **Phase 7: Found Items Administration (Completed)**:
  - **Administrative Creation (`add_item.php`)**: Secure form allowing admins to insert new found records with location details, date, category, and image upload.
  - **MIME Image Filters**: File transfer validation verifying extensions (`.jpg`, `.jpeg`, `.png`) and employing epoch renaming (`time() . "_" . $filename`) to prevent overlaps. Saved uploads to `uploads/` folder.
  - **Public Search & Gallery (`found_items.php`)**: Public grid displaying listed items with Available (green) and Returned (gray) status badges. Integrated a keyword search field using prepared statements with SQL `LIKE` queries.
  - **Listing Management Table (`edit_item.php`)**: Consolidated table listing all items with actions to edit, mark returned directly, or delete.
  - **Listing Deletion (`delete_item.php`)**: Prepared statement executing row deletion and cleaning server storage by deleting files with `unlink()`.
- **Phase 8: UI Overhaul & Metrics Dashboard (Completed - Module 9)**:
  - **Admin Dashboard Statistics (`admin_dashboard.php`)**: Secure admin dashboard featuring 4 live metrics cards (Total Lost Reports, Total Found Items, Returned Items, Available Items) computed using SQL aggregate `COUNT()` queries.
  - **Consistent UI Overhaul**: Standardized font mappings, responsive forms, and admin management tables across the application.
  - **Font Awesome Integration**: Integrated Font Awesome CDN icons onto headers, navigations, form indicators, list items, grids, and action buttons.
  - **Load Animations**: Added subtle transitions (`fade-in`) on page headers, cards, grids, and tables for an interactive aesthetic.

---

## 4. Visual Layout Specifications
- **Base Typography**: `Inter` Google font for modern UI look.
- **Theme Palette**:
  - Primary color: `#2563EB` (Professional Blue)
  - Background: `#F5F7FA` (Light clean background)
  - Card background: `#FFFFFF` (Pure white)
  - Text color: `#1F2937` (Dark slate gray for high accessibility contrast)
- **Breakpoints**: Mobile responsive layouts trigger automatically at `<768px`.
