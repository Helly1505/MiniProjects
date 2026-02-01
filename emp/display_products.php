<?php
session_start();

if (!isset($_SESSION['items']) || count($_SESSION['items']) == 0) {
    echo "<h3>No products added yet.</h3>";
    echo "<a href='product_form.php'>Go Back</a>";
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Product List</title>
<style>
body{font-family:Arial;margin:30px;}
table{border-collapse:collapse;}
th,td{border:1px solid #000;padding:6px 10px;text-align:center;}
</style>
</head>
<body>
<h2>Product List</h2>
<table>
<tr>
<th>Company</th>
<th>Product</th>
<th>Base Price (₹)</th>
<th>Warranty (Years)</th>
<th>Total Price (₹)</th>
</tr>
<?php
foreach ($_SESSION['items'] as $item) {
    $price = $item['price'];
    $gst = $price * 0.18;          // 18% GST
    $warrantyAmt = $price * (0.01 * $item['warranty']); // 1% per year
    $total = $price + $gst + $warrantyAmt;

    echo "<tr>
            <td>{$item['company']}</td>
            <td>{$item['product']}</td>
            <td>{$price}</td>
            <td>{$item['warranty']}</td>
            <td>" . number_format($total, 2) . "</td>
          </tr>";
}
?>
</table>
<br>
<a href="product_form.php">← Add Another Product</a>
</body>
</html>
