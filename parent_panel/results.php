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
                <h1 class="h3 mb-0 text-dark fw-bold">Academic Progress</h1>
                <p class="text-muted small">Viewing exam results and performance reports</p>
            </div>

            <?php
            $uid = $_SESSION['uid'];
            $student_id = (strpos($uid, 'P') === 0) ? substr($uid, 1) : "";
            
            // Fetch exams results
            $r_query = "SELECT e.exam_title, e.subject, m.marks, e.total_marks, e.passing_marks, e.timestamp 
                        FROM marks m 
                        JOIN exams e ON m.exam_id = e.exam_id 
                        WHERE m.student_id = '$student_id' 
                        ORDER BY e.timestamp DESC";
            $r_res = mysqli_query($conn, $r_query);
            ?>

            <div class="glass-card">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="bg-light">
                            <tr>
                                <th>Exam Title</th>
                                <th>Subject</th>
                                <th>Score</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (mysqli_num_rows($r_res) > 0): ?>
                                <?php while($row = mysqli_fetch_assoc($r_res)): 
                                    $is_passed = (float)$row['marks'] >= (float)$row['passing_marks'];
                                ?>
                                <tr>
                                    <td><span class="fw-bold"><?php echo $row['exam_title']; ?></span></td>
                                    <td><?php echo $row['subject']; ?></td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <span class="me-2 fw-bold"><?php echo $row['marks']; ?> / <?php echo $row['total_marks']; ?></span>
                                            <small class="text-muted">(<?php echo round(($row['marks']/$row['total_marks'])*100, 1); ?>%)</small>
                                        </div>
                                    </td>
                                    <td>
                                        <?php if ($is_passed): ?>
                                            <span class="badge bg-success rounded-pill px-3">Pass</span>
                                        <?php else: ?>
                                            <span class="badge bg-danger rounded-pill px-3">Fail</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo date('d M Y', strtotime($row['timestamp'])); ?></td>
                                    <td>
                                        <button class="btn btn-sm btn-light border"><i class='bx bx-printer me-1'></i> Print</button>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-muted">No result records found for this student.</td>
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
