<?php
session_start();

// Allow setup access for initial configuration (development)
$allowSetup = true;
$isAdmin = isset($_SESSION['user_id']) && $_SESSION['role'] === 'Admin';

if (!$isAdmin && $allowSetup) {
    $warningMsg = '⚠️ Running setup mode. In production, this should be admin-only.';
} else {
    $warningMsg = '';
}
$db_user = 'root';
$db_pass = '';
$db_name = 'staff_attendence';

$conn = @new mysqli($db_host, $db_user, $db_pass, $db_name);

if ($conn->connect_error) {
    die('<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
        ❌ Database connection failed: ' . $conn->connect_error . '
    </div>');
}

$messages = [];
$success = 0;
$errors = 0;

// Check if locations table exists
$tableCheckQuery = "SHOW TABLES LIKE 'locations'";
$tableCheckResult = $conn->query($tableCheckQuery);

if ($tableCheckResult && $tableCheckResult->num_rows > 0) {
    // Check if qr_token column exists
    $columnCheckQuery = "SHOW COLUMNS FROM locations LIKE 'qr_token'";
    $columnCheckResult = $conn->query($columnCheckQuery);
    
    if (!$columnCheckResult || $columnCheckResult->num_rows === 0) {
        // Add qr_token column
        $alterQuery = "ALTER TABLE `locations` ADD COLUMN `qr_token` VARCHAR(255) UNIQUE COMMENT 'Unique token for QR code' AFTER `ip_address`";
        if ($conn->query($alterQuery)) {
            $messages[] = '✅ Added qr_token column to locations table';
            $success++;
        } else {
            $messages[] = '❌ Error adding qr_token column: ' . $conn->error;
            $errors++;
        }
    } else {
        $messages[] = '✅ qr_token column already exists';
        $success++;
    }
    
    // Generate QR tokens for locations without one
    $updateQuery = "UPDATE locations SET qr_token = CONCAT('LOC-', UUID()) WHERE qr_token IS NULL";
    if ($conn->query($updateQuery)) {
        $affectedRows = $conn->affected_rows;
        if ($affectedRows > 0) {
            $messages[] = '✅ Generated QR tokens for ' . $affectedRows . ' location(s)';
        } else {
            $messages[] = '✅ All locations already have QR tokens';
        }
        $success++;
    } else {
        $messages[] = '❌ Error generating QR tokens: ' . $conn->error;
        $errors++;
    }
}

// Check if qr_scans table exists
$qrTableCheckQuery = "SHOW TABLES LIKE 'qr_scans'";
$qrTableCheckResult = $conn->query($qrTableCheckQuery);

if (!$qrTableCheckResult || $qrTableCheckResult->num_rows === 0) {
    // Create qr_scans table
    $createTableQuery = "CREATE TABLE IF NOT EXISTS `qr_scans` (
        `id` int(11) NOT NULL AUTO_INCREMENT,
        `user_id` int(11) NOT NULL,
        `location_id` int(11) NOT NULL,
        `qr_token` varchar(255) NOT NULL,
        `scan_time` timestamp DEFAULT CURRENT_TIMESTAMP,
        `status` enum('success','failed') DEFAULT 'success',
        `device_info` text,
        PRIMARY KEY (`id`),
        FOREIGN KEY (`user_id`) REFERENCES `users`(`id`),
        FOREIGN KEY (`location_id`) REFERENCES `locations`(`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    
    if ($conn->query($createTableQuery)) {
        $messages[] = '✅ Created qr_scans table';
        $success++;
    } else {
        $messages[] = '❌ Error creating qr_scans table: ' . $conn->error;
        $errors++;
    }
} else {
    $messages[] = '✅ qr_scans table already exists';
    $success++;
}

?>
<!DOCTYPE html>
<html>
<head>
    <title>QR Code Setup</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">
    <div class="max-w-2xl mx-auto bg-white p-6 rounded-lg shadow">
        <h1 class="text-3xl font-bold mb-6">📱 QR Code System Setup</h1>
        
        <?php if ($warningMsg): ?>
            <div class="bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded mb-4">
                <?= $warningMsg; ?>
            </div>
        <?php endif; ?>
        
        <?php if ($errors === 0): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                ✅ <strong>Setup Complete!</strong> QR code system is ready.
            </div>
        <?php else: ?>
            <div class="bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded mb-4">
                ⚠️ <strong>Setup completed with errors.</strong> Please check below.
            </div>
        <?php endif; ?>
        
        <div class="mb-6">
            <h2 class="text-lg font-semibold mb-2">Setup Progress:</h2>
            <ul class="space-y-2 text-sm">
                <?php foreach ($messages as $msg): ?>
                    <li class="<?= strpos($msg, '✅') === 0 ? 'text-green-700' : 'text-red-700'; ?>">
                        <?= htmlspecialchars($msg); ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
        
        <div class="grid grid-cols-2 gap-4 mb-6">
            <div class="bg-blue-50 p-4 rounded">
                <p class="font-semibold">Successful: <span class="text-2xl text-blue-600"><?= $success; ?></span></p>
            </div>
            <div class="bg-red-50 p-4 rounded">
                <p class="font-semibold">Errors: <span class="text-2xl text-red-600"><?= $errors; ?></span></p>
            </div>
        </div>
        
        <div class="mt-6 pt-6 border-t">
            <h3 class="font-semibold mb-4">📍 Your Locations with QR Codes:</h3>
            <table class="w-full text-sm border-collapse">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="border p-2 text-left">Location</th>
                        <th class="border p-2 text-left">QR Token</th>
                        <th class="border p-2 text-left">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($conn && !$conn->connect_error) {
                        $result = $conn->query("SELECT id, name, qr_token FROM locations WHERE is_active = 1");
                        if ($result && $result->num_rows > 0) {
                            while ($loc = $result->fetch_assoc()) {
                                echo '<tr class="border-b hover:bg-gray-50">';
                                echo '<td class="border p-2">' . htmlspecialchars($loc['name']) . '</td>';
                                echo '<td class="border p-2 font-mono text-xs">' . htmlspecialchars($loc['qr_token']) . '</td>';
                                echo '<td class="border p-2"><a href="generateQr.php?id=' . $loc['id'] . '" target="_blank" class="text-blue-600 hover:text-blue-800">📱 View QR</a></td>';
                                echo '</tr>';
                            }
                        }
                    }
                    ?>
                </tbody>
            </table>
        </div>
        
        <div class="mt-8 flex gap-4">
            <a href="../frontend/location/index.php" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">
                📍 Manage Locations
            </a>
            <a href="../frontend/dashboard/index.php" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">
                📊 Go to Dashboard
            </a>
        </div>
    </div>
</body>
</html>
<?php
$conn->close();
?>
