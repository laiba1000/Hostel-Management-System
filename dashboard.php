<?php include 'db.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Hostel Room Management System</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Hostel Room Management System</h1>

<div class="summary">

  <?php
  $sql = "SELECT * FROM rooms";
  $result = $conn->query($sql);
  $total = $result->num_rows;

  $sql_available = "SELECT * FROM rooms WHERE status='available'";
  $result_available = $conn->query($sql_available);
  $available = $result_available->num_rows;

  echo "<p>Total Rooms: <b>$total</b> | Available: <b>$available</b></p>";
  ?>

</div>

<div class="search-add">
  <form method="GET">
    <input type="text" name="search" placeholder="Search room..." value="<?php echo $_GET['search'] ?? '' ?>">
    <button type="submit">Search</button>
  </form>
  <a href="add.php" class="add-btn">+ Add Room</a>
</div>


<table>
  <tr>
    <th>ID</th>
    <th>Room Number</th>
    <th>Capacity</th>
    <th>Occupied</th>
    <th>Rent (Rs)</th>
    <th>Gender (M/F)</th>
    <th>Status</th>  
    <th>Actions</th>
  </tr>

  <?php
    $search = $_GET['search'] ?? '';
    $sql = "SELECT * FROM rooms";

    if ($search) {
      $sql .= " WHERE room_number LIKE '%$search%'";
    }
    $result = $conn->query($sql);

    while ($row = $result->fetch_assoc()) {
      echo "<tr>
              <td>{$row['id']}</td>
              <td>{$row['room_number']}</td>
              <td>{$row['capacity']}</td>
              <td>{$row['occupied']}</td>
              <td>{$row['rent']}</td>
              <td>{$row['gender']}</td>
              <td>{$row['status']}</td>

              <td>
                <a href='edit.php?id={$row['id']}' class='edit-btn'>Edit</a> | 
                <a href='delete.php?id={$row['id']}' onclick=\"return confirm('Are you sure?')\" class='delete-btn'>Delete</a>
              </td>
            </tr>";
    }
  ?>
</table><br><br>
<a href="index.php" class="add-btn">Log out</a>

</body>
</html>
