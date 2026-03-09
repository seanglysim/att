<?php
// Ensure session is started and persistent
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Get location directly from query without strict session check (allow viewing QR if trying to access)
$location_id = $_GET['id'] ?? 0;

if ($location_id <= 0) {
    die('Invalid location ID');
}

// Direct database connection
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'staff_attendence';

$conn = @new mysqli($db_host, $db_user, $db_pass, $db_name);

if ($conn->connect_error) {
    die('Database error');
}

// Get location details
$query = "SELECT id, name, qr_token FROM locations WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param('i', $location_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die('Location not found');
}

$location = $result->fetch_assoc();
$token = $location['qr_token'];
$name = $location['name'];

// Generate QR code URL using external service (qr-server.com is free and doesn't require API key)
$qr_url = 'https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=' . urlencode($token);

?>
<!DOCTYPE html>
<html>
<head>
    <title>QR Code - <?= htmlspecialchars($name); ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">
    <div class="max-w-md mx-auto bg-white p-8 rounded-lg shadow">
        <h1 class="text-2xl font-bold mb-2 text-center">📍 <?= htmlspecialchars($name); ?></h1>
        <p class="text-gray-600 text-center text-sm mb-6">Scan this QR code to clock in</p>
        
        <div class="flex justify-center mb-6 bg-white p-4 rounded border-4 border-blue-500">
            <img src="<?= $qr_url; ?>" alt="QR Code" title="<?= htmlspecialchars($token); ?>">
        </div>
        
        <div class="bg-blue-50 p-4 rounded mb-6">
            <p class="text-xs text-gray-600 mb-2"><strong>Token:</strong></p>
            <p class="font-mono text-sm break-all"><?= htmlspecialchars($token); ?></p>
        </div>
        
        <div class="space-y-2">
            <button onclick="window.print()" class="w-full bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">
                🖨️ Print QR Code
            </button>
            <a href="javascript:window.history.back()" class="block w-full text-center bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded">
                ← Back
            </a>
        </div>
        
        <div class="mt-6 pt-6 border-t text-xs text-gray-500">
            <p><strong>Instructions for Staff:</strong></p>
            <ol class="list-decimal list-inside mt-2 space-y-1">
                <li>Go to Dashboard</li>
                <li>Click "Scan QR Code" button</li>
                <li>Point camera at this QR code</li>
                <li>If valid, location will be confirmed</li>
                <li>Click "Clock In" to record attendance</li>
            </ol>
        </div>
    </div>
</body>
</html>
<?php
$conn->close();
?>
