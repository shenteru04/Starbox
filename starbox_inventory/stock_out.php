<?php
session_start();

// Enable output buffering
ob_start();

if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "starbox_db";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle stock out request
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['stock_out'])) {
    $productId = intval($_POST['product_id']); // Get product_id directly from the dropdown
    $quantity = intval($_POST['quantity']);
    $transactionDate = date('Y-m-d H:i:s');

    // Insert the stock transaction (stock out)
    $insertStockSql = "INSERT INTO stock_transactions (product_id, transaction_type, quantity, transaction_date) 
                       VALUES (?, 'out', ?, ?)";
    $stmt = $conn->prepare($insertStockSql);
    $stmt->bind_param("iis", $productId, $quantity, $transactionDate);

    if ($stmt->execute()) {
        // Update the product's quantity in the product table
        $updateProductSql = "UPDATE product SET quantity = quantity - ? WHERE product_id = ?";
        $stmt = $conn->prepare($updateProductSql);
        $stmt->bind_param("ii", $quantity, $productId);
        
        if ($stmt->execute()) {
            // Redirect to ad_inventory.php
            header("Location: ad_inventory.php");
            exit();
        } else {
            echo "Error updating product quantity: " . $stmt->error;
        }
    } else {
        echo "Error removing stock: " . $stmt->error;
    }
}

$conn->close();

// Flush the output buffer
ob_end_flush();
?>
