<!DOCTYPE html>
<html>
<head>
    <title>Test Registration</title>
</head>
<body>
    <h2>Simple Registration Test</h2>
    <form action="register-backend.php" method="POST">
        <p><input type="text" name="fname" placeholder="First Name" value="Test" required></p>
        <p><input type="text" name="lname" placeholder="Last Name" value="User" required></p>
        <p><input type="email" name="email" placeholder="Email" value="test<?php echo time(); ?>@test.com" required></p>
        <p><input type="tel" name="phone" placeholder="Phone" value="1234567890" required></p>
        <p><input type="date" name="dob" value="2000-01-01" required></p>
        <p>
            <select name="gender" required>
                <option value="male">Male</option>
            </select>
        </p>
        <p><input type="text" name="address" placeholder="Address" value="Test Address" required></p>
        <p><input type="password" name="password" placeholder="Password" value="test123" required></p>
        <p><button type="submit">Register</button></p>
    </form>
    
    <hr>
    <h3>Check Database</h3>
    <?php
    include('assets/config.php');
    $result = mysqli_query($conn, "SELECT * FROM users ORDER BY s_no DESC LIMIT 5");
    echo "<table border='1'><tr><th>ID</th><th>Email</th><th>Role</th></tr>";
    while($row = mysqli_fetch_assoc($result)) {
        echo "<tr><td>{$row['id']}</td><td>{$row['email']}</td><td>{$row['role']}</td></tr>";
    }
    echo "</table>";
    ?>
</body>
</html>
