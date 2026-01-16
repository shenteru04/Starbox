<?php
// Database connection setup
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

// Initialize result variable
$results = [];
$query = "";

// Check if query parameter is set
if (isset($_GET['query'])) {
    $query = strtolower($_GET['query']);
    $search_term = '%' . $query . '%';

    // Handle different queries (product, supplier, etc.)
    if ($query === 'product') {
        $product_sql = "SELECT product_id, product_name AS name, price, quantity, 'Product' AS type 
                        FROM product";
        $product_result = $conn->query($product_sql);
        while ($row = $product_result->fetch_assoc()) {
            $results[] = $row;
        }
    }
    elseif ($query === 'supplier') {
        $supplier_sql = "SELECT supplier_id, CONCAT(first_name,' ',last_name) AS name, email AS em, NULL AS price, NULL AS quantity, 'Supplier' AS type 
                         FROM supplier";
        $supplier_result = $conn->query($supplier_sql);
        while ($row = $supplier_result->fetch_assoc()) {
            $results[] = $row;
        }
    }
    elseif ($query === 'material') {
        $material_sql = "SELECT p.product_id, p.product_name AS name, p.price, p.quantity, c.category_name AS category, 'Product' AS type 
                         FROM product p
                         JOIN category c ON p.category_id = c.category_id
                         WHERE LOWER(c.category_name) = 'material'";
        $material_result = $conn->query($material_sql);
        while ($row = $material_result->fetch_assoc()) {
            $results[] = $row;
        }
    }
    elseif ($query === 'ingredient') {
        $ingredient_sql = "SELECT p.product_id, p.product_name AS name, p.price, p.quantity, c.category_name AS category, 'Product' AS type 
                           FROM product p
                           JOIN category c ON p.category_id = c.category_id
                           WHERE LOWER(c.category_name) = 'ingredient'";
        $ingredient_result = $conn->query($ingredient_sql);
        while ($row = $ingredient_result->fetch_assoc()) {
            $results[] = $row;
        }
    }
    elseif ($query === 'all') {
        // Fetch all products
        $all_products_sql = "SELECT product_id, product_name AS name, price, quantity, 'Product' AS type 
                             FROM product";
        $all_products_result = $conn->query($all_products_sql);
        while ($row = $all_products_result->fetch_assoc()) {
            $results[] = $row;
        }

        // Fetch all suppliers
        $all_suppliers_sql = "SELECT supplier_id, CONCAT(first_name,' ',last_name) AS name, email AS em, NULL AS price, NULL AS quantity, 'Supplier' AS type 
                              FROM supplier";
        $all_suppliers_result = $conn->query($all_suppliers_sql);
        while ($row = $all_suppliers_result->fetch_assoc()) {
            $results[] = $row;
        }
    }
    else {
        // Handle product search
        $product_sql = "SELECT p.product_id, p.product_name AS name, p.price, p.quantity, 'Product' AS type 
                        FROM product p 
                        JOIN category c ON p.category_id = c.category_id
                        WHERE LOWER(p.product_name) LIKE ? OR LOWER(c.category_name) LIKE ?";
        $product_stmt = $conn->prepare($product_sql);
        $product_stmt->bind_param('ss', $search_term, $search_term);
        $product_stmt->execute();
        $product_result = $product_stmt->get_result();
        while ($row = $product_result->fetch_assoc()) {
            $results[] = $row;
        }

        // Handle supplier search
        $supplier_sql = "SELECT supplier_id, CONCAT(first_name,' ',last_name) AS name, email AS em, NULL AS price, NULL AS quantity, 'Supplier' AS type 
                         FROM supplier 
                         WHERE LOWER(first_name) LIKE ? OR LOWER(last_name) LIKE ? OR LOWER(CONCAT(first_name, ' ', last_name)) LIKE ?";
        $supplier_stmt = $conn->prepare($supplier_sql);
        $supplier_stmt->bind_param('sss', $search_term, $search_term, $search_term);
        $supplier_stmt->execute();
        $supplier_result = $supplier_stmt->get_result();
        while ($row = $supplier_result->fetch_assoc()) {
            $results[] = $row;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory Search</title>
    <link rel="stylesheet" href="search.css">
</head>
<body>
    <header>
    <!-- Search Section -->
    <div class="title-container">
        <img src="inventory.png" alt="Search Icon" class="title-image">
        <h1>Search in Inventory</h1>
    </div>
    <section class="dashboard-search">
    <ul class="navbar">
            <li><a href="admin_dashboard.php">Dashboard</a></li>
        </ul>
        <div class="search-container container mt-4">
            <form class="d-flex" action="search.php" method="GET">
                <input class="form-control me-2" type="search" name="query" placeholder="Search supplier or product..." aria-label="Search" required style="width: 200px;">
                <button class="btn btn-outline-success" type="submit">Search</button>
            </form>
        </div>
    </section>
    </header>
    <!-- Results Table Section -->
    <section class="dashboard-results container mt-4">
        <?php if (!empty($results)): // Check if there are results ?>
            <table class="table table-dark table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Type</th>
                        <th>Details</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($results as $row): ?>
                    <tr>
                        <td>
                            <?php
                            if ($row['type'] === 'Supplier') {
                                echo isset($row['supplier_id']) ? htmlspecialchars($row['supplier_id']) : 'N/A';
                            } else {
                                echo isset($row['product_id']) ? htmlspecialchars($row['product_id']) : 'N/A';
                            }
                            ?>
                        </td>
                        <td><?php echo htmlspecialchars($row['name']); ?></td>
                        <td><?php echo htmlspecialchars($row['type']); ?></td>
                        <td>
                            <?php
                            if ($row['type'] === 'Supplier') {
                                echo "Supplier: " . htmlspecialchars($row['name']) . " | Email: " . htmlspecialchars($row['em']);
                            } else {
                                echo "Price: ₱" . htmlspecialchars($row['price']) . " | Quantity: " . htmlspecialchars($row['quantity']);
                            }
                            ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>No results found for '<?php echo htmlspecialchars($query); ?>'.</p>
        <?php endif; ?>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+ujWfTk5o5Ib47j+gkLsEEZ9hBPJr" crossorigin="anonymous"></script>

    <footer>
        <p>&copy; 2024 Star Box Inventory System. All Rights Reserved.</p>
    </footer>
</body>
</html>
