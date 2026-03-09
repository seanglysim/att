<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['userid'])) {
    echo json_encode(['error' => 'Not logged in', 'valid' => false]);
    exit;
}

// Direct database connection
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'staff_attendence';

$conn = @new mysqli($db_host, $db_user, $db_pass, $db_name);

if ($conn->connect_error) {
    echo json_encode(['error' => 'Database error', 'valid' => false]);
    exit;
}

$qr_token = $_POST['qr_token'] ?? '';

if (empty($qr_token)) {
    echo json_encode(['error' => 'QR token required', 'valid' => false]);
    exit;
}

// Validate QR token against locations
$query = "SELECT id, name, qr_token, is_active FROM locations WHERE qr_token = ? AND is_active = 1";
$stmt = $conn->prepare($query);
$stmt->bind_param('s', $qr_token);
$stmt->execute();
$result = $stmt->get_result();

if ($result && $result->num_rows > 0) {
    $location = $result->fetch_assoc();
    
    // Log the QR scan
    $user_id = $_SESSION['userid'];
    $location_id = $location['id'];
    $device_info = $_POST['device_info'] ?? '';
    
    $logQuery = "INSERT INTO qr_scans (user_id, location_id, qr_token, status, device_info) 
                 VALUES (?, ?, ?, 'success', ?)";
    $logStmt = $conn->prepare($logQuery);
    $logStmt->bind_param('iiss', $user_id, $location_id, $qr_token, $device_info);
    $logStmt->execute();
    
    echo json_encode([
        'valid' => true,
        'location_id' => $location['id'],
        'location_name' => $location['name'],
        'qr_token' => $location['qr_token']
    ]);
} else {
    // Log failed scan
    $user_id = $_SESSION['userid'];
    $logQuery = "INSERT INTO qr_scans (user_id, location_id, qr_token, status) 
                 VALUES (?, -1, ?, 'failed')";
    $logStmt = $conn->prepare($logQuery);
    $logStmt->bind_param('is', $user_id, $qr_token);
    $logStmt->execute();
    
    echo json_encode(['error' => 'Invalid or unauthorized location QR code', 'valid' => false]);
}

$conn->close();
?>
