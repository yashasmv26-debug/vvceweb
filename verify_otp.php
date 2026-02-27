<?php
// ✅ InfinityFree connection
$conn = new mysqli(
    "sql311.infinityfree.com",
    "if0_39184628",
    "Yash0402",
    "if0_39184628_college_db"
);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

$email = $_POST['email'];
$otp = $_POST['otp'];

// ✅ Always escape inputs to prevent SQL injection!
$email = $conn->real_escape_string($email);
$otp = $conn->real_escape_string($otp);

$result = $conn->query(
    "SELECT * FROM otp_requests WHERE email='$email' AND otp='$otp'"
);

$row = $result->fetch_assoc();

if ($row && strtotime($row['expires_at']) > time()) {
    $conn->query(
        "UPDATE users SET is_verified = 1 WHERE email = '$email'"
    );
    $conn->query(
        "DELETE FROM otp_requests WHERE email = '$email'"
    );
    echo "Email verified successfully!";
} else {
    echo "Invalid or expired OTP.";
}

$conn->close();
?>
