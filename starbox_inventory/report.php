<?php
// Database connection
$host = 'localhost'; 
$user = 'root'; 
$pass = ''; 
$db = 'starbox_db';
$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Initialize report data
$reportData = [];
$reportType = '';

// Check if it's an AJAX request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $reportType = $_POST['report_type'];
    ob_start(); // Start output buffering to capture the HTML

    switch ($reportType) {
        case 'stock_transactions':
            $sql = "SELECT st.transaction_id, p.product_name, st.quantity, st.transaction_type, st.transaction_date, s.first_name, s.last_name 
                    FROM stock_transactions st 
                    JOIN product p ON st.product_id = p.product_id 
                    JOIN supplier s ON p.supplier_id = s.supplier_id";
            $result = $conn->query($sql);
            $reportData = $result->fetch_all(MYSQLI_ASSOC);
            break;

        case 'added_items':
            $sql = "SELECT p.product_id, p.product_name, p.price, p.quantity, s.first_name, s.last_name, p.date_added 
                    FROM product p 
                    JOIN supplier s ON p.supplier_id = s.supplier_id 
                    WHERE p.quantity > 0";
            $result = $conn->query($sql);
            $reportData = $result->fetch_all(MYSQLI_ASSOC);
            break;

        case 'added_suppliers':
            $sql = "SELECT * FROM supplier";
            $result = $conn->query($sql);
            $reportData = $result->fetch_all(MYSQLI_ASSOC);
            break;
    }

    // Generate report HTML
    if (!empty($reportData)) {
        echo '<h2>' . ucfirst(str_replace('_', ' ', $reportType)) . ' Report</h2>';
        echo '<table border="1">';
        echo '<thead><tr>';
        
        if ($reportType == 'stock_transactions') {
            echo '<th>Transaction ID</th><th>Product Name</th><th>Quantity</th><th>Stock Type(in or out)</th><th>Transaction Date</th><th>Added By</th>';
        } elseif ($reportType == 'added_items') {
            echo '<th>Product ID</th><th>Product Name</th><th>Price</th><th>Quantity</th><th>Supplier</th><th>Date Added</th>';
        } elseif ($reportType == 'added_suppliers') {
            echo '<th>Supplier ID</th><th>Email</th><th>First Name</th><th>Last Name</th><th>User Type</th>';
        } else {
            echo '<th>Log ID</th><th>Action</th><th>Item ID</th><th>Timestamp</th>';
        }

        echo '</tr></thead><tbody>';
        
        foreach ($reportData as $row) {
            echo '<tr>';
            foreach ($row as $col) {
                echo '<td>' . htmlspecialchars($col) . '</td>';
            }
            echo '</tr>';
        }

        echo '</tbody></table>';
    } else {
        echo '<p>No data available for this report type.</p>';
    }

    // Send the output buffer content
    $output = ob_get_clean();
    echo $output;
}

// Close the connection
$conn->close();
?>

