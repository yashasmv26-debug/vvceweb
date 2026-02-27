<?php
include 'config1.php';
$blocks = [];

$result = $conn->query("SELECT * FROM blocks");
while ($row = $result->fetch_assoc()) {
    $blocks[] = $row;
}

header('Content-Type: application/json');
echo json_encode($blocks);
?>
