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
                <h1 class="h3 mb-0 text-dark fw-bold">Fee Management</h1>
                <button class="btn btn-primary rounded-pill px-4"><i class='bx bx-plus me-2'></i>Pay Online</button>
            </div>

            <?php
            $uid = $_SESSION['uid'];
            $student_id = (strpos($uid, 'P') === 0) ? substr($uid, 1) : "";
            
            $f_query = "SELECT * FROM fee_record WHERE id='$student_id' ORDER BY timestamp DESC";
            $f_res = mysqli_query($conn, $f_query);
            ?>

            <div class="row g-4 mb-4">
                <div class="col-md-4">
                    <div class="glass-card bg-primary text-white border-0 shadow-lg">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h6 class="text-white-50">Total Outstanding</h6>
                                <h2 class="fw-bold">ZK 0.00</h2>
                            </div>
                            <i class='bx bx-wallet-alt fs-1 opacity-50'></i>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="glass-card">
                        <h6 class="text-muted">Paid This Term</h6>
                        <h2 class="fw-bold text-success">ZK 2,450.00</h2>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="glass-card">
                        <h6 class="text-muted">Next Due Date</h6>
                        <h2 class="fw-bold text-warning">15 Oct, 2024</h2>
                    </div>
                </div>
            </div>

            <div class="glass-card">
                <h5 class="fw-bold mb-4 border-bottom pb-2">Recent Transactions</h5>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="bg-light">
                            <tr>
                                <th>Transaction ID</th>
                                <th>Month</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (mysqli_num_rows($f_res) > 0): ?>
                                <?php while($row = mysqli_fetch_assoc($f_res)): ?>
                                <tr>
                                    <td>#TRX-<?php echo $row['s_no']; ?></td>
                                    <td><?php echo $row['month']; ?></td>
                                    <td><span class="fw-bold">ZK <?php echo $row['total']; ?></span></td>
                                    <td>
                                        <?php if ($row['balance'] == 0): ?>
                                            <span class="badge bg-success rounded-pill px-3">Fully Paid</span>
                                        <?php else: ?>
                                            <span class="badge bg-warning rounded-pill px-3">Partial</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo date('d M Y', strtotime($row['timestamp'])); ?></td>
                                </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-muted">No transaction history available.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>
</div>

<?php include("./partials/_footer.php"); ?>
