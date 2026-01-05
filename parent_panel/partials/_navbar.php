<nav>
    <i class='bx bx-menu' id="mobile-toggle"></i>
    <form action="#">
        <div class="form-input">
            <input type="search" placeholder="Search notices, reports...">
            <button type="submit" class="search-btn"><i class='bx bx-search'></i></button>
        </div>
    </form>
    
    <div class="nav-right">
        <div class="theme-toggler">
            <i class='bx bx-sun active'></i>
            <i class='bx bx-moon'></i>
        </div>
        
        <a href="notices.php" class="notif">
            <i class='bx bx-bell icon-hover-circle'></i>
            <span class="count">3</span>
        </a>
        
        <div class="profile">
            <?php
            $uid = $_SESSION['uid'];
            $p_query = "SELECT image, fname FROM admins WHERE id='$uid' UNION SELECT image, fname FROM teachers WHERE id='$uid'"; 
            // Note: Parents might be in student_guardian or a new table. 
            // For now, let's assume parent profile info is in student_guardian linked to student.
            ?>
            <div class="profile-info d-none d-md-block">
                <p class="mb-0 fw-bold">Parent Portal</p>
                <small class="text-muted">ID: <?php echo $uid; ?></small>
            </div>
            <img src="../images/user.png" class="profile-img">
        </div>
    </div>
</nav>
