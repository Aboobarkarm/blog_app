<?php

error_reporting(E_ALL);
ini_set("display_errors", 1);


// db.php
$host = "sql313.infinityfree.com";
$db_name = "if0_39645485_blog_app";
$db_user = "if0_39645485";
$db_pass = "Abu40480040";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db_name;charset=utf8", $db_user, $db_pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

