<?php
// Direct database connection
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'staff_attendence';

$conn = @new mysqli($db_host, $db_user, $db_pass, $db_name);

if ($conn->connect_error) {
    die('Database connection failed: ' . $conn->connect_error);
}

$message = '';

// Create test staff user if it doesn't exist
$testUsername = 'teststaff';
$testPassword = 'password123';
$testPasswordHash = md5($testPassword); // or whatever hash your system uses

// Check if test user exists
$checkQuery = "SELECT * FROM users WHERE username = '$testUsername'";
$checkResult = $conn->query($checkQuery);

if ($checkResult && $checkResult->num_rows === 0) {
    // User doesn't exist, create it
    // Check if users table exists first
    $usersTableCheck = $conn->query("SHOW TABLES LIKE 'users'");
    if ($usersTableCheck && $usersTableCheck->num_rows > 0) {
        // Get column names to understand the structure
        $columnsResult = $conn->query("DESCRIBE users");
        $columns = [];
        while ($col = $columnsResult->fetch_assoc()) {
            $columns[] = $col['Field'];
        }
        
        // Try to create test user with appropriate fields
        if (in_array('department_id', $columns)) {
            $insertQuery = "INSERT INTO users (username, password, name, department_id, role) 
                           VALUES ('$testUsername', '$testPasswordHash', 'Test Staff', 1, 'Staff')";
        } else {
            $insertQuery = "INSERT INTO users (username, password, name, role) 
                           VALUES ('$testUsername', '$testPasswordHash', 'Test Staff', 'Staff')";
        }
        
        if ($conn->query($insertQuery)) {
            $message = '✅ Test staff user created successfully!';
        } else {
            $message = '❌ Error creating test user: ' . $conn->error;
        }
    } else {
        $message = '⚠️ Users table not found';
    }
} else {
    $message = '✅ Test staff user already exists';
}

// Get count of users and locations
$usersCount = 0;
$locationsCount = 0;
$attendanceCount = 0;

$userCountQuery = $conn->query("SELECT COUNT(*) as count FROM users WHERE role = 'Staff'");
if ($userCountQuery) {
    $row = $userCountQuery->fetch_assoc();
    $usersCount = $row['count'];
}

$locationsCountQuery = $conn->query("SELECT COUNT(*) as count FROM locations WHERE is_active = 1");
if ($locationsCountQuery) {
    $row = $locationsCountQuery->fetch_assoc();
    $locationsCount = $row['count'];
}

$attendanceCountQuery = $conn->query("SELECT COUNT(*) as count FROM attendances WHERE DATE(date) = CURDATE()");
if ($attendanceCountQuery) {
    $row = $attendanceCountQuery->fetch_assoc();
    $attendanceCount = $row['count'];
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Quick Start - Test Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">
    <div class="max-w-3xl mx-auto bg-white p-6 rounded-lg shadow">
        <h1 class="text-3xl font-bold mb-6">🚀 Quick Start Guide</h1>
        
        <div class="mb-6 p-4 bg-blue-50 border border-blue-300 rounded">
            <h2 class="font-semibold text-lg mb-2">📝 Test Login Credentials:</h2>
            <p class="mb-2"><strong>Username:</strong> <code class="bg-gray-200 px-2 py-1">teststaff</code></p>
            <p class="mb-4"><strong>Password:</strong> <code class="bg-gray-200 px-2 py-1">password123</code></p>
            <?php if ($message): ?>
                <p class="text-sm text-gray-700 mt-2"><?= $message; ?></p>
            <?php endif; ?>
        </div>
        
        <div class="grid grid-cols-3 gap-4 mb-6">
            <div class="bg-green-50 border border-green-300 p-4 rounded">
                <p class="text-3xl font-bold text-green-600"><?= $usersCount; ?></p>
                <p class="text-sm text-gray-600">Staff Users</p>
            </div>
            <div class="bg-blue-50 border border-blue-300 p-4 rounded">
                <p class="text-3xl font-bold text-blue-600"><?= $locationsCount; ?></p>
                <p class="text-sm text-gray-600">Locations</p>
            </div>
            <div class="bg-purple-50 border border-purple-300 p-4 rounded">
                <p class="text-3xl font-bold text-purple-600"><?= $attendanceCount; ?></p>
                <p class="text-sm text-gray-600">Today's Attendances</p>
            </div>
        </div>
        
        <div class="space-y-3 mb-8">
            <h2 class="font-semibold text-lg">🎯 Step-by-Step:</h2>
            
            <div class="border-l-4 border-red-500 pl-4 py-2 bg-red-50 p-2">
                <p class="font-semibold">Step 1: Setup QR System ⭐ IMPORTANT</p>
                <a href="setupQr.php" class="text-blue-600 hover:underline font-bold">📱 Run setupQr.php FIRST</a>
            </div>
            
            <div class="border-l-4 border-blue-500 pl-4 py-2">
                <p class="font-semibold">Step 2: Setup Database & Locations</p>
                <a href="setupLocations.php" class="text-blue-600 hover:underline">✅ Run setupLocations.php</a>
            </div>
            
            <div class="border-l-4 border-green-500 pl-4 py-2">
                <p class="font-semibold">Step 3: Login with Test Credentials</p>
                <a href="../frontend/auth/login.php" class="text-blue-600 hover:underline">
                    🔐 Go to Login Page (use teststaff / password123)
                </a>
            </div>
            
            <div class="border-l-4 border-purple-500 pl-4 py-2">
                <p class="font-semibold">Step 4: View Dashboard & Scan QR</p>
                <p class="text-sm text-gray-600">After login, scan the location's QR code to clock in</p>
            </div>
            
            <div class="border-l-4 border-orange-500 pl-4 py-2">
                <p class="font-semibold">Step 5: Clock In</p>
                <p class="text-sm text-gray-600">Click "Clock In" button after QR is verified</p>
            </div>
        </div>
        
        <div class="space-y-2 flex gap-2 flex-wrap">
            <a href="setupQr.php" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded font-bold">
                📱 Setup QR ⭐ FIRST
            </a>
            <a href="setupLocations.php" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">
                🔄 Setup Database
            </a>
            <a href="diagnostics.php" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded">
                🔧 Diagnostics
            </a>
            <a href="../frontend/auth/login.php" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded">
                🔐 Go to Login
            </a>
        </div>
        
        <div class="mt-8 pt-6 border-t">
            <h3 class="font-semibold mb-3">📋 All Staff Users:</h3>
            <?php
            $usersQuery = $conn->query("SELECT id, username, name, role FROM users WHERE role='Staff' LIMIT 10");
            if ($usersQuery && $usersQuery->num_rows > 0) {
                echo '<table class="w-full text-sm">';
                echo '<thead class="bg-gray-100"><tr><th class="p-2 text-left">ID</th><th class="p-2 text-left">Username</th><th class="p-2 text-left">Name</th><th class="p-2 text-left">Role</th></tr></thead>';
                echo '<tbody>';
                while ($user = $usersQuery->fetch_assoc()) {
                    echo '<tr class="border-b"><td class="p-2">' . $user['id'] . '</td>';
                    echo '<td class="p-2 font-mono">' . htmlspecialchars($user['username']) . '</td>';
                    echo '<td class="p-2">' . htmlspecialchars($user['name']) . '</td>';
                    echo '<td class="p-2">' . $user['role'] . '</td></tr>';
                }
                echo '</tbody></table>';
            } else {
                echo '<p class="text-red-600">No staff users found</p>';
            }
            ?>
        </div>
    </div>
</body>
</html>
<?php
$conn->close();
?>
