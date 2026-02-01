<?php include("db_connect.php"); ?>
<!DOCTYPE html>
<html>
<head><title>Add Student</title></head>
<body style="font-family:Arial;margin:30px;">
<h2>Add New Student</h2>
<form method="POST">
Name: <input type="text" name="name" required><br><br>
Date Joined: <input type="date" name="date_joined" required><br><br>
<input type="submit" name="save" value="Add Student">
</form>
<br><a href="index.php">Back to Home</a>

<?php
if(isset($_POST['save'])){
  $name = $_POST['name'];
  $date = $_POST['date_joined'];
  $sql = "INSERT INTO students (name, room_no, fee_paid, date_joined)
          VALUES ('$name', '', 0, '$date')";
  if($conn->query($sql)){
    echo "<p style='color:green;'>Student added successfully!</p>";
  } else {
    echo "<p style='color:red;'>Error: ".$conn->error."</p>";
  }
}
?>
</body>
</html>
