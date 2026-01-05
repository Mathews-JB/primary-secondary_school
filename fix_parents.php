<?php
include("assets/config.php");

$query = "SELECT id, email, password_hash FROM users WHERE role = 'student'";
$result = mysqli_query($conn, $query);

echo "Checking for missing parent accounts...<br>";

while ($row = mysqli_fetch_assoc($result)) {
    $studentId = $row['id'];
    $parentId = "P" . $studentId;
    $parentEmail = "p." . $row['email'];
    $passHash = $row['password_hash'];

    $check = mysqli_query($conn, "SELECT id FROM users WHERE id = '$parentId'");
    if (mysqli_num_rows($check) == 0) {
        $insert = mysqli_query($conn, "INSERT INTO users (id, email, password_hash, role) VALUES ('$parentId', '$parentEmail', '$passHash', 'parent')");
        if ($insert) {
            echo "Created parent account for student $studentId ($parentEmail)<br>";
        } else {
            echo "Failed to create parent account for student $studentId<br>";
        }
    } else {
        echo "Parent account already exists for student $studentId<br>";
    }
}

echo "Done!";
?>
