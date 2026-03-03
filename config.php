<?php
$host = "localhost";
$dbname = "pdo";
$username ="root";
$password = "";

try{
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;",
    $username,$password);
}catch(PDOExeption $e){
    die("connection failed: " . $e->getMessage());
}
?>