<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['uid'])) {
    header("Location: ../login.php");
    exit();
}

include("../assets/config.php");
$uid = $_SESSION['uid'];

$query = "SELECT role FROM users WHERE id = '$uid'";
$result = mysqli_query($conn, $query);
$row = mysqli_fetch_array($result);

if ($row['role'] != 'parent') {
    header("Location: ../login.php");
    exit();
}
?>
