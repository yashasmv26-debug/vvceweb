<?php
// ✅ Use your InfinityFree DB details
$host = "sql311.infinityfree.com";
$username = "if0_39184628";
$password = "Yash0402";
$database = "if0_39184628_college_db";

$conn = new mysqli($host, $username, $password, $database);

// ✅ Always check for connection errors
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$result = $conn->query("SELECT * FROM students");

// ✅ Make sure query was successful
if (!$result) {
    die("Query failed: " . $conn->error);
}

$students = [];

while ($row = $result->fetch_assoc()) {
    $students[] = $row;
}

header('Content-Type: application/json');
echo json_encode($students);

// ✅ Close connection
$conn->close();
?>
