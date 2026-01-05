<?php 
include("../assets/config.php");
include("./partials/_header.php"); 
?>

<!-- Sidebar -->
<?php include("./partials/_sidebar.php"); ?>

<!-- Main Content -->
<div class="content">
    <!-- Navbar -->
    <?php include("./partials/_navbar.php"); ?>

    <main>
        <div class="container-fluid pt-4 px-4">
            <div class="header mb-4">
                <h1 class="h3 mb-0 text-dark fw-bold">Account Settings</h1>
                <p class="text-muted small">Manage your security and preferences</p>
            </div>

            <div class="row g-4">
                <!-- Change Password -->
                <div class="col-lg-6">
                    <div class="glass-card h-100">
                        <div class="d-flex align-items-center mb-4">
                            <div class="icon-box bg-light-danger me-3" style="width: 45px; height: 45px; border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                                <i class='bx bx-lock-alt fs-4'></i>
                            </div>
                            <h5 class="fw-bold mb-0">Security & Password</h5>
                        </div>
                        
                        <form action="#" method="post" id="passwordForm">
                            <div class="mb-3">
                                <label class="form-label small text-muted">Current Password</label>
                                <input type="password" class="form-control" name="current" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small text-muted">New Password</label>
                                <input type="password" class="form-control" name="new" required>
                            </div>
                            <div class="mb-4">
                                <label class="form-label small text-muted">Confirm New Password</label>
                                <input type="password" class="form-control" name="repeat" required>
                            </div>
                            <div class="d-grid">
                                <button type="submit" name="submit" class="btn btn-primary rounded-pill">Update Password</button>
                            </div>
                        </form>

                        <?php
                        if(isset($_POST['submit'])){
                            $id = $_SESSION['uid'];
                            $current = $_POST['current'];
                            $new = $_POST['new'];
                            $repeat = $_POST['repeat'];

                            $result = mysqli_query($conn, "SELECT password_hash FROM users WHERE id='$id'");
                            if($row = mysqli_fetch_assoc($result)){
                                if(password_verify($current, $row['password_hash'])){
                                    if($new === $repeat){
                                        $new_hash = password_hash($new, PASSWORD_DEFAULT);
                                        if(mysqli_query($conn, "UPDATE users SET password_hash='$new_hash' WHERE id='$id'")){
                                            echo "<div class='alert alert-success mt-3 small py-2'>Password updated successfully!</div>";
                                        } else {
                                            echo "<div class='alert alert-danger mt-3 small py-2'>Update failed.</div>";
                                        }
                                    } else {
                                        echo "<div class='alert alert-danger mt-3 small py-2'>Passwords do not match.</div>";
                                    }
                                } else {
                                    echo "<div class='alert alert-danger mt-3 small py-2'>Incorrect current password.</div>";
                                }
                            }
                        }
                        ?>
                    </div>
                </div>

                <!-- Preferences -->
                <div class="col-lg-6">
                    <div class="glass-card h-100">
                        <div class="d-flex align-items-center mb-4">
                            <div class="icon-box bg-light-primary me-3" style="width: 45px; height: 45px; border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                                <i class='bx bx-palette fs-4'></i>
                            </div>
                            <h5 class="fw-bold mb-0">Appearance & Themes</h5>
                        </div>

                        <div class="theme-selection mb-4">
                            <label class="form-label small text-muted d-block">System Theme</label>
                            <div class="d-flex gap-3">
                                <div class="theme-opt p-3 border rounded-3 flex-fill text-center cursor-pointer <?php echo ($theme != 'dark') ? 'border-primary bg-light' : ''; ?>" onclick="updateThemePref('light')">
                                    <i class='bx bx-sun fs-2 d-block mb-2'></i>
                                    <span class="small fw-bold">Light Mode</span>
                                </div>
                                <div class="theme-opt p-3 border rounded-3 flex-fill text-center cursor-pointer <?php echo ($theme == 'dark') ? 'border-primary bg-dark text-white' : ''; ?>" onclick="updateThemePref('dark')">
                                    <i class='bx bx-moon fs-2 d-block mb-2'></i>
                                    <span class="small fw-bold">Dark Mode</span>
                                </div>
                            </div>
                        </div>

                        <div class="info-section p-3 bg-light rounded-3 border-start border-4 border-info">
                            <h6 class="fw-bold mb-1"><i class='bx bx-info-circle me-1'></i> Quick Note</h6>
                            <p class="small text-muted mb-0">These settings are saved to your profile and will persist across all your devices.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>

<script>
function updateThemePref(theme) {
    const formData = new FormData();
    formData.append('theme', theme);
    
    fetch('../assets/updateTheme.php', {
        method: 'POST',
        body: formData
    })
    .then(r => r.text())
    .then(data => {
        if(data.trim() === 'success') {
            if(theme === 'dark') {
                document.body.classList.add('dark');
            } else {
                document.body.classList.remove('dark');
            }
            location.reload(); // Reload to apply all styles correctly
        }
    });
}
</script>

<?php include("./partials/_footer.php"); ?>
