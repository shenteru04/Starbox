<?php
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
  $first_name = htmlspecialchars(trim($_POST['first_name']));
  $last_name = htmlspecialchars(trim($_POST['last_name']));
  $user_type = 'Admin';  // Set user_type to 'Admin' by default
  $password = password_hash($_POST['password'], PASSWORD_DEFAULT);  // Hashing the password for security

  // Set the table for admin users
  $table = "admin_user";

  // Prepare the SQL statement to insert into the admin table
  $stmt = $conn->prepare("INSERT INTO $table (email, first_name, last_name, user_type, password) VALUES (?, ?, ?, ?, ?)");
  $stmt->bind_param("sssss", $email, $first_name, $last_name, $user_type, $password);
  
  // Execute the statement and check for success
  if ($stmt->execute()) {
      echo "<script>
                alert('New Admin user created successfully!');
                window.location.href = 'homepage.php';
            </script>";
  } else {
      echo "Error: " . $stmt->error;
  }

  // Close the prepared statement
  $stmt->close();
}

// Close the connection
$conn->close();
?>
