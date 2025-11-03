<?php
include 'db.php';

$id = $_GET['id'];
$sql = "SELECT * FROM rooms WHERE id=$id";
$result = $conn->query($sql);
$row = $result->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $room = $_POST['room_number'];
  $capacity = $_POST['capacity'];
  $occupied = $_POST['occupied'];
  $rent = $_POST['rent'];
  $gender = $_POST['gender'];
  
   if ($room <= 0 || $capacity <= 0 || $occupied < 0 || $rent <= 0) {
  echo "Invalid input! All numeric values must be positive.<br>";
  echo '<a href="edit.php?id='.$id.'" class="back-link">← Back to Form</a>';
  exit();
}


   if ($occupied > $capacity) {
    echo "Occupied! Cannot be greater than capacity.<br>";
    echo '<a href="dashboard.php" class="back-link">← Back to Home</a>';
    exit();
}

  $status = ($occupied < $capacity) ? 'available' : 'full';

    $sql = "UPDATE rooms SET 
    room_number='$room', 
    capacity='$capacity', 
    occupied='$occupied',
    rent='$rent', 
    gender='$gender',
    status='$status' 
    WHERE id=$id";

    if ($conn->query($sql) === TRUE) {
    echo "Updated successfully!";
   } else {
    echo "Error: " . $sql . "<br>" . $conn->error;
  }
   header("Location: dashboard.php");
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Edit Room</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="form-container">
    <h2>Edit Room</h2>
    <form method="POST">

      <label>Room Number:</label>
      <input type="text" name="room_number" value="<?php echo $row['room_number']; ?>" required>

      <label>Capacity:</label>
      <input type="number" name="capacity" value="<?php echo $row['capacity']; ?>" required>

      <label>Occupied:</label>
      <input type="number" name="occupied" value="<?php echo $row['occupied']; ?>" required>

      <label>Rent (Rs):</label>
      <input type="number" name="rent" step="0.01" value="<?php echo $row['rent']; ?>" required>

      <label>Gender (M/F):</label>
      <input type="text" name="gender" value="<?php echo $row['gender']; ?>" required>

      <button type="submit" name="update">Update Room</button>
    </form>

    <a href="dashboard.php" class="back-link">← Back to Home</a>
  </div>
</body>
</html>
