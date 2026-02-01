<?php include("db_connect.php"); ?>
<!DOCTYPE html>
<html>
<head>
<title>All Students</title>
<style>
table {border-collapse:collapse;width:80%;margin:auto;}
th,td {border:1px solid #aaa;padding:8px;text-align:center;}
th {background:#f2f2f2;}
</style>
</head>
<body style="font-family:Arial;margin:30px;">
<h2 style="text-align:center;">Hostel Students Record</h2>
<table>
<tr>
<th>ID</th><th>Name</th><th>Room No</th><th>Fee Paid</th><th>Date Joined</th>
</tr>
<?php
$res = $conn->query("SELECT * FROM students");
if($res->num_rows > 0){
  while($row = $res->fetch_assoc()){
    echo "<tr>
    <td>{$row['id']}</td>
    <td>{$row['name']}</td>
    <td>{$row['room_no']}</td>
    <td>₹ {$row['fee_paid']}</td>
    <td>{$row['date_joined']}</td>
    </tr>";
  }
} else {
  echo "<tr><td colspan='5'>No Records Found</td></tr>";
}
?>
</table>
<br><div style="text-align:center;"><a href="index.php">Back to Home</a></div>
</body>
</html>
