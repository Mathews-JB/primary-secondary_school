<?php
// Mock POST data
$_SERVER['REQUEST_METHOD'] = 'POST';
$_POST['fname'] = 'Test';
$_POST['lname'] = 'User';
$_POST['email'] = 'cli_test_' . time() . '@test.com';
$_POST['password'] = 'test123456';
$_POST['phone'] = '1234567890';
$_POST['gender'] = 'male';
$_POST['dob'] = '2000-01-01';
$_POST['address'] = '123 Test St';

// Capture output
ob_start();
include 'register-backend.php';
$output = ob_get_clean();

echo "Output from register-backend.php:\n";
echo $output . "\n";

// Decode JSON to check status
$json = json_decode($output, true);
if ($json) {
    echo "Status: " . $json['status'] . "\n";
    echo "Message: " . $json['message'] . "\n";
} else {
    echo "Failed to decode JSON response.\n";
}
?>
