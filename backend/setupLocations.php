<?php
session_start();

// For local development - allow setup if not logged in, but show warning
$allowSetup = true;
$isAdmin = isset($_SESSION['user_id']) && $_SESSION['role'] === 'Admin';

if (!$isAdmin && $allowSetup) {
    // Warning message for non-admin users
    $warningMsg = '⚠️ This page should only be run by administrators. Make sure you have permission to modify the database.';
} else {
    $warningMsg = '';
}

// Direct database connection instead of using Database class
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'staff_attendence';

$conn = @new mysqli($db_host, $db_user, $db_pass, $db_name);

if ($conn->connect_error) {
    // Try to create database if it doesn't exist
    $temp_conn = @new mysqli($db_host, $db_user, $db_pass);
    if (!$temp_conn->connect_error) {
        $temp_conn->query("CREATE DATABASE IF NOT EXISTS `$db_name`");
        $temp_conn->close();
        // Reconnect to the database
        $conn = @new mysqli($db_host, $db_user, $db_pass, $db_name);
    }
    
    if ($conn->connect_error) {
        die('<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            ❌ <strong>Database Error!</strong> Cannot connect to database: ' . $conn->connect_error . '
        </div>');
    }
}

$sqlFilePath = __DIR__ . '/../locations.sql';

if (!file_exists($sqlFilePath)) {
    die('locations.sql file not found at: ' . $sqlFilePath);
}

$sqlContent = file_get_contents($sqlFilePath);

// Remove comments and split by semicolon
$queries = array_filter(
    array_map(
        'trim',
        preg_split('/;(\s|$)/', $sqlContent)
    ),
    function($q) { return !empty($q) && !preg_match('/^--/', $q); }
);

$success = 0;
$errors = 0;
$messages = [];

foreach ($queries as $query) {
    if (empty($query)) continue;
    
    if (mysqli_query($conn, $query)) {
        $success++;
        $messages[] = '✅ Query executed: ' . substr($query, 0, 50) . '...';
    } else {
        $errors++;
        $messages[] = '❌ Error: ' . mysqli_error($conn);
    }
}

?>
<!DOCTYPE html>
<html>
<head>
    <title>Setup Locations Table</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">
    <div class="max-w-2xl mx-auto bg-white p-6 rounded-lg shadow">
        <h1 class="text-2xl font-bold mb-4">⚙️ Setup Locations Database</h1>
        
        <?php if ($warningMsg): ?>
            <div class="bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded mb-4">
                <?= $warningMsg; ?>
            </div>
        <?php endif; ?>
        
        <?php if ($errors === 0): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                ✅ <strong>Setup Complete!</strong> The locations table has been created successfully.
            </div>
        <?php else: ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                ❌ <strong>Setup Failed!</strong> Some errors occurred during setup.
            </div>
        <?php endif; ?>
        
        <div class="mb-6">
            <h2 class="text-lg font-semibold mb-2">Execution Results:</h2>
            <ul class="space-y-2 text-sm">
                <?php foreach ($messages as $msg): ?>
                    <li class="<?= strpos($msg, '✅') === 0 ? 'text-green-700' : 'text-red-700'; ?>">
                        <?= htmlspecialchars($msg); ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
        
        <div class="grid grid-cols-2 gap-4 mb-4">
            <div class="bg-blue-50 p-4 rounded">
                <p class="font-semibold">Successful: <span class="text-2xl text-blue-600"><?= $success; ?></span></p>
            </div>
            <div class="bg-red-50 p-4 rounded">
                <p class="font-semibold">Errors: <span class="text-2xl text-red-600"><?= $errors; ?></span></p>
            </div>
        </div>
        
        <a href="../frontend/dashboard/index.php" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">
            Back to Dashboard
        </a>
        
        <div class="mt-6 pt-6 border-t">
            <h3 class="font-semibold mb-2">Configured Locations:</h3>
            <table class="w-full text-sm">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-2 py-1 text-left">Name</th>
                        <th class="px-2 py-1 text-left">IP/Range</th>
                        <th class="px-2 py-1 text-left">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $locQuery = "SELECT name, ip_address, is_active FROM locations ORDER BY is_active DESC";
                    $locResult = mysqli_query($conn, $locQuery);
                    if ($locResult && mysqli_num_rows($locResult) > 0) {
                        while ($loc = mysqli_fetch_assoc($locResult)) {
                            echo '<tr class="border-t">';
                            echo '<td class="px-2 py-1">' . htmlspecialchars($loc['name']) . '</td>';
                            echo '<td class="px-2 py-1 font-mono text-xs">' . htmlspecialchars($loc['ip_address']) . '</td>';
                            echo '<td class="px-2 py-1">' . ($loc['is_active'] ? '🟢 Active' : '🔴 Inactive') . '</td>';
                            echo '</tr>';
                        }
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
<?php
mysqli_close($conn);
?>
