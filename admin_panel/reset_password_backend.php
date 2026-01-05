<?php
include("../assets/config.php");

header('Content-Type: application/json');

// Check if admin is logged in (you should implement proper session checks)
session_start();
// if (!isset($_SESSION['admin_id'])) {
//     echo json_encode(['success' => false, 'message' => 'Unauthorized']);
//     exit;
// }

if (isset($_GET['action']) && $_GET['action'] == 'search') {
    $query = $_GET['query'];
    $searchTerm = "%$query%";
    
    // Search in users table
    $sql = "SELECT id, email, role FROM users WHERE id LIKE ? OR email LIKE ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $searchTerm, $searchTerm);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $users = [];
    while ($row = $result->fetch_assoc()) {
        // Filter out admins from the list to prevent accidental admin resets
        if ($row['role'] != 'admin') {
            $users[] = $row;
        }
    }
    
    echo json_encode($users);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'reset') {
    $userId = $_POST['user_id'];
    $newPassword = "password123";
    $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
    
    $sql = "UPDATE users SET password_hash = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $hashedPassword, $userId);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Database error']);
    }
    exit;
}
?>
