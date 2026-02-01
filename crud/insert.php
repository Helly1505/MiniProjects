0<?php include("db_connect.php"); ?>

<!DOCTYPE html>
<html>
<head>
<title>Add Student</title>
<style>
body{font-family:Arial;margin:30px;}
table{border-collapse:collapse;}
td{padding:6px;}
input,select{padding:5px;width:95%;}
button{padding:6px 12px;}
</style>
</head>
<body>
<h2>Add New Student</h2>
<form method="post" action="">
<table>
<tr>
<td>Name:</td><td><input type="text" name="name" required></td>
</tr>
<tr>
<td>Mobile:</td><td><input type="text" name="mobile" required></td>
</tr>
<tr>
<td>Address:</td><td><input type="text" name="address" required></td>
</tr>
<tr>
<td>City:</td>
<td>
<select name="city" required>
<option value="">Select City</option>
<option>Surat</option><option>Valsad</option>
<option>Navsari</option><option>Ahmedabad</option>
<option>Songadh</option><option>Rajkot</option>
<option>Bardoli</option><option>Ahwa</option>
</select>
</td>
</tr>
<tr>
<td>Department:</td><td><input type="text" name="department" required></td>
</tr>
<tr>
<td>Course:</td><td><input type="text" name="course" required></td>
</tr>
<tr><td colspan="2" style="text-align:center;">
<button type="submit" name="save">Add Student</button>
</td></tr>
</table>
</form>

<?php
if(isset($_POST['save'])){
    $name=$_POST['name'];
    $mobile=$_POST['mobile'];
    $address=$_POST['address'];
    $city=$_POST['city'];
    $department=$_POST['department'];
    $course=$_POST['course'];

    $sql="INSERT INTO students(name,mobile,address,city,department,course)
          VALUES('$name','$mobile','$address','$city','$department','$course')";
    if($conn->query($sql)){
        echo "<p style='color:green;'>Student Added Successfully!</p>";
    } else {
        echo "<p style='color:red;'>Error: ".$conn->error."</p>";
    }
}
?>
<br><a href="index.php">← Back to List</a>
</body>
</html>
