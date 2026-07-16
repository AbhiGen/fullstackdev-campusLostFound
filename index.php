<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Amrita Lost and Found Portal</title>
    
    <!-- Import Font Awesome Icons CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Link to the global stylesheet -->
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <!-- 1. Navigation Bar Section -->
    <header class="navbar">
        <div class="nav-container">
            <a href="index.php" class="nav-logo">
                <img src="https://dt19wmacpi047.cloudfront.net/wp-content/uploads/2023/07/Amrita-Vishwa-Vidyapeetham-Logo.png" alt="Amrita Vishwa Vidyapeetham Logo" style="height: 40px; margin-right: 10px; vertical-align: middle;"> Amrita Lost and Found Portal
            </a>
            <nav>
                <ul class="nav-links">
                    <li><a href="index.php" class="nav-link"><i class="fa-solid fa-house"></i> Home</a></li>
                    <li><a href="login.php" class="nav-link"><i class="fa-solid fa-graduation-cap"></i> Student Login</a></li>
                    <li><a href="admin_login.php" class="nav-link"><i class="fa-solid fa-lock"></i> Admin Login</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- 2. Hero Section -->
    <section class="hero">
        <div class="hero-container fade-in">
            <!-- Badge highlighting context -->
            <span class="hero-badge">Amrita Lost and Found Portal</span>
            
            <!-- Principal heading of the system -->
            <h1 class="hero-title">Lost something?<br>We help you find it.</h1>
            
            <!-- Small engaging description -->
            <p class="hero-subtitle">
                The central hub for students and administration to report lost belongings, view recovered items, and facilitate returns smoothly.
            </p>
            
            <!-- Primary Action Buttons -->
            <div class="btn-group">
                <a href="login.php" class="btn btn-primary"><i class="fa-solid fa-right-to-bracket"></i> Student Login</a>
                <a href="register.php" class="btn btn-secondary"><i class="fa-solid fa-user-plus"></i> Create Account</a>
                <a href="found_items.php" class="btn btn-outline"><i class="fa-solid fa-magnifying-glass"></i> Browse Found Items</a>
            </div>
        </div>
    </section>

    <!-- 3. Portal / Feature Cards Section -->
    <main class="main-content">
        <!-- Section Header -->
        <div class="section-header">
            <h2 class="section-title">How can we help you today?</h2>
            <p class="section-subtitle">Select a portal below to get started</p>
        </div>

        <!-- Grid layout for the feature cards -->
        <div class="card-grid fade-in">
            
            <!-- Card 1: Student Workspace -->
            <div class="card">
                <div class="card-icon"><i class="fa-solid fa-graduation-cap" style="color: var(--primary-color);"></i></div>
                <h3 class="card-title">Student Portal</h3>
                <p class="card-text">
                    Log in or register to submit detailed reports of items you have lost, track claim statuses, and claim ownership of found items.
                </p>
                <div class="btn-group" style="width: 100%;">
                    <a href="login.php" class="btn btn-primary" style="width: 100%;"><i class="fa-solid fa-right-to-bracket"></i> Access Portal</a>
                </div>
            </div>

            <!-- Card 2: Found Items Gallery -->
            <div class="card">
                <div class="card-icon"><i class="fa-solid fa-box-archive" style="color: #f59e0b;"></i></div>
                <h3 class="card-title">View Found Items</h3>
                <p class="card-text">
                    Browse the latest items found on campus, filtered by category and location, before logging in to claim them.
                </p>
                <div class="btn-group" style="width: 100%;">
                    <a href="found_items.php" class="btn btn-secondary" style="width: 100%;"><i class="fa-solid fa-eye"></i> View Gallery</a>
                </div>
            </div>

            <!-- Card 3: Administration Panel -->
            <div class="card">
                <div class="card-icon"><i class="fa-solid fa-shield-halved" style="color: #10b981;"></i></div>
                <h3 class="card-title">Admin Dashboard</h3>
                <p class="card-text">
                    For college office personnel and security staff to manage listings, approve claims, and update statuses of found assets.
                </p>
                <div class="btn-group" style="width: 100%;">
                    <a href="admin_login.php" class="btn btn-outline" style="width: 100%;"><i class="fa-solid fa-lock"></i> Admin Login</a>
                </div>
            </div>

        </div>
    </main>

    <!-- 4. Footer Section -->
    <footer class="footer">
        <div class="footer-container">
            <span class="footer-logo"><i class="fa-solid fa-magnifying-glass"></i> Amrita Lost and Found Portal</span>
            
            <!-- Footer links -->
            <ul class="footer-nav">
                <li><a href="index.php" class="footer-link">Home</a></li>
                <li><a href="found_items.php" class="footer-link">Browse Items</a></li>
                <li><a href="login.php" class="footer-link">Student Login</a></li>
                <li><a href="admin_login.php" class="footer-link">Administrative Panel</a></li>
            </ul>
            
            <!-- Copyright information -->
            <div class="footer-copyright">
                &copy; 2026 Amrita Lost and Found Portal. All rights reserved.
            </div>
        </div>
    </footer>

</body>
</html>