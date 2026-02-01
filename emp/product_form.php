<?php
session_start();

if (!isset($_SESSION['items'])) {
    $_SESSION['items'] = [];
}

if (isset($_POST['add'])) {
    $company  = $_POST['company'];
    $product  = $_POST['product'];
    $price    = (float)$_POST['price'];
    $warranty = (int)$_POST['warranty'];

    $_SESSION['items'][] = [
        'company'  => $company,
        'product'  => $product,
        'price'    => $price,
        'warranty' => $warranty
    ];

    header("Location: display_products.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Product Form</title>
<style>
body{font-family:Arial;margin:30px;}
table{border-collapse:collapse;}
td{padding:5px;}
button{padding:5px 10px;}
</style>
</head>
<body>
<h2>Add Product</h2>
<form method="post">
<table>
<tr>
<td>Company:</td>
<td>
<select name="company" required>
  <option value="">Select Company</option>
  <option>Samsung</option>
  <option>Apple</option>
  <option>LG</option>
  <option>Dell</option>
  <option>HP</option>
  <option>Sony</option>
  <option>Lenovo</option>
  <option>Asus</option>
</select>
</td>
</tr>
<tr>
<td>Product Name:</td>
<td><input type="text" name="product" required></td>
</tr>
<tr>
<td>Price (₹):</td>
<td><input type="number" name="price" required min="1"></td>
</tr>
<tr>
<td>Warranty (Years):</td>
<td>
<select name="warranty" required>
  <option value="">Select</option>
  <option>1</option>
  <option>2</option>
  <option>3</option>
  <option>4</option>
</select>
</td>
</tr>
<tr>
<td colspan="2" style="text-align:center;">
<button type="submit" name="add">Add Product</button>
</td>
</tr>
</table>
</form>
</body>
</html>
