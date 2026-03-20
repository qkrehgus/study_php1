<?php
require_once "db_connect.php";

$stmt = $conn->query("SELECT * FROM product");
$products = $stmt -> fetchAll(PDO::FETCH_ASSOC);

echo "<script> const dbProducts =". json_encode($products). "; </script>";


require_once "html/product.html";
?>