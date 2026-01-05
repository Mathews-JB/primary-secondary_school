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
                <h1 class="h3 mb-0 text-dark fw-bold">Attendance History</h1>
                <p class="text-muted small">Daily attendance records for your ward</p>
            </div>

            <?php
            $uid = $_SESSION['uid'];
            $student_id = (strpos($uid, 'P') === 0) ? substr($uid, 1) : "";
            
            // Monthly stats logic
            $month = date('m');
            $year = date('Y');
            
            $a_query = "SELECT date, attendence FROM attendence WHERE student_id='$student_id' ORDER BY date DESC LIMIT 31";
            $a_res = mysqli_query($conn, $a_query);
            ?>

            <div class="row">
                <div class="col-lg-4">
                    <div class="glass-card mb-4 text-center">
                        <h6 class="text-muted mb-3">Overall Performance</h6>
                        <div id="attendance-donut" style="height: 200px;"></div>
                        <div class="mt-3">
                            <span class="badge bg-success rounded-pill px-3 me-2">Present</span>
                            <span class="badge bg-danger rounded-pill px-3">Absent</span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-8">
                    <div class="glass-card">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Day</th>
                                        <th>Status</th>
                                        <th>Session</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (mysqli_num_rows($a_res) > 0): ?>
                                        <?php while($row = mysqli_fetch_assoc($a_res)): ?>
                                        <tr>
                                            <td><span class="fw-bold"><?php echo date('d M Y', strtotime($row['date'])); ?></span></td>
                                            <td class="text-muted"><?php echo date('l', strtotime($row['date'])); ?></td>
                                            <td>
                                                <?php if ($row['attendence'] == '1'): ?>
                                                    <span class="text-success"><i class='bx bxs-check-circle me-1'></i> Present</span>
                                                <?php else: ?>
                                                    <span class="text-danger"><i class='bx bxs-x-circle me-1'></i> Absent</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>Regular</td>
                                        </tr>
                                        <?php endwhile; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="4" class="text-center py-4 text-muted">No attendance records found for this period.</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>

<script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
<script type="text/javascript">
    google.charts.load('current', {'packages':['corechart']});
    google.charts.setOnLoadCallback(drawChart);

    function drawChart() {
        var data = google.visualization.arrayToDataTable([
            ['Status', 'Days'],
            ['Present', 22],
            ['Absent', 3]
        ]);

        var options = {
            pieHole: 0.6,
            colors: ['#06D6A0', '#EF6C00'],
            backgroundColor: 'transparent',
            legend: 'none',
            chartArea: {width: '100%', height: '100%'}
        };

        var chart = new google.visualization.PieChart(document.getElementById('attendance-donut'));
        chart.draw(data, options);
    }
</script>

<?php include("./partials/_footer.php"); ?>
