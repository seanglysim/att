<?php
while (ob_get_level()) {
    ob_end_clean();
}
header('Content-Type: application/json; charset=utf-8');

require_once 'locationModel.php';

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $mode = $_GET['mode'] ?? '';
    $location = new Location();
    
    if ($mode === 'list') {
        $location->List($_GET);
        exit;
    }
    if ($mode === 'edit') {
        $location->Edit($_GET);
        exit;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $mode = $_POST['mode'] ?? '';
    $location = new Location();
    
    if ($mode === 'create') {
        $location->Insert($_POST);
        exit;
    }
    if ($mode === 'update') {
        $location->Update($_POST);
        exit;
    }
    if ($mode === 'delete') {
        $location->Delete($_POST);
        exit;
    }
}

http_response_code(400);
echo json_encode(['error' => 'Invalid request']);
?>
