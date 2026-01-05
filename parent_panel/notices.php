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
            <div class="header d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0 text-dark fw-bold">School Notices</h1>
                <div class="btn-group">
                    <button class="btn btn-outline-primary btn-sm active">All</button>
                    <button class="btn btn-outline-primary btn-sm">Class Only</button>
                    <button class="btn btn-outline-primary btn-sm">Urgent</button>
                </div>
            </div>

            <div class="row g-4">
                <?php
                $n_query = "SELECT * FROM notice ORDER BY timestamp DESC";
                $n_res = mysqli_query($conn, $n_query);
                if (mysqli_num_rows($n_res) > 0):
                    while($notice = mysqli_fetch_assoc($n_res)):
                ?>
                <div class="col-md-6 col-lg-4">
                    <div class="glass-card h-100 d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <span class="badge <?php echo $notice['importance'] == '3' ? 'bg-danger' : ($notice['importance'] == '2' ? 'bg-warning' : 'bg-primary'); ?> rounded-pill px-3">
                                <?php echo $notice['importance'] == '3' ? 'Urgent' : ($notice['importance'] == '2' ? 'Important' : 'General'); ?>
                            </span>
                            <small class="text-muted"><i class='bx bx-time-five me-1'></i><?php echo date('d M', strtotime($notice['timestamp'])); ?></small>
                        </div>
                        <h5 class="fw-bold mb-2"><?php echo $notice['title']; ?></h5>
                        <p class="text-muted small flex-grow-1"><?php echo substr($notice['body'], 0, 150) . (strlen($notice['body']) > 150 ? '...' : ''); ?></p>
                        <div class="mt-3 pt-3 border-top d-flex justify-content-between align-items-center">
                            <div class="sender d-flex align-items-center">
                                <i class='bx bxs-user-circle text-primary fs-4 me-2'></i>
                                <span class="small text-dark fw-bold">Admin</span>
                            </div>
                            <button class="btn btn-sm btn-link text-decoration-none p-0">Read More <i class='bx bx-right-arrow-alt'></i></button>
                        </div>
                    </div>
                </div>
                <?php endwhile; else: ?>
                <div class="col-12 text-center py-5">
                    <img src="../images/no-notices.svg" style="width: 200px; opacity: 0.5;">
                    <p class="text-muted mt-3">No notices posted yet.</p>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </main>
</div>

<?php include("./partials/_footer.php"); ?>
