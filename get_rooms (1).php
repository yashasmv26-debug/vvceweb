<?php
include 'config1.php';
$rooms = [];

$result = $conn->query("SELECT * FROM rooms");
while ($row = $result->fetch_assoc()) {
    $row['hasProjector'] = (bool)$row['hasProjector'];
    $row['hasAC'] = (bool)$row['hasAC'];
    $rooms[] = $row;
}

header('Content-Type: application/json');
echo json_encode($rooms);
?>
