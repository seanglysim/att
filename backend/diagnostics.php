<?php
session_start();

// Direct database connection
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'staff_attendence';

$conn = @new mysqli($db_host, $db_user, $db_pass, $db_name);

$checks = [];

// Check 1: Database Connection
if ($conn->connect_error) {
    $checks['database'] = ['status' => '❌ FAILED', 'message' => $conn->connect_error];
} else {
    $checks['database'] = ['status' => '✅ OK', 'message' => 'Connected to database'];
}

// Check 2: Locations Table
if ($conn && !$conn->connect_error) {
    $result = $conn->query("SHOW TABLES LIKE 'locations'");
    if ($result && $result->num_rows > 0) {
        $checks['locations_table'] = ['status' => '✅ OK', 'message' => 'Locations table exists'];
    } else {
        $checks['locations_table'] = ['status' => '❌ FAILED', 'message' => 'Locations table not found'];
    }
    
    // Check 3: Sample Locations
    $result = $conn->query("SELECT COUNT(*) as count FROM locations");
    $row = $result->fetch_assoc();
    if ($row['count'] > 0) {
        $checks['sample_data'] = ['status' => '✅ OK', 'message' => $row['count'] . ' locations configured'];
    } else {
        $checks['sample_data'] = ['status' => '❌ FAILED', 'message' => 'No locations configured'];
    }
    
    // Check 4: Attendances Table
    $result = $conn->query("SHOW TABLES LIKE 'attendances'");
    if ($result && $result->num_rows > 0) {
        $checks['attendances_table'] = ['status' => '✅ OK', 'message' => 'Attendances table exists'];
    } else {
        $checks['attendances_table'] = ['status' => '❌ FAILED', 'message' => 'Attendances table not found'];
    }
    
    // Check 5: Session
    if (isset($_SESSION['user_id'])) {
        $checks['session'] = ['status' => '✅ OK', 'message' => 'User ID: ' . $_SESSION['user_id'] . ' (Role: ' . ($_SESSION['role'] ?? 'N/A') . ')'];
    } else {
        $checks['session'] = ['status' => '⚠️ NOT LOGGED IN', 'message' => 'Please login to use the system'];
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>System Diagnostics</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">
    <div class="max-w-2xl mx-auto bg-white p-6 rounded-lg shadow">
        <h1 class="text-3xl font-bold mb-6">🔧 System Diagnostics</h1>
        
        <div class="space-y-4">
            <?php foreach ($checks as $name => $check): ?>
                <div class="border-l-4 <?= strpos($check['status'], '✅') === 0 ? 'border-green-500 bg-green-50' : (strpos($check['status'], '❌') === 0 ? 'border-red-500 bg-red-50' : 'border-yellow-500 bg-yellow-50'); ?> p-4">
                    <div class="flex justify-between items-start">
                        <div>
                            <h3 class="font-semibold text-lg capitalize"><?= str_replace('_', ' ', $name); ?></h3>
                            <p class="text-gray-600"><?= $check['message']; ?></p>
                        </div>
                        <span class="text-lg font-bold"><?= $check['status']; ?></span>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        
        <div class="mt-8 pt-6 border-t">
            <h2 class="text-xl font-semibold mb-4">Configured Locations:</h2>
            <?php
            if ($conn && !$conn->connect_error) {
                $result = $conn->query("SELECT id, name, ip_address, is_active FROM locations ORDER BY is_active DESC");
                if ($result && $result->num_rows > 0) {
                    echo '<table class="w-full text-sm border-collapse">';
                    echo '<thead class="bg-gray-100"><tr><th class="border p-2 text-left">ID</th><th class="border p-2 text-left">Name</th><th class="border p-2 text-left">IP Address</th><th class="border p-2 text-left">Status</th></tr></thead>';
                    echo '<tbody>';
                    while ($loc = $result->fetch_assoc()) {
                        echo '<tr class="border-b">';
                        echo '<td class="border p-2">' . $loc['id'] . '</td>';
                        echo '<td class="border p-2">' . $loc['name'] . '</td>';
                        echo '<td class="border p-2 font-mono text-xs">' . $loc['ip_address'] . '</td>';
                        echo '<td class="border p-2">' . ($loc['is_active'] ? '🟢 Active' : '🔴 Inactive') . '</td>';
                        echo '</tr>';
                    }
                    echo '</tbody></table>';
                } else {
                    echo '<p class="text-red-600">No locations found. Run setup first!</p>';
                }
            }
            ?>
        </div>
        
        <div class="mt-8 flex gap-4">
            <a href="setupLocations.php" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">
                🔄 Run Setup
            </a>
            <a href="../frontend/dashboard/index.php" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded">
                📊 Go to Dashboard
            </a>
        </div>
    </div>
</body>
</html>
<?php
if ($conn && !$conn->connect_error) {
    $conn->close();
}
?>
