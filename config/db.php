<?php

$host = "localhost";
$db = "";
$user = "root";
$password = "";

try{
    $conn = new mysqli($host,$user,$password,$db);
    $conn->set_charset("utf8mb4");
    echo "Connection Succesfully";

} catch (mysqli_sql_exception $e) {
   die("connection Failed:" .$e->getMessage());
}
?>