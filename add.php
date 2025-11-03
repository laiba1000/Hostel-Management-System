<?php include 'db.php'; ?>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $room = $_POST['room_number'];
  $capacity = $_POST['capacity'];
  $occupied = $_POST['occupied'];
  $rent = $_POST['rent'];
  $gender = $_POST['gender'];

   if ($room <= 0 || $capacity <= 0 || $occupied < 0 || $rent <= 0) {
  echo "Invalid input! All numeric values must be positive.<br>";
  echo '<a href="add.php" class="back-link">← Back to Form</a>';
  exit();
}

   if ($occupied > $capacity) {
    echo "Occupied! Cannot be greater than capacity.<br>";
    echo '<a href="dashboard.php" class="back-link">← Back to Home</a>';

    exit();
   } 

  $status = ($occupied < $capacity) ? 'available' : 'full';


  $sql = "INSERT INTO rooms (room_number, capacity, occupied, rent, status, gender)
            VALUES ('$room', '$capacity', '$occupied', '$rent', '$status', '$gender')";

  if ($conn->query($sql) === TRUE) {
    echo "New room added successfully!";
  } else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Add Room</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="form-container">
    <h2>Add New Room</h2>
    <form method="POST">

      <label>Room Number:</label>
      <input type="text" name="room_number" required>

      <label>Capacity:</label>
      <input type="number" name="capacity" required>

      <label>Occupied:</label>
      <input type="number" name="occupied" required>

      <label>Rent (Rs):</label>
      <input type="number" name="rent" step="0.01" required>

      <label>Gender (M/F):</label>
      <input type="text" name="gender" required>


      <button type="submit" name="save">Save Room</button>
    </form>

    <a href="dashboard.php" class="back-link">← Back to Home</a>
  </div>
  
</body>
</html>
