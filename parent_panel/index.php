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
            <!-- Page Header -->
            <div class="d-flex align-items-center justify-content-between mb-4">
                <div>
                    <h1 class="h3 mb-0 text-dark fw-bold">Parent Dashboard</h1>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="#" class="text-decoration-none text-muted">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
                        </ol>
                    </nav>
                </div>
                <div class="date text-muted small fw-bold">
                    <i class='bx bx-calendar me-1'></i>
                    <?php echo date('l, d M Y'); ?>
                </div>
            </div>

            <?php
            $uid = $_SESSION['uid'];
            // Logic to find the linked student. 
            // If parent ID is P+StudentUID, we extract it.
            $student_id = (strpos($uid, 'P') === 0) ? substr($uid, 1) : "";
            
            // If the above convention doesn't work, we search for the ID in student_guardian table
            if(empty($student_id)) {
                $check_q = "SELECT id FROM student_guardian WHERE id='$uid' LIMIT 1"; // Fallback if UID is already student ID
                $check_res = mysqli_query($conn, $check_q);
                if(mysqli_num_rows($check_res) > 0) {
                    $row = mysqli_fetch_assoc($check_res);
                    $student_id = $row['id'];
                }
            }

            // Fetch student info
            $s_query = "SELECT * FROM students WHERE id='$student_id'";
            $s_res = mysqli_query($conn, $s_query);
            $student = mysqli_fetch_assoc($s_res);
            ?>

            <?php if ($student): ?>
            <!-- Ward Summary -->
            <div class="glass-card mb-4">
                <div class="row align-items-center">
                    <div class="col-md-2 text-center">
                        <div class="profile-photo mx-auto mb-3 shadow-sm" style="width: 100px; height: 100px; overflow: hidden; border-radius: 50%; border: 4px solid var(--color-primary);">
                            <img src="<?php echo !empty($student['image']) ? '../studentUploads/'.$student['image'] : '../images/user.png'; ?>" class="w-100 h-100 object-fit-cover">
                        </div>
                    </div>
                    <div class="col-md-6 border-start ps-4">
                        <h2 class="fw-bold mb-1">Ward: <?php echo $student['fname'] . " " . $student['lname']; ?></h2>
                        <p class="text-muted"><i class='bx bxs-school me-2'></i>Grade <?php echo $student['class']; ?> - Section <?php echo $student['section']; ?></p>
                        <div class="d-flex gap-2">
                            <span class="badge bg-primary rounded-pill px-3">ID: <?php echo $student['id']; ?></span>
                            <span class="badge bg-info rounded-pill px-3"><?php echo $student['gender']; ?></span>
                        </div>
                    </div>
                    <div class="col-md-4 text-end">
                        <a href="ward.php" class="btn btn-primary rounded-pill px-4">View Detailed Profile</a>
                    </div>
                </div>
            </div>

            <!-- Insights (Metric Cards for Student) -->
            <div class="insights mb-4">
                <div class="glass-card insight-card">
                    <div class="box">
                        <div class="icon-box bg-light-primary">
                            <i class='bx bx-check-double'></i>
                        </div>
                        <div class="info">
                            <h3 id="attendance-percent">--</h3>
                            <p class="mb-0 text-muted">Attendance</p>
                        </div>
                    </div>
                </div>
                <div class="glass-card insight-card">
                    <div class="box">
                        <div class="icon-box bg-light-success">
                            <i class='bx bx-line-chart'></i>
                        </div>
                        <div class="info">
                            <h3 id="gpa-val">B+</h3>
                            <p class="mb-0 text-muted">Performance</p>
                        </div>
                    </div>
                </div>
                <div class="glass-card insight-card">
                    <div class="box">
                        <div class="icon-box bg-light-warning">
                            <i class='bx bx-credit-card'></i>
                        </div>
                        <div class="info">
                            <h3>Pending</h3>
                            <p class="mb-0 text-muted">Fee Status</p>
                        </div>
                    </div>
                </div>
                <div class="glass-card insight-card">
                    <div class="box">
                        <div class="icon-box bg-light-danger">
                            <i class='bx bx-bell'></i>
                        </div>
                        <div class="info">
                            <h3>2 New</h3>
                            <p class="mb-0 text-muted">Unread Notices</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-lg-8">
                    <!-- Attendance Graph -->
                    <div class="glass-card mb-4">
                        <h5 class="fw-bold mb-4 pb-2 border-bottom"><i class='bx bx-pie-chart-alt-2 me-2'></i>Attendance Analytics</h5>
                        <div id="piechart" style="width: 100%; height: 300px;"></div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <!-- Latest Notices -->
                    <div class="glass-card mb-4" style="height: 100%;">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h5 class="fw-bold mb-0">Recent Notices</h5>
                            <a href="notices.php" class="small text-decoration-none">View All</a>
                        </div>
                        <div class="notices-stack">
                            <?php
                            $n_query = "SELECT * FROM notice ORDER BY timestamp DESC LIMIT 3";
                            $n_res = mysqli_query($conn, $n_query);
                            while($notice = mysqli_fetch_assoc($n_res)):
                            ?>
                            <div class="notice-item p-3 rounded-3 mb-2 bg-light border-start border-4 border-primary">
                                <h6 class="fw-bold mb-1 small"><?php echo $notice['title']; ?></h6>
                                <p class="mb-0 text-muted" style="font-size: 11px;"><?php echo date('d M, Y', strtotime($notice['timestamp'])); ?></p>
                            </div>
                            <?php endwhile; ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php else: ?>
            <div class="alert alert-warning">
                <i class='bx bx-error me-2'></i> No student linked to this account. Please contact school administration.
            </div>
            <?php endif; ?>
        </div>
    </main>
</div>

<!-- Chart Script -->
<script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
<script type="text/javascript">
    google.charts.load('current', {'packages':['corechart']});
    
    document.addEventListener("DOMContentLoaded", function() {
        const studentId = '<?php echo $student_id; ?>';
        if(studentId) {
            fetch('../student_panel/fetchAttendencePercentage.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({student_id: studentId, request: 'attendance'})
            })
            .then(response => response.json())
            .then(data => {
                if(data.status === "success") {
                    const present = parseFloat(data.present);
                    const absent = parseFloat(data.absent);
                    document.getElementById('attendance-percent').innerText = Math.round(present) + "%";
                    
                    google.charts.setOnLoadCallback(() => {
                        var chartData = google.visualization.arrayToDataTable([
                            ['Status', 'Days'],
                            ['Present', present],
                            ['Absent', absent]
                        ]);
                        var options = {
                            pieHole: 0.5,
                            colors: ['#06D6A0', '#EF6C00'],
                            backgroundColor: 'transparent',
                            legend: 'none',
                            chartArea: {width: '90%', height: '90%'}
                        };
                        var chart = new google.visualization.PieChart(document.getElementById('piechart'));
                        chart.draw(chartData, options);
                    });
                }
            });
        }
    });
</script>

<?php include("./partials/_footer.php"); ?>
