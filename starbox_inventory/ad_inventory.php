<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['email'])) {
    header("Location: login.php");  // Redirect to login page if not logged in
    exit();
}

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

// Initialize variables to hold added product details
$addedProduct = null;

// Function to check and return category ID
function getCategoryId($conn, $categoryName) {
    $categoryCheckSql = "SELECT category_id FROM category WHERE category_name = ?";
    $stmt = $conn->prepare($categoryCheckSql);
    $stmt->bind_param("s", $categoryName);
    $stmt->execute();
    return $stmt->get_result();
}

// Function to insert a new category
function insertCategory($conn, $categoryName) {
    $insertCategorySql = "INSERT INTO category (category_name) VALUES (?)";
    $stmt = $conn->prepare($insertCategorySql);
    $stmt->bind_param("s", $categoryName);
    if ($stmt->execute()) {
        return $conn->insert_id; // Get the new category ID
    }
    return null; // Return null if insertion fails
}

// Handle product addition
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_product'])) {
    $productName = htmlspecialchars(trim($_POST['product_name']));
    $productCategory = htmlspecialchars(trim($_POST['category_id']));
    $productPrice = floatval($_POST['price']);
    $productQuantity = intval($_POST['quantity']);
    $supplierId = intval($_POST['supplier_id']);
    $dateAdded = date('Y-m-d H:i:s');

    // Check if the category exists
    $categoryResult = getCategoryId($conn, $productCategory);

    if ($categoryResult->num_rows > 0) {
        // Get the existing category ID
        $categoryRow = $categoryResult->fetch_assoc();
        $categoryId = $categoryRow['category_id'];
    } else {
        // Insert the new category
        $categoryId = insertCategory($conn, $productCategory);
        if (!$categoryId) {
            echo "Error adding category: " . $stmt->error;
            exit(); // Stop execution on error
        }
    }

    // Insert the new product into the `product` table
    $insertProductSql = "INSERT INTO product (product_name, category_id, price, quantity, supplier_id, date_added) 
                         VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($insertProductSql);
    $stmt->bind_param("sidiis", $productName, $categoryId, $productPrice, $productQuantity, $supplierId, $dateAdded);

    if ($stmt->execute()) {
        // Fetch the newly added product details
        $addedProductId = $conn->insert_id;
        $addedProductQuery = "SELECT product_name, category_id, price, quantity, supplier_id, date_added FROM product WHERE product_id = ?";
        $stmt = $conn->prepare($addedProductQuery);
        $stmt->bind_param("i", $addedProductId);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $addedProduct = $result->fetch_assoc();
        }
    } else {
        echo "Error adding product: " . $stmt->error;
    }
}

// Handle product deletion
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['delete_product'])) {
    $productId = intval($_POST['product_id']);
    $deleteProductSql = "DELETE FROM product WHERE product_id = ?";
    $stmt = $conn->prepare($deleteProductSql);
    $stmt->bind_param("i", $productId);
    
    if ($stmt->execute()) {
        echo "<script>alert('Product deleted successfully.');</script>";
    } else {
        echo "Error deleting product: " . $stmt->error;
    }
}

// Handle product update
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_product'])) {
    $productId = intval($_POST['product_id']);
    $productName = htmlspecialchars(trim($_POST['product_name']));
    $productCategory = htmlspecialchars(trim($_POST['category_id']));
    $productPrice = floatval($_POST['price']);
    $productQuantity = intval($_POST['quantity']);
    $supplierId = intval($_POST['supplier_id']);
    $dateAdded = date('Y-m-d H:i:s');

    // Check if the category exists
    $categoryResult = getCategoryId($conn, $productCategory);

    if ($categoryResult->num_rows > 0) {
        $categoryRow = $categoryResult->fetch_assoc();
        $categoryId = $categoryRow['category_id'];
    } else {
        // Insert the new category
        $categoryId = insertCategory($conn, $productCategory);
        if (!$categoryId) {
            echo "Error adding category: " . $stmt->error;
            exit();
        }
    }

    // Update the product in the `product` table
    $updateProductSql = "UPDATE product SET product_name = ?, category_id = ?, price = ?, quantity = ?, supplier_id = ?, date_added = ? WHERE product_id = ?";
    $stmt = $conn->prepare($updateProductSql);
    $stmt->bind_param("sidiiii", $productName, $categoryId, $productPrice, $productQuantity, $supplierId, $dateAdded, $productId);
    
    if ($stmt->execute()) {
        echo "<script>alert('Product updated successfully.');</script>";
    } else {
        echo "Error updating product: " . $stmt->error;
    }
}

// Fetch suppliers from the database
$suppliers = [];
$sql = "SELECT supplier_id, CONCAT(first_name, ' ', last_name) AS supplier_name FROM supplier";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $suppliers[] = $row;
    }
}

// Fetch all products for inventory display, including the date added
$inventoryItems = [];
$inventoryQuery = "SELECT p.product_id, p.product_name, c.category_name, p.price, p.quantity, 
                   CONCAT(s.first_name, ' ', s.last_name) AS supplier_name, p.date_added
                   FROM product p
                   JOIN category c ON p.category_id = c.category_id
                   JOIN supplier s ON p.supplier_id = s.supplier_id";
$inventoryResult = $conn->query($inventoryQuery);

if ($inventoryResult->num_rows > 0) {
    while ($row = $inventoryResult->fetch_assoc()) {
        $inventoryItems[] = $row;
    }
}

// Close the connection
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Product</title>
    <link rel="stylesheet" href="ad_inventory.css">
    <script>
        // Ensure the "Update Product" button is hidden by default
        document.addEventListener('DOMContentLoaded', function() {
            document.getElementById('update_product').style.display = 'none'; // Hide update button by default
            document.getElementById('add_product').style.display = 'inline';  // Show add product button
        });

        // Function to fill the form with the product data for updating
        function fillUpdateForm(product) {
            document.getElementById('product_name').value = product.product_name;
            document.getElementById('category_id').value = product.category_name;
            document.getElementById('price').value = product.price;
            document.getElementById('quantity').value = product.quantity;
            document.getElementById('supplier_id').value = product.supplier_id;
            document.getElementById('update_product_id').value = product.product_id; // Set hidden field for product ID

            // Show the "Update Product" button and hide the "Add Product" button
            document.getElementById('add_product').style.display = 'none';
            document.getElementById('update_product').style.display = 'inline';
        }
    </script>


</head>
<body>
    <header>
        <div class="header">
            <div class="title-container mt-5">
                <img src="logo.starbox.jpg" alt="StarBox Inventory System" class="profile-img">
                <img src="trolley.png" alt="Logo" class="title-logo" />
                <h1>Add New Supplies</h1>
            </div>
            <ul class="navbar">
                <li><a href="admin_dashboard.php">Dashboard</a></li>
            </ul>
        </div>
    </header>
    
    <div class="container mt-5">
    <form method="post">
        <div class="mb-3">
            <label for="product_name" class="form-label">Item Name</label>
            <input type="text" class="form-control" id="product_name" name="product_name" required />
        </div>
        <div class="mb-3">
            <label for="category_id" class="form-label">Category Name</label>
            <select id="category_id" name="category_id" class="form-select required">
                <option value="">Select Category</option>
                <option value="materials">Materials</option>
                <option value="ingredients">Ingredients</option>
            </select>
        </div>
        <div class="mb-3">
            <label for="price" class="form-label">Price</label>
            <input type="number" class="form-control" id="price" name="price" required />
        </div>
        <div class="mb-3">
            <label for="quantity" class="form-label">Quantity</label>
            <input type="number" class="form-control" id="quantity" name="quantity" required />
        </div>
        <div class="mb-3">
            <label for="supplier_id" class="form-label">Supplier</label>
            <select id="supplier_id" name="supplier_id" class="form-select" required>
                <option value="">Select Supplier</option>
                <?php foreach ($suppliers as $supplier) : ?>
                    <option value="<?= $supplier['supplier_id'] ?>"><?= $supplier['supplier_name'] ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        
        <!-- Add Product Button -->
        <button type="submit" name="add_product" id="add_product" class="btn btn-primary">Add Product</button>
        
        <!-- Hidden Field for Updating -->
        <input type="hidden" id="update_product_id" name="product_id" value="" />
        
        <!-- Update Product Button (Hidden by Default) -->
        <button type="submit" name="update_product" id="update_product" class="btn-primary-update">Update Product</button>
    </form>

    <!-- Stock In Form -->
        <h3 class="mt-5">Stock In</h3>
        <form method="post" action="stock_in.php">
            <div class="mb-3">
                <label for="product_id" class="form-label">Supplies</label>
                <select id="product_id" name="product_id" class="form-select" required>
                    <option value="">Select Supplies</option>
                    <?php
                    // Fetch all products for the dropdown
                    $servername = "localhost";
                    $username = "root";
                    $password = "";
                    $dbname = "starbox_db";

                    $conn = new mysqli($servername, $username, $password, $dbname);
                    if ($conn->connect_error) {
                        die("Connection failed: " . $conn->connect_error);
                    }

                    $products = [];
                    $sql = "SELECT product_id, product_name FROM product";
                    $result = $conn->query($sql);

                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            $products[] = $row;
                        }
                    }

                    // Close connection
                    $conn->close();

                    // Display options
                    foreach ($products as $product) {
                        echo '<option value="' . htmlspecialchars($product['product_id']) . '">' . htmlspecialchars($product['product_name']) . '</option>';
                    }
                    ?>
                </select>
            </div>
            <div class="mb-3">
                <label for="stock_in_quantity" class="form-label">Quantity (Stock In)</label>
                <input type="number" class="form-control" id="stock_in_quantity" name="quantity" required />
            </div>
            <button type="submit" name="stock_in" class="btn btn-primary">Add Stock In</button>
        </form>

    <!-- Stock Out Form -->
        <h3 class="mt-5">Stock Out</h3>
        <form method="post" action="stock_out.php">
            <div class="mb-3">
                <label for="stock_out_product_id" class="form-label">Product Name</label>
                <select id="stock_out_product_id" name="product_id" class="form-select" required>
                    <option value="">Select Supplies</option>
                    <?php
                    // Fetch all product names for the dropdown
                    $servername = "localhost";
                    $username = "root";
                    $password = "";
                    $dbname = "starbox_db";

                    $conn = new mysqli($servername, $username, $password, $dbname);
                    if ($conn->connect_error) {
                        die("Connection failed: " . $conn->connect_error);
                    }

                    $productNames = [];
                    $productQuery = "SELECT product_id, product_name FROM product";
                    $productResult = $conn->query($productQuery);

                    if ($productResult->num_rows > 0) {
                        while ($row = $productResult->fetch_assoc()) {
                            $productNames[] = $row; // Store product_id and product_name
                        }
                    }

                    // Close connection
                    $conn->close();

                    // Display options
                    foreach ($productNames as $product) {
                        echo '<option value="' . htmlspecialchars($product['product_id']) . '">' . htmlspecialchars($product['product_name']) . '</option>';
                    }
                    ?>
                </select>
            </div>
            <div class="mb-3">
                <label for="stock_out_quantity" class="form-label">Quantity (Stock Out)</label>
                <input type="number" class="form-control" id="stock_out_quantity" name="quantity" required />
            </div>
            <button type="submit" name="stock_out" class="btn btn-danger">Remove Stock Out</button>
        </form>

        <h2 class="mt-5">Current Inventory</h2>
        <table class="table table-success table-striped mt-3">
            <thead>
                <tr>
                    <th>Supplies</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Supplier</th>
                    <th>Date Added</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($inventoryItems as $item) : ?>
                    <tr>
                        <td><?= htmlspecialchars($item['product_name']) ?></td>
                        <td><?= htmlspecialchars($item['category_name']) ?></td>
                        <td><?= htmlspecialchars($item['price']) ?></td>
                        <td><?= htmlspecialchars($item['quantity']) ?></td>
                        <td><?= htmlspecialchars($item['supplier_name']) ?></td>
                        <td><?= htmlspecialchars($item['date_added']) ?></td>
                        <td>
                            <button class="btn btn-warning" onclick='fillUpdateForm(<?= json_encode($item) ?>)'>Edit</button>
                            <form method="post" style="display:inline;">
                                <input type="hidden" name="product_id" value="<?= $item['product_id'] ?>">
                                <button type="submit" name="delete_product" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this product?');">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <br>
        <footer>
            <p>&copy; 2024 StarBox Inventory System</p>
        </footer>
    </div>
</body>
</html>
