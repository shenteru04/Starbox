<?php
// Start the session
session_start();

// Check if user is logged in
$isLoggedIn = isset($_SESSION['email']);

// Get the current page's filename (e.g., homepage.php)
$current_page = basename($_SERVER['PHP_SELF']);

// Check if user is logged in by verifying the session email variable
if (!isset($_SESSION['email']) && $current_page !== 'homepage.php') {
    // Redirect to login page if not logged in and current page is not homepage.php
    header("Location: homepage.php");
    exit();  // Ensure script execution stops after the redirect
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory System - Home</title>
    <link rel="stylesheet" href="homepage.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
</head>

<body>

    <!-- Sidebar -->
    <div class="sidebar hidden" id="sidebar">
        <div class="profile-section">
            <img src="logo.starbox.jpg" alt="StarBox Inventory System" class="profile-img">
            <h2>Star Box Inventory System</h2>
        </div>
        <ul>
            <!-- Buttons to trigger modals -->
            <li>
                <a href="index.html">
                    <img src="home-page.png" alt="Index Logo" style="width:30px; height:30px; vertical-align:middle; margin-right:10px;">
                    Main Page
                </a>
            </li>
            <li><a href="login.php" data-bs-toggle="modal" data-bs-target="#loginModal"><img src="log-in.png" alt="Log In Logo" style="width:30px; height:30px; vertical-align:middle; margin-right:10px;">Log-In</a></li>
        </ul>
    </div>

    <!-- Content -->
    <div class="content full-width" id="content">
        <header>
            <div class="header-left">
                <button onclick="toggleSidebar()" class="nav-toggle"><img src="menu.png" alt="Admin Icon" style="width:50px; height:50px; vertical-align:middle; margin-right:40px;"></button>
            </div>
        </header>
        <br>
        <!-- Main Container for Carousel -->
        <div class="container">
            <div id="carouselExampleIndicators" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-indicators">
                    <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                    <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1" aria-label="Slide 2"></button>
                    <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="2" aria-label="Slide 3"></button>
                </div>
                <div class="carousel-inner">
                    <div class="carousel-item active">
                        <img src="first.jpg" class="d-block w-100" alt="Slide 1">
                    </div>
                    <div class="carousel-item">
                        <img src="second.jpg" class="d-block w-100" alt="Slide 2">
                    </div>
                    <div class="carousel-item">
                        <img src="third.jpg" class="d-block w-100" alt="Slide 3">
                    </div>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            </div>
        </div>
        <br>
        <!-- Footer Section -->
        <div class="footer">
            <p>&copy; 2024 Star Box Inventory System. All Rights Reserved.</p>
        </div>
    </div>

    <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('hidden');
            document.getElementById('content').classList.toggle('full-width');
        }
    </script>
</body>
</html>
<!-- Log In Modal -->
<div class="modal fade" id="loginModal" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header flex-column align-items-center">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                <img src="logo.starbox.jpg" alt="User Avatar" class="modal-avatar">
                <h5 class="modal-title mt-2" id="loginModalLabel">Log In</h5>
            </div>
            <div class="modal-body">
                <form action="login.php" method="post">
                    <label for="email">Email Address</label>
                    <input type="email" name="email" id="email" required aria-required="true" placeholder="you@example.com" class="form-control">

                    <label for="password">Password</label>
                    <input type="password" name="password" id="password" required aria-required="true" placeholder="Enter 6 characters or more" class="form-control">

                    <div class="checkbox-container mt-3">
                        <input type="checkbox" id="remember" name="remember">
                        <label for="remember">Remember me</label>
                    </div>

                    <button type="submit" name="login" class="btn btn-primary mt-3">Login</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Sign Up Modal -->
<div class="modal fade" id="signupModal" tabindex="-1" aria-labelledby="signupModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header flex-column align-items-center">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                <img src="logo.starbox.jpg" alt="User Avatar" class="modal-avatar">
                <h5 class="modal-title mt-2" id="signupModalLabel">Sign Up</h5>
            </div>
            <div class="modal-body">
                <form action="signup.php" method="post">
                    <label for="email">Email Address</label>
                    <input type="email" name="email" id="email" required placeholder="you@example.com" class="form-control">

                    <label for="first_name">First Name</label>
                    <input type="text" name="first_name" id="first_name" required placeholder="Enter your first name" class="form-control">

                    <label for="last_name">Last Name</label>
                    <input type="text" name="last_name" id="last_name" required placeholder="Enter your last name" class="form-control">

                    <label for="user_type">User Type</label>
                    <select name="user_type" id="user_type" required class="form-select">
                        <option value="" disabled selected>Choose...</option>
                        <option value="Admin">Admin</option>
                    </select>

                    <label for="password">Password</label>
                    <input type="password" name="password" id="password" required placeholder="Enter your password" class="form-control">

                    <button type="submit" name="signup" class="btn btn-primary mt-3">Sign Up</button>
                </form>
            </div>
        </div>
    </div>
</div>