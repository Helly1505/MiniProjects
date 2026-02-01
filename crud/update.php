<?php
include("db_connect.php");

$id = $_GET['id'];
$res = $conn->query("SELECT * FROM students WHERE id=$id");
$row = $res->fetch_assoc();

if(isset($_POST['update'])){
    $name=$_POST['name'];
    $mobile=$_POST['mobile'];
    $address=$_POST['address'];
    $city=$_POST['city'];
    $department=$_POST['department'];
    $course=$_POST['course'];

    $sql="UPDATE students SET 
          name='$name', mobile='$mobile', address='$address', city='$city',
          department='$department', course='$course' WHERE id=$id";
    if($conn->query($sql)){
        header("Location: index.php");
        exit;
    }else{
        echo "Error: ".$conn->error;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Edit Student</title>
<style>
body{font-family:Arial;margin:30px;}
table{border-collapse:collapse;}
td{padding:6px;}
input,select{padding:5px;width:95%;}
button{padding:6px 12px;}
</style>
</head>
<body>
<h2>Edit Student</h2>
<form method="post">
<table>
<tr><td>Name:</td><td><input type="text" name="name" value="<?= $row['name'] ?>" required></td></tr>
<tr><td>Mobile:</td><td><input type="text" name="mobile" value="<?= $row['mobile'] ?>" required></td></tr>
<tr><td>Address:</td><td><input type="text" name="address" value="<?= $row['address'] ?>" required></td></tr>
<tr><td>City:</td>
<td>
<select name="city">
<?php
$cities = ["Surat","Valsad","Navsari","Ahmedabad","Songadh","Rajkot","Bardoli","Ahwa"];
foreach($cities as $c){
$sel = ($c==$row['city'])?"selected":"";
echo "<option $sel>$c</option>";
}
?>
</select>
</td></tr>
<tr><td>Department:</td><td><input type="text" name="department" value="<?= $row['department'] ?>" required></td></tr>
<tr><td>Course:</td><td><input type="text" name="course" value="<?= $row['course'] ?>" required></td></tr>
<tr><td colspan="2" style="text-align:center;">
<button type="submit" name="update">Update</button>
</td></tr>
</table>
</form>
<br><a href="index.php">← Back to List</a>
</body>
</html>
