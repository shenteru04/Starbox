<?php
session_start();

error_reporting(E_ALL);
ini_set('display_errors', 1);  // Enable error reporting for debugging

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "starbox_db";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect and sanitize input
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $password = $_POST['password'];

    // Check in the 'admin' table first
    $sql_admin = "SELECT * FROM admin_user WHERE email = ?";
    $stmt_admin = $conn->prepare($sql_admin);
    $stmt_admin->bind_param("s", $email);
    $stmt_admin->execute();
    $result_admin = $stmt_admin->get_result();

    // Check if user exists in the 'admin' table
    if ($result_admin->num_rows > 0) {
        $admin = $result_admin->fetch_assoc();

        // Verify password
        if (password_verify($password, $admin['password'])) {
            // Store session details
            $_SESSION['user_id'] = $admin['id'];
            $_SESSION['email'] = $admin['email'];
            $_SESSION['user_type'] = 'Admin';

            // Debugging check
            echo "Redirecting to admin dashboard...";
            
            // Redirect to admin dashboard
            header("Location: admin_dashboard.php");
            exit();  // Make sure to stop further script execution
        } else {
            echo "Invalid password for admin.";
        }
    } else {
        // If not found in 'admin', check in 'supplier' table
        $sql_supplier = "SELECT * FROM supplier WHERE email = ?";
        $stmt_supplier = $conn->prepare($sql_supplier);
        $stmt_supplier->bind_param("s", $email);
        $stmt_supplier->execute();
        $result_supplier = $stmt_supplier->get_result();

        if ($result_supplier->num_rows > 0) {
            $supplier = $result_supplier->fetch_assoc();

            // Verify password
            if (password_verify($password, $supplier['password'])) {
                // Store session details
                $_SESSION['user_id'] = $supplier['id'];
                $_SESSION['email'] = $supplier['email'];
                $_SESSION['user_type'] = 'Supplier';

                // Debugging check
                echo "Redirecting to supplier dashboard...";
                
                // Redirect to supplier dashboard
                header("Location: supplier_dashboard.php");
                exit();  // Make sure to stop further script execution
            } else {
                echo "Invalid password for supplier.";
            }
        } else {
            echo "No user found with this email.";
        }
    }

    // Close the prepared statements
    $stmt_admin->close();
    $stmt_supplier->close();
}
// Close connection
$conn->close();
?>