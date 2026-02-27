<?php
$host = "sql311.infinityfree.com";
$username = "if0_39184628";
$password = "Yash0402"; // change if you updated it
$database = "if0_39184628_college_db";

$conn = new mysqli($host, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
