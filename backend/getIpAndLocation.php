<?php
session_start();
header('Content-Type: application/json');

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['error' => 'Not logged in', 'allowed' => false, 'ip' => 'N/A', 'location_name' => 'Please login first']);
    exit;
}

// Direct database connection
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'staff_attendence';

$conn = @new mysqli($db_host, $db_user, $db_pass, $db_name);

if ($conn->connect_error) {
    echo json_encode(['error' => 'DB Error', 'allowed' => false, 'ip' => 'N/A', 'location_name' => 'Database connection failed']);
    exit;
}

// Get user's IP address - multiple fallback methods
$userIp = '';
if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
    $userIp = $_SERVER['HTTP_CLIENT_IP'];
} elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
    $userIp = $_SERVER['HTTP_X_FORWARDED_FOR'];
} else {
    $userIp = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
}

// Clean up IP (in case of multiple IPs in header)
$userIp = trim(explode(',', $userIp)[0]);

// Check if locations table exists and get matching location
$locationName = 'No location configured';
$isAllowed = false;
$debugMsg = '';

// Try to query locations table
$tableCheckQuery = "SHOW TABLES LIKE 'locations'";
$tableCheckResult = mysqli_query($conn, $tableCheckQuery);

if ($tableCheckResult && mysqli_num_rows($tableCheckResult) > 0) {
    // Table exists, check for IP match
    $query = "SELECT id, name, ip_address FROM locations WHERE is_active = 1";
    $result = mysqli_query($conn, $query);
    
    if ($result) {
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                $storedIp = $row['ip_address'];
                
                // Check exact match
                if ($userIp === $storedIp) {
                    $locationName = $row['name'];
                    $isAllowed = true;
                    break;
                }
                
                // Check CIDR range match (simple version)
                if (strpos($storedIp, '/') !== false) {
                    if (ipInCidr($userIp, $storedIp)) {
                        $locationName = $row['name'];
                        $isAllowed = true;
                        break;
                    }
                }
            }
            
            if (!$isAllowed) {
                $locationName = 'Not in any authorized location';
            }
        } else {
            $locationName = 'No locations configured - Admin needs to add locations';
        }
    } else {
        $locationName = 'Database error: ' . mysqli_error($conn);
    }
} else {
    $locationName = '⚠️ Setup needed: Import locations.sql in database';
}

// Simple CIDR check function
function ipInCidr($ip, $cidr) {
    if (strpos($cidr, '/') === false) {
        return $ip === $cidr;
    }
    
    list($subnet, $bits) = explode('/', $cidr);
    $ip_long = ip2long($ip);
    $subnet_long = ip2long($subnet);
    $mask = -1 << (32 - $bits);
    $subnet_long = $subnet_long & $mask;
    $ip_long = $ip_long & $mask;
    return $ip_long === $subnet_long;
}

echo json_encode([
    'ip' => $userIp,
    'allowed' => $isAllowed,
    'location_name' => $locationName,
    'user_role' => $_SESSION['role'] ?? 'staff',
    'user_id' => $_SESSION['user_id'] ?? 'N/A'
]);

mysqli_close($conn);
?>
