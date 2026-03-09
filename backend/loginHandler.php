<?php 
// Clear any output buffering to prevent whitespace issues
while (ob_get_level()) {
    ob_end_clean();
}

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-cache, must-revalidate');
header('Expires: 0');

require_once 'loginModel.php';

try {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if( $_POST["mode"]=='login'){
            $log = new Login($_POST);
        }
        elseif( $_POST["mode"]=='logout'){
            $log = new Login();
            $log->Logout($_POST);
        }
    }
    elseif ($_SERVER['REQUEST_METHOD'] === 'GET') {
        header("HTTP/1.0 405 Method Not Allowed");
        echo json_encode(['error' => 'GET method not allowed']);
        exit;
    }
} catch (Exception $e) {
    header("HTTP/1.0 500 Internal Server Error");
    echo json_encode(['error' => 'Server error: ' . $e->getMessage()]);
    exit;
}
