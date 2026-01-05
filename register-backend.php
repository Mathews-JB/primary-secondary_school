<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

$response = array();
$response['status'] = '';
$response['message'] = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    include('assets/config.php');
    
    // Get form data
    $fname = mysqli_real_escape_string($conn, $_POST['fname']);
    $lname = mysqli_real_escape_string($conn, $_POST['lname']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $gender = mysqli_real_escape_string($conn, $_POST['gender']);
    $dob = mysqli_real_escape_string($conn, $_POST['dob']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    
    // Validate email format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $response['status'] = 'ERROR';
        $response['message'] = 'Invalid email format!';
        echo json_encode($response);
        exit();
    }
    
    // Check if email already exists
    $check_sql = "SELECT * FROM `users` WHERE `email` = ?";
    $stmt = mysqli_prepare($conn, $check_sql);
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    if (mysqli_num_rows($result) > 0) {
        $response['status'] = 'ERROR';
        $response['message'] = 'Email already registered!';
        mysqli_stmt_close($stmt);
        echo json_encode($response);
        exit();
    }
    mysqli_stmt_close($stmt);
    
    // Generate unique ID for admin
    $id = 'A' . time();
    
    // Hash the password
    $password_hash = password_hash($password, PASSWORD_DEFAULT);
    
    // Insert into users table
    $user_sql = "INSERT INTO `users` (`id`, `email`, `password_hash`, `role`, `theme`) VALUES (?, ?, ?, 'admin', 'light')";
    $stmt1 = mysqli_prepare($conn, $user_sql);
    mysqli_stmt_bind_param($stmt1, "sss", $id, $email, $password_hash);
    
    if (mysqli_stmt_execute($stmt1)) {
        // Insert into admins table
        $admin_sql = "INSERT INTO `admins` (`id`, `fname`, `lname`, `dob`, `phone`, `gender`, `address`) VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt2 = mysqli_prepare($conn, $admin_sql);
        mysqli_stmt_bind_param($stmt2, "sssssss", $id, $fname, $lname, $dob, $phone, $gender, $address);
        
        if (mysqli_stmt_execute($stmt2)) {
            $response['status'] = 'success';
            $response['message'] = 'Registration successful! You can now login.';
        } else {
            $response['status'] = 'ERROR';
            $response['message'] = 'Error creating admin profile: ' . mysqli_error($conn);
        }
        mysqli_stmt_close($stmt2);
    } else {
        $response['status'] = 'ERROR';
        $response['message'] = 'Error creating user account: ' . mysqli_error($conn);
    }
    mysqli_stmt_close($stmt1);
    
} else {
    $response['status'] = 'ERROR';
    $response['message'] = 'Invalid request method!';
}

echo json_encode($response);
mysqli_close($conn);

