<?php

$host = "localhost";
$db = "My_Sys";
$user = "root";
$password = "";


#Connection check
try {
    $conn = new mysqli($host, $user, $password);
    $conn->set_charset("utf8mb4");
    echo "Connection Succesfully";

} catch (mysqli_sql_exception $e) {
    die("connection Failed:" . $e->getMessage());
}

#database create 

$sql = "CREATE DATABASE `$db`";

if ($conn->query($sql) == TRUE) {

    echo "Database Created Successfull";
} else {
    echo "Error Database Create ";
}

#close Connaction 
$conn->close();
?>