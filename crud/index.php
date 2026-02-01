<?php include("db_connect.php"); ?>
<!DOCTYPE html>
<html>
<head>
<title>Student List</title>
<style>
body{font-family:sans-serif;margin:20px;}
table{border:1px solid #000;border-collapse:collapse;width:100%;}
th,td{border:1px solid #000;padding:5px;text-align:center;}
a{text-decoration:none;color:blue;}
button{padding:4px 8px;}
</style>
</head>
<body>
<h3>All Students</h3>
<a href="insert.php"><button>Add New</button></a><br><br>

<table>
<tr>
<th>ID</th><th>Name</th><th>Mobile</th><th>Address</th>
<th>City</th><th>Dept</th><th>Course</th><th>Action</th>
</tr>

<?php
$result=$conn->query("SELECT * FROM students");
if($result->num_rows>0){
  while($r=$result->fetch_assoc()){
    echo "<tr>
    <td>{$r['id']}</td>
    <td>{$r['name']}</td>
    <td>{$r['mobile']}</td>
    <td>{$r['address']}</td>
    <td>{$r['city']}</td>
    <td>{$r['department']}</td>
    <td>{$r['course']}</td>
    <td>
      <a href='update.php?id={$r['id']}'>Edit</a> |
      <a href='delete.php?id={$r['id']}' onclick='return confirm(\"Delete?\")'>Delete</a>
    </td>
    </tr>";
  }
}else{
  echo "<tr><td colspan='8'>No Records Found</td></tr>";
}
?>
</table>
</body>
</html>
