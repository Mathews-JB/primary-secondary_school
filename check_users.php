<?php
include('assets/config.php');
$result = mysqli_query($conn, "SELECT * FROM users ORDER BY s_no DESC LIMIT 5");
echo "Last 5 Users:\n";
while($row = mysqli_fetch_assoc($result)) {
    echo "ID: " . $row['id'] . " | Email: " . $row['email'] . " | Role: " . $row['role'] . "\n";
}
?>
