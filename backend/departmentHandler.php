<?php
while (ob_get_level()) {
    ob_end_clean();
}
header('Content-Type: application/json; charset=utf-8');

require_once 'departmentModel.php';

// Handle GET requests
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $mode = $_GET['mode'] ?? '';
    $department = new Department();
    if ($mode === 'list') {
        $department->List();
        exit;
    }
    if ($mode === 'search') {
        $department->Search($_GET);
        exit;
    }
}

// Handle POST requests
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $mode = $_POST['mode'] ?? '';
    $department = new Department();
    if ($mode === 'delete') {
        $department->Destroy($_POST);
        exit;
    }
    if ($mode === 'insert') {
        $department->Insert($_POST);
        exit;
    }
    if ($mode === 'update') {
        $department->Update($_POST);
        exit;
    }
    if ($mode === 'edit') {
        $department->Edit($_POST);
        exit;
    }
}

http_response_code(400);
echo json_encode(['error' => 'Invalid request']);