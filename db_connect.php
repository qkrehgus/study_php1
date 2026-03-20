<?php

$host = "localhost";
$manager_name = "root";
$manager_password = "";
$db_name = "shop";

try {
    $conn = new PDO("mysql:host=$host;dbname=$db_name", $manager_name,$manager_password);

} catch (\PDOException $e) {
    throw new \PDOException($e->getMessage(), (int)$e->getCode());
}
?>