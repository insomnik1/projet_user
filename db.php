<?php

$serverName = "127.0.0.1:3307";
$userName = "root";
$password = "Tatayoyo,13!";
$dbName = "user_project";

$regex_name = "/^[a-zA-ZÀ-ÿ '-]{2,}$/"; 
$regex_mail = "/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/";
$regex_postal = "/^[0-9]{5}$/";

try {

    $db = new PDO("mysql:host=$serverName;dbname=$dbName", $userName, $password);

    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo "connect failed" . $e->getMessage();
}




