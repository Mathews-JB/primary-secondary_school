<?php
session_start();
include("config.php");

header('Content-Type: text/plain');

if(!isset($_SESSION['uid'])){
    echo "error: not logged in";
    exit();
}

if(!isset($_POST['palette'])){
    echo "error: no palette specified";
    exit();
}

$palette = $_POST['palette'];
$uid = $_SESSION['uid'];

$allowed_palettes = ['theme-blue', 'theme-purple', 'theme-green', 'theme-orange', 'theme-pink', 'theme-dark'];
if (!in_array($palette, $allowed_palettes)) {
    echo "error: invalid palette";
    exit();
}

$query = "UPDATE `users` SET `color_palette` = ? WHERE `users`.`id` = ?";
$stmt = mysqli_prepare($conn, $query);

if(!$stmt){
    echo "error: database error";
    exit();
}

mysqli_stmt_bind_param($stmt, "ss", $palette, $uid);
$result = mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);

if($result){
    echo "success";
} else {
    echo "error: update failed";
}
?>
