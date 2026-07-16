<?php
/**
 * phpconnect.php - Simple Database Operations Demonstration
 * 
 * This script demonstrates the core concepts of "Frontend Scripting & Simple Web Server Functions"
 * by performing basic CRUD (Create, Read) operations on a MySQL database using PHP and HTML.
 */

// --- 1. DATABASE CONFIGURATION & CONNECTION ---
$host = "localhost";
$username = "root";
$password = "";
$database = "campus_lost_found";

// Create connection using PHP's built-in mysqli extension
$conn = mysqli_connect($host, $username, $password, $database);

// Check if the connection was successful
if (!$conn) {
    // If connection failed, stop execution and output the error
    die("Database connection failed: " . mysqli_connect_error());
}

// --- 2. HANDLING FORM SUBMISSION (INSERT OPERATION) ---
$message = ""; // Variable to hold success/error feedback messages
if (isset($_POST["submit_item"])) {
    // Retrieve and sanitize user inputs to prevent basic scripts injection
    $item_name = htmlspecialchars(trim($_POST["item_name"]));
    $category = htmlspecialchars(trim($_POST["category"]));
    $location = htmlspecialchars(trim($_POST["location"]));
    $date_found = htmlspecialchars(trim($_POST["date_found"]));
    $description = htmlspecialchars(trim($_POST["description"]));

    // SQL query to insert data into the 'found_items' table
    // Note: status is set to 'Available' by default
    $insert_sql = "INSERT INTO found_items (item_name, category, description, location, date_found, status) 
                   VALUES ('$item_name', '$category', '$description', '$location', '$date_found', 'Available')";

    // Execute the query
    if (mysqli_query($conn, $insert_sql)) {
        $message = "<div style='color: green; padding: 10px; border: 1px solid green; margin-bottom: 15px;'>
                        New item reported successfully!
                    </div>";
    } else {
        $message = "<div style='color: red; padding: 10px; border: 1px solid red; margin-bottom: 15px;'>
                        Error inserting record: " . mysqli_error($conn) . "
                    </div>";
    }
}

// --- 3. RETRIEVING DATA FROM DATABASE (SELECT OPERATION) ---
$select_sql = "SELECT id, item_name, category, location, date_found, status FROM found_items ORDER BY id DESC";
$result = mysqli_query($conn, $select_sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simple PHP Connect Demo</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f7f6;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 800px;
            background: white;
            padding: 20px;
            margin: auto;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.05);
        }
        h2, h3 {
            color: #333;
        }
        .form-group {
            margin-bottom: 15px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        input[type="text"], input[type="date"], select, textarea {
            width: 100%;
            padding: 8px;
            box-sizing: border-box;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        button {
            background-color: #2563eb;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        button:hover {
            background-color: #1d4ed8;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Demo Page: PHP and HTML Database Integration</h2>
    <p>This simple page communicates with the <strong>campus_lost_found</strong> MySQL database.</p>

    <!-- Display success or error feedback messages -->
    <?php echo $message; ?>

    <!-- Form Section: Inserting Data -->
    <div style="background-color: #fafafa; padding: 15px; border-radius: 6px; border: 1px solid #eee; margin-bottom: 30px;">
        <h3>Add Found Item (Insert Query Demo)</h3>
        <form method="POST" action="">
            <div class="form-group">
                <label for="item_name">Item Name:</label>
                <input type="text" id="item_name" name="item_name" required placeholder="E.g., Blue Backpack">
            </div>
            <div class="form-group">
                <label for="category">Category:</label>
                <select id="category" name="category" required>
                    <option value="Electronics">Electronics</option>
                    <option value="Wallets & Keys">Wallets & Keys</option>
                    <option value="Books">Books</option>
                    <option value="Others">Others</option>
                </select>
            </div>
            <div class="form-group">
                <label for="location">Location Found:</label>
                <input type="text" id="location" name="location" required placeholder="E.g., Library Block A">
            </div>
            <div class="form-group">
                <label for="date_found">Date Found:</label>
                <input type="date" id="date_found" name="date_found" required>
            </div>
            <div class="form-group">
                <label for="description">Brief Description:</label>
                <textarea id="description" name="description" rows="2" placeholder="E.g., Leather wallet with some college cards..."></textarea>
            </div>
            <button type="submit" name="submit_item">Insert Into Database</button>
        </form>
    </div>

    <!-- Gallery/Table Section: Retrieving Data -->
    <h3>Browse Found Items (Select Query Demo)</h3>
    <?php if ($result && mysqli_num_rows($result) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Item Name</th>
                    <th>Category</th>
                    <th>Location Found</th>
                    <th>Date Found</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?php echo $row["id"]; ?></td>
                        <td><?php echo htmlspecialchars($row["item_name"]); ?></td>
                        <td><?php echo htmlspecialchars($row["category"]); ?></td>
                        <td><?php echo htmlspecialchars($row["location"]); ?></td>
                        <td><?php echo htmlspecialchars($row["date_found"]); ?></td>
                        <td><strong><?php echo htmlspecialchars($row["status"]); ?></strong></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No found items in the database yet.</p>
    <?php endif; ?>
</div>

</body>
</html>
<?php
// Close database connection
mysqli_close($conn);
?>
