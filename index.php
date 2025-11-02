<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Login Portal</title>
  <link rel="stylesheet" href="style.css">

</head>
<body>

  <h1>Hostel Management System</h1>

  <div class="login">
    <div class="login-content">
      <h2>Admin Login</h2>

      <form action="login.php" method="POST">
        <input type="hidden" name="role" value="admin">

        <label>Username</label>
        <input type="text" name="username" required><br><br>

        <label>Password</label>
        <input type="password" name="password" required><br><br>

        <button type="submit">Login</button>
      </form>

    </div>
  </div>

</body>
</html>
