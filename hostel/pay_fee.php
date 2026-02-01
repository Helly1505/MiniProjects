<?php include("db_connect.php"); ?>
<!DOCTYPE html>
<html>
<head><title>Pay Fee</title></head>
<body style="font-family:Arial;margin:30px;">
<h2>Pay Fee</h2>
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
Amount: <input type="number" name="amount" required><br><br>
<input type="submit" name="pay" value="Pay Fee">
</form>
<br><a href="index.php">Back to Home</a>

<?php
if(isset($_POST['pay'])){
  $id = $_POST['student_id'];
  $amount = $_POST['amount'];
  $conn->query("UPDATE students SET fee_paid = fee_paid + $amount WHERE id=$id");
  echo "<p style='color:green;'>Fee paid successfully!</p>";
}
?>
</body>
</html>
