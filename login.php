<?php

include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $username = $_POST['username'];
  $password = $_POST['password'];

  $sql = "SELECT * FROM users WHERE username='$username' AND password='$password'";
  $result = $conn->query($sql);

  if ($result->num_rows > 0) {
    header("Location: dashboard.php");
    exit();

  } else {
    echo "Invalid Username or Password <br>";
    echo '<a href="index.php" class="back-link">← Back to Login</a>';
}
}

?>