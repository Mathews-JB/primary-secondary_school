<?php
session_start();
include("config.php");

if (isset($_POST['theme']) && isset($_SESSION['uid'])) {
    $theme = mysqli_real_escape_string($conn, $_POST['theme']);
    $uid = $_SESSION['uid'];
    
    $query = "UPDATE users SET theme = '$theme' WHERE id = '$uid'";
    if (mysqli_query($conn, $query)) {
        echo "success";
    } else {
        echo "error";
    }
} else {
    echo "invalid request";
}
?>
