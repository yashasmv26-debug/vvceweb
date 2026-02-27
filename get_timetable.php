<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');
header('Access-Control-Allow-Headers: Content-Type');

include 'config1.php';

if ($conn->connect_error) {
    echo json_encode(["error" => "Connection failed: " . $conn->connect_error]);
    exit;
}

$semester = isset($_GET['semester']) ? $_GET['semester'] : null;
$section = isset($_GET['section']) ? $_GET['section'] : null;
$department = isset($_GET['department']) ? $_GET['department'] : 'Computer Science';

if (!$semester || !$section) {
    echo json_encode([]); // return empty if not provided
    exit;
}

$stmt = $conn->prepare("SELECT 
    id,
    semester,
    department,
    section,
    day_of_week as day,
    time_slot as timeSlot,
    subject_name as subject,
    teacher_name as teacher,
    room_number as room,
    subject_type as type
FROM timetable 
WHERE semester = ? AND section = ? AND department = ?
ORDER BY 
    FIELD(day_of_week, 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'),
    time_slot");

$stmt->bind_param("iss", $semester, $section, $department);
$stmt->execute();
$result = $stmt->get_result();

if (!$result) {
    echo json_encode(["error" => "Query execution failed: " . $stmt->error]);
    exit;
}

$timetable = [];
while ($row = $result->fetch_assoc()) {
    $timetable[] = $row;
}

echo json_encode($timetable);
$conn->close();
?>
