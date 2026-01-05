<div class="sidebar">
    <a href="index.php" class="logo">
        <i class='bx bx-group'></i>
        <div class="logo-name"><span class="text-warning">S</span><span class="darkTextColor">M</span><span class="text-warning">A</span></div>
    </a>
    
    <ul class="side-menu-opener">
        <li>
            <i class='bx bx-menu' id="sidebarToggle"></i>
        </li>
    </ul>

    <ul class="side-menu">
        <li class="<?php echo (basename($_SERVER['PHP_SELF']) == 'index.php') ? 'active' : ''; ?>">
            <a href="index.php"><i class='bx bxs-dashboard'></i>Overview</a>
        </li>
        <li class="<?php echo (basename($_SERVER['PHP_SELF']) == 'ward.php') ? 'active' : ''; ?>">
            <a href="ward.php"><i class='bx bxs-user-detail'></i>My Ward</a>
        </li>
        <li class="<?php echo (basename($_SERVER['PHP_SELF']) == 'attendance.php') ? 'active' : ''; ?>">
            <a href="attendance.php"><i class='bx bx-calendar-check'></i>Attendance</a>
        </li>
        <li class="<?php echo (basename($_SERVER['PHP_SELF']) == 'results.php') ? 'active' : ''; ?>">
            <a href="results.php"><i class='bx bx-bar-chart-alt-2'></i>Academic Progress</a>
        </li>
        <li class="<?php echo (basename($_SERVER['PHP_SELF']) == 'fees.php') ? 'active' : ''; ?>">
            <a href="fees.php"><i class='bx bx-credit-card'></i>Fee Status</a>
        </li>
        <li class="<?php echo (basename($_SERVER['PHP_SELF']) == 'notices.php') ? 'active' : ''; ?>">
            <a href="notices.php"><i class='bx bx-news'></i>Notices</a>
        </li>
    </ul>

    <ul class="side-menu mt-auto">
        <li class="<?php echo (basename($_SERVER['PHP_SELF']) == 'settings.php') ? 'active' : ''; ?>">
            <a href="settings.php"><i class='bx bx-cog'></i>Settings</a>
        </li>
        <li>
            <a href="logout.php" class="logout"><i class='bx bx-log-out-circle'></i>Logout</a>
        </li>
    </ul>
</div>
