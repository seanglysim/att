<?php
// Clear any output buffering and set JSON header FIRST
while (ob_get_level()) {
    ob_end_clean();
}
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-cache, must-revalidate');
header('Expires: 0');

// Suppress warnings to prevent JSON corruption
error_reporting(E_ERROR | E_PARSE);
ini_set('display_errors', '0');

// Custom error handler to prevent JSON corruption
set_error_handler(function($errno, $errstr, $errfile, $errline) {
    // Log errors but don't output to prevent JSON corruption
    error_log("[$errno] $errstr ($errfile:$errline)");
    return true;
});

require_once 'attendanceModel.php';
require_once 'systemInfo.php';

try {
    // Attendance Create 
    /**
     * សម្រាប់ Method  POST ☕
     */
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        if(isset($_POST["mode"]) && $_POST["mode"] =='clockin'){
          $attendance = new Attendance();
          $attendance->ClockIn($_POST);
        }
        if(isset($_POST["mode"]) && $_POST["mode"] =='clockout'){
          $attendance = new Attendance();
          $attendance->ClockOut($_POST);
        }
    }
    /**
     * សម្រាប់ Method  GET ☕
     */
    if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            //យក ទិន្នន័យ
        if(isset($_GET["mode"]) && $_GET["mode"] =='list'){
            $attendance = new Attendance();
            $attendance->List($_GET);
        }
        if(isset($_GET["mode"]) && $_GET["mode"] =='list-today'){
            $attendance = new Attendance();
            $attendance->ListToday($_GET);
        }
        if(isset($_GET['mode']) && $_GET['mode'] =='filter'){
          $attendance = new Attendance();
          $attendance->Filter($_GET);
        }
    }
    
    // If we reach here without exit(), return error
    exit(json_encode(['error' => 'Invalid request or mode not specified']));
    
} catch (Exception $e) {
    // If any uncaught exception, return JSON error
    header('Content-Type: application/json; charset=utf-8');
    exit(json_encode(['error' => 'Server error: ' . $e->getMessage()]));
} catch (Throwable $e) {
    // Catch any other errors (TypeError, etc)
    header('Content-Type: application/json; charset=utf-8');
    exit(json_encode(['error' => 'Fatal error: ' . $e->getMessage()]));
}
?>