<?php include("db_connect.php"); ?>
<!DOCTYPE html>
<html>
<head><title>Book Room</title></head>
<body style="font-family:Arial;margin:30px;">
<h2>Assign Room to Student</h2>
<form method="POST">
Select Student:
<select name="student_id" required>
<option value="">-- Select --</option>
<?php
$res = $conn->query("SELECT * FROM students");
while($r = $res->fetch_assoc()){
  echo "<option value='{$r['id']}'>{$r['name']}</option>";
}
?>
</select><br><br>
Room No: <input type="text" name="room_no" required><br><br>
<input type="submit" name="book" value="Book Room">
</form>
<br><a href="index.php">Back to Home</a>

<?php
if(isset($_POST['book'])){
  $id = $_POST['student_id'];
  $room = $_POST['room_no'];
  $conn->query("UPDATE students SET room_no='$room' WHERE id=$id");
  echo "<p style='color:green;'>Room booked successfully!</p>";
}
?>
</body>
</html>
