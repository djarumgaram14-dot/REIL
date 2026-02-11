<?php
// user/like_action.php - SIMPLIFIED VERSION

// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// First, test if we can get here
file_put_contents('user/debug_log.txt', "Like action accessed at: " . date('Y-m-d H:i:s') . "\n", FILE_APPEND);

// Try to include config.php from multiple paths
$config_paths = [
    dirname(__DIR__) . '/config.php',  // from user folder
    '../config.php',                    // relative path
    realpath(dirname(__FILE__) . '/../config.php') // absolute path
];

$config_loaded = false;
foreach ($config_paths as $path) {
    if (file_exists($path)) {
        include $path;
        $config_loaded = true;
        file_put_contents('user/debug_log.txt', "Config loaded from: $path\n", FILE_APPEND);
        break;
    }
}

if (!$config_loaded) {
    file_put_contents('user/debug_log.txt', "ERROR: Config file not found!\n", FILE_APPEND);
    die(json_encode(['success' => false, 'error' => 'Config file not found']));
}

// Set header
header('Content-Type: application/json');

// Log the request
file_put_contents('user/debug_log.txt', "POST data: " . print_r($_POST, true) . "\n", FILE_APPEND);

// Simple response for testing
if (isset($_POST['id']) && isset($_POST['action'])) {
    $id = intval($_POST['id']);
    $action = $_POST['action'];
    
    file_put_contents('user/debug_log.txt', "Processing: id=$id, action=$action\n", FILE_APPEND);
    
    // Test database connection
    if (!$conn) {
        file_put_contents('user/debug_log.txt', "ERROR: Database connection failed\n", FILE_APPEND);
        echo json_encode(['success' => false, 'error' => 'Database connection failed']);
        exit();
    }
    
    // Simple test query
    $test_query = "SELECT 1 as test";
    $test_result = mysqli_query($conn, $test_query);
    
    if (!$test_result) {
        file_put_contents('user/debug_log.txt', "ERROR: Query failed: " . mysqli_error($conn) . "\n", FILE_APPEND);
        echo json_encode(['success' => false, 'error' => 'Query failed: ' . mysqli_error($conn)]);
        exit();
    }
    
    // Return success for now
    echo json_encode([
        'success' => true, 
        'likes' => 999, // test value
        'message' => 'Test successful',
        'debug' => [
            'id' => $id,
            'action' => $action,
            'ip' => $_SERVER['REMOTE_ADDR']
        ]
    ]);
    
    file_put_contents('user/debug_log.txt', "Response sent successfully\n", FILE_APPEND);
    
} else {
    file_put_contents('user/debug_log.txt', "ERROR: Missing parameters\n", FILE_APPEND);
    echo json_encode(['success' => false, 'error' => 'Missing parameters']);
}
?>