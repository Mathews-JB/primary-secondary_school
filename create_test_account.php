<?php
// Simple script to create a test admin account
// Password: test123

$server = "localhost";
$user = "root";
$password = "";
$db = "_sms";

$conn = mysqli_connect($server, $user, $password, $db);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Create password hash for "test123"
$password_hash = password_hash("test123", PASSWORD_DEFAULT);

// Check if test account already exists
$check_sql = "SELECT * FROM users WHERE email = 'test@admin.com'";
$result = mysqli_query($conn, $check_sql);

if (mysqli_num_rows($result) > 0) {
    // Update existing account
    $update_sql = "UPDATE users SET password_hash = ? WHERE email = 'test@admin.com'";
    $stmt = mysqli_prepare($conn, $update_sql);
    mysqli_stmt_bind_param($stmt, "s", $password_hash);
    mysqli_stmt_execute($stmt);
    echo "Test account password updated!<br>";
} else {
    // Create new test admin account
    $id = "A" . time();
    
    // Insert into users table
    $user_sql = "INSERT INTO users (id, email, password_hash, role, theme) VALUES (?, 'test@admin.com', ?, 'admin', 'light')";
    $stmt = mysqli_prepare($conn, $user_sql);
    mysqli_stmt_bind_param($stmt, "ss", $id, $password_hash);
    mysqli_stmt_execute($stmt);
    
    // Insert into admins table
    $admin_sql = "INSERT INTO admins (id, fname, lname, dob, phone, gender, address) VALUES (?, 'Test', 'Admin', '01/01/2000', '1234567890', 'male', 'Test Address')";
    $stmt2 = mysqli_prepare($conn, $admin_sql);
    mysqli_stmt_bind_param($stmt2, "s", $id);
    mysqli_stmt_execute($stmt2);
    
    echo "New test account created!<br>";
}

echo "<h2>Test Account Credentials:</h2>";
echo "<strong>Email:</strong> test@admin.com<br>";
echo "<strong>Password:</strong> test123<br>";
echo "<br><a href='login.php'>Go to Login Page</a>";

mysqli_close($conn);
?>
