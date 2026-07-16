# 06. User Manual - Campus Lost Property Management System

## 1. Accessing the System
Open your web browser and navigate to the project directory URL:
`http://localhost/CampusLostFound/` (or your configured local server address).

---

## 2. Navigating the Homepage
When the website loads, you will see a clean landing page split into three major areas:

### A. Navigation Bar (Top)
- **Logo (🔍 Campus Lost & Found Portal)**: Clicking this returns you to the home page from any other page.
- **Links**: Fast access to:
  - **Home**: Main landing layout.
  - **Found Items**: View all items that have been turned in.
  - **Student Login**: Portal access for registered students.
  - **Admin**: Login interface for administrative/security office staff.

### B. Hero Section (Middle)
- Displays the main greeting and system goals.
- Provides immediate Call-To-Action (CTA) buttons:
  - **Student Login**: Click to log in to your account.
  - **Create Account**: Redirects to the Registration form for new students.
  - **Browse Found Items**: Quickly check the list of items found on campus without signing in.

### C. Portal Cards (Bottom)
- **Student Portal Card**: Describes student options and has a direct login link.
- **View Found Items Card**: Shows options for searching and filtering found items.
- **Admin Dashboard Card**: Provides administrative pathways for verified office staff.

---

## 3. Student Registration Page
To register as a student:
1. Navigate to the **Student Registration Page** by clicking **Create Account** in the Home page Hero section, or clicking **Register** in the Student Login screen.
2. Fill in the required registration fields inside the centered card:
   - **Full Name**: Enter your complete name.
   - **Email Address**: Enter your official college email.
   - **Password**: Enter a secure password (minimum 6 characters).
   - **Confirm Password**: Retype the password to ensure there are no typos.
3. Click the **Register** button.
   - If fields are empty or invalid, warning validation indicators will guide you.
   - If the passwords do not match, an alert box will notify you on submission.
   - If the email is already registered, an error banner "Email is already registered" will appear.
   - If registration succeeds, a green banner **Registration Successful! Redirecting to login page...** will display and you will be automatically redirected to `login.php` in 2 seconds.
4. If you wish to abort registration, click **Back to Home** to return to the landing page.

---

## 4. Student Login Page
To log in as a student:
1. Navigate to **Student Login** from the Home page Navbar, Hero button, or Student Portal card.
2. Enter your credentials:
   - **Email Address**: The college email address you registered with.
   - **Password**: Your password.
3. Click **Login**.
   - If inputs are wrong, a red warning alert **Invalid Email or Password** will appear.
   - If inputs are valid, you are redirected to the secure **Student Dashboard**.

---

## 5. Student Dashboard & Navigation
Once logged in, the Student Dashboard displays:
- **Header**: Includes a greeting showing your name (e.g. *Welcome, Test Student!*).
- **Workspace Navigation Cards**:
  - **Report Lost Item**: Navigate to report a new lost item.
  - **View Found Items**: View a gallery of found items reported across campus.
  - **My Profile**: View profile settings (under development).
  - **Logout**: Safely log out of your session.

---

## 6. Logging Out
- Always click **Logout** or **Sign Out** from the Dashboard or top navbar before closing the browser, especially when accessing the system on shared library computers, to prevent session hijacking.
- Logging out destroys server-side data and redirects you back to the home landing page.

---

## 7. Adding Found Items (Admin Only)
Administrators can log newly found items by following these steps:
1. Open the **Add Found Item** page: `add_item.php` (accessible from the Admin Dashboard navigation links).
2. Enter the item details:
   - **Item Name**: Brief title of the item (e.g., *Red Leather Wallet*).
   - **Category**: Select the matching category from the dropdown list.
   - **Location Found**: Specify the room, building, or area where the item was recovered.
   - **Date Found**: Select the date of recovery.
   - **Item Image**: Select a JPG, JPEG, or PNG image file (under 2MB recommended).
   - **Description**: Add descriptions (e.g., *Contains college ID card, brand is Fossil*).
3. Click **Submit Item Record**.
   - If the file is not an image (e.g., a PDF), the system will display a red error banner.
   - On success, a green banner will confirm the listing, and the image will be uploaded, renamed, and stored.

---

## 8. Browsing & Searching Found Items
Anyone can browse found property details publicly:
1. Click **Found Items** from the top navigation bar or **Browse Found Items** on the home page.
2. The page lists all available items in a responsive grid.
3. Use the **Search Keyword** input box to enter search words (e.g., *Library*, *iPhone*).
4. Click **Search** to filter matching items. The search covers item names, categories, and locations.
5. Click **Clear** to remove search filters and view all listings again.

---

## 9. Managing Listings (Admin Only)
Administrators can manage listed property via the management table in `edit_item.php`:
- **Mark Returned**: Click **Mark Returned** to change status dynamically. This changes the status badge from a green *Available* to a gray *Returned* capsule.
- **Edit**: Click **Edit** to open the details form. Modify text inputs, change status, or upload a new image to overwrite the previous file.
- **Delete**: Click **Delete** to delete a listing. A confirmation dialog will pop up. Confirming deletes the database row and deletes the image file from the server storage.
