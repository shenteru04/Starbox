<?php
session_start();

// Initialize results variable
$results = isset($_SESSION['results']) ? $_SESSION['results'] : []; // Expecting an array
$query = isset($_SESSION['query']) ? $_SESSION['query'] : "";

// Clear the session variables to avoid displaying old results after refresh
unset($_SESSION['results']);
unset($_SESSION['query']);

if (!isset($_SESSION['email']) || $_SESSION['user_type'] != 'Admin') {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>

    <link rel="stylesheet" href="dashboard.css">
</head>
<body>
    <!-- The sidebar -->
    <div class="sidebar hidden">
        <div class="profile-section">
            <img src="logo.starbox.jpg" alt="ADMIN" class="profile-img">
            <h2>ADMIN</h2>
        </div>
        <ul>
            <li><a href="ad_inventory.php"><img src="items.png" alt="Inventory Logo" style="width:30px; height:30px; vertical-align:middle; margin-right:0;">Inventory</a></li>
            <li><a href="manage_user.php"><img src="supplier.png" alt="Manage User Logo" style="width:30px; height:30px; vertical-align:middle; margin-right:0;">Manage Supplier</a></li>
            <li><a href="search.php"><img src="paper.png" alt="Search Logo" style="width:30px; height:30px; vertical-align:middle; margin-right:0;">Search Inventory</a></li>
            <li><a href="logout.php"><img src="log-out.png" alt="Logout Logo" style="width:30px; height:30px; vertical-align:middle; margin-right:0;">Log-out</a></li>
        </ul>
    </div>

    <!-- Page content -->
    <div class="content full-width">
        <header>
            <h1>Admin Dashboard</h1>
            <div class="header-left">
                <div class="nav-toggle">
                    <img src="menu.png" alt="Admin Icon" style="width:50px; height:50px; vertical-align:middle; margin-right:40px;">
                </div>
            </div>
        </header>
        <main>
            
        <div class="container">
            <h2>Stock Reports</h2>
            <form id="reportForm">
                <label for="report_type">Choose a report type:</label>
                <select name="report_type" id="report_type" required>
                    <option value="stock_transactions">Stock Transactions</option>
                    <option value="added_items">Added Items</option>
                    <option value="added_suppliers">Added Suppliers</option>
                </select>
                <button type="submit">Generate Report</button>
            </form>

            <!-- Report display section -->
            <div id="reportResult"></div> <!-- This will display the report -->
        </div>

        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script>
            // Handle form submission with AJAX
            $('#reportForm').on('submit', function(e) {
                e.preventDefault(); // Prevent form from submitting the traditional way

                var reportType = $('#report_type').val();

                // Make an AJAX request to report.php
                $.ajax({
                    url: 'report.php',
                    type: 'POST',
                    data: { report_type: reportType },
                    success: function(response) {
                        // Display the returned report in the #reportResult div
                        $('#reportResult').html(response);
                    },
                    error: function(xhr, status, error) {
                        console.error('AJAX Error: ' + status + error);
                    }
                });
            });
        </script>
            </section>
                </main>
                <footer>
                    <p>&copy; 2024 StarBox Inventory System</p>
                </footer>
            </div>

            <script>
                // Navigation toggle functionality
                const navToggle = document.querySelector('.nav-toggle');
                const sidebar = document.querySelector('.sidebar');
                const content = document.querySelector('.content');

                navToggle.addEventListener('click', () => {
                    sidebar.classList.toggle('hidden');
                    content.classList.toggle('full-width');
                });
            </script>
</body>
</html>
