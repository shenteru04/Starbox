<?php
// Database connection details
$servername = "localhost"; // Database host
$username = "root"; // Database username
$password = ""; // Database password
$dbname = "starbox_db"; // Database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Initialize users array for suppliers
$suppliers = [];
$sql = "SELECT * FROM supplier"; // Fetch suppliers only
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $suppliers[] = $row;
    }
}

// Handle form submissions for adding/updating/deleting suppliers
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $user_type = 'supplier'; // Set user type to supplier

    // Table and ID column for suppliers
    $table = 'supplier';
    $id_column = 'supplier_id';

    // Add or Update supplier
    if ($action === 'add' || $action === 'update') {
        $first_name = $_POST['first_name'] ?? '';
        $last_name = $_POST['last_name'] ?? ''; 
        $email = $_POST['email'] ?? '';

        if ($action === 'add') {
            // Insert new supplier
            $stmt = $conn->prepare("INSERT INTO $table (first_name, last_name, email, user_type) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $first_name, $last_name, $email, $user_type);

        } elseif ($action === 'update') {
            $id = $_POST['id'] ?? 0; // Ensure the correct ID is being used
            if ($id > 0) { // Ensure valid ID
                // Update supplier details for the specific supplier
                $stmt = $conn->prepare("UPDATE $table SET first_name = ?, last_name = ?, email = ?, user_type = ? WHERE $id_column = ?");
                $stmt->bind_param("ssssi", $first_name, $last_name, $email, $user_type, $id);
            } else {
                echo "Invalid supplier ID.";
                exit();
            }
        }

        // Execute the statement and check for errors
        if ($stmt->execute()) {
            echo "Supplier added/updated successfully.";
        } else {
            echo "Error: " . $stmt->error;
        }
        $stmt->close();
    }

    // Delete supplier
    if ($action === 'delete') {
        $id = $_POST['id'] ?? 0;
        if ($id > 0) { // Ensure valid ID
            $stmt = $conn->prepare("DELETE FROM $table WHERE $id_column = ?");
            $stmt->bind_param("i", $id);
            if ($stmt->execute()) {
                echo "Supplier deleted successfully.";
            } else {
                echo "Error: " . $stmt->error;
            }
            $stmt->close();
        } else {
            echo "Invalid supplier ID.";
        }
    }

    // Redirect to the same page to refresh the supplier list
    header("Location: manage_user.php");
    exit();
}

// Close connection
$conn->close();
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Suppliers</title>
    <link rel="stylesheet" href="manage_user.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>Supplier Management</h1>
            <nav>
                <ul class="navbar">
                    <li><a href="admin_dashboard.php">Dashboard</a></li>
                </ul>
            </nav>
        </header>

        <main>
            <section class="add-user">
                <h2>Add or Update Supplier</h2>
                <form method="POST" id="user-form">
                    <input type="hidden" name="id" id="user-id">
                    <input type="text" name="first_name" id="user-first-name" placeholder="First Name" required>
                    <input type="text" name="last_name" id="user-last-name" placeholder="Last Name" required>
                    <input type="email" name="email" id="user-email" placeholder="Email" required>
                    <input type="hidden" name="user_type" value="supplier">
                    <button type="submit" name="action" value="add">Add Supplier</button>
                </form>
            </section>

            <!-- Supplier List -->
            <section class="user-list">
                <h2>Registered Suppliers</h2>
                <ul>
                    <?php foreach ($suppliers as $supplier): ?>
                        <li>
                            <?php echo htmlspecialchars($supplier['first_name']) . ' ' . htmlspecialchars($supplier['last_name']) . ' - ' . htmlspecialchars($supplier['email']); ?>
                            <button onclick="editUser(<?php echo $supplier['supplier_id']; ?>, '<?php echo htmlspecialchars($supplier['first_name'], ENT_QUOTES); ?>', '<?php echo htmlspecialchars($supplier['last_name'], ENT_QUOTES); ?>', '<?php echo htmlspecialchars($supplier['email'], ENT_QUOTES); ?>')">Edit</button>
                            <form method="POST" style="display:inline;">
                                <input type="hidden" name="id" value="<?php echo $supplier['supplier_id']; ?>">
                                <button type="submit" name="action" value="delete" onclick="return confirm('Are you sure you want to delete this supplier?')">Delete</button>
                            </form>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </section>
        </main>
<br><br>
        <footer>
        <p>&copy; 2024 Star Box Inventory System. All Rights Reserved.</p>
        </footer>
    </div>

    <script>
        function editUser(id, first_name, last_name, email) {
            document.getElementById('user-id').value = id;
            document.getElementById('user-first-name').value = first_name;
            document.getElementById('user-last-name').value = last_name;
            document.getElementById('user-email').value = email;
            document.querySelector('button[type="submit"][value="add"]').innerText = 'Update Supplier';
            document.querySelector('button[type="submit"][value="add"]').setAttribute('name', 'action');
            document.querySelector('button[type="submit"][value="add"]').setAttribute('value', 'update');
        }
    </script>
</body>
</html>
