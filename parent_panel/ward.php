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
                <h1 class="h3 mb-0 text-dark fw-bold">My Ward's Profile</h1>
            </div>

            <?php
            $uid = $_SESSION['uid'];
            $student_id = (strpos($uid, 'P') === 0) ? substr($uid, 1) : "";
            
            $s_query = "SELECT * FROM students WHERE id='$student_id'";
            $s_res = mysqli_query($conn, $s_query);
            $student = mysqli_fetch_assoc($s_res);

            $g_query = "SELECT * FROM student_guardian WHERE id='$student_id'";
            $g_res = mysqli_query($conn, $g_query);
            $guardian = mysqli_fetch_assoc($g_res);
            ?>

            <?php if ($student): ?>
            <div class="row">
                <div class="col-lg-4">
                    <div class="glass-card text-center mb-4">
                        <div class="profile-photo mx-auto mb-3 shadow-sm" style="width: 150px; height: 150px; overflow: hidden; border-radius: 50%; border: 5px solid var(--color-primary);">
                            <img src="<?php echo !empty($student['image']) ? '../studentUploads/'.$student['image'] : '../images/user.png'; ?>" class="w-100 h-100 object-fit-cover">
                        </div>
                        <h4 class="fw-bold"><?php echo $student['fname'] . " " . $student['lname']; ?></h4>
                        <p class="text-muted small">Student ID: <?php echo $student['id']; ?></p>
                        <div class="d-grid gap-2 mt-4">
                            <button class="btn btn-outline-primary rounded-pill mb-2"><i class='bx bx-message-square-detail me-2'></i>Message Teacher</button>
                            <button class="btn btn-light border rounded-pill"><i class='bx bx-download me-2'></i>Download ID Card</button>
                        </div>
                    </div>
                </div>
                <div class="col-lg-8">
                    <div class="glass-card mb-4">
                        <h5 class="fw-bold mb-4 border-bottom pb-2">Personal Information</h5>
                        <div class="row g-3">
                            <div class="col-sm-6">
                                <label class="text-muted small d-block">Full Name</label>
                                <p class="fw-bold"><?php echo $student['fname'] . " " . $student['lname']; ?></p>
                            </div>
                            <div class="col-sm-6">
                                <label class="text-muted small d-block">Father's Name</label>
                                <p class="fw-bold"><?php echo $student['father']; ?></p>
                            </div>
                            <div class="col-sm-6">
                                <label class="text-muted small d-block">Class / Section</label>
                                <p class="fw-bold"><?php echo $student['class'] . " / " . $student['section']; ?></p>
                            </div>
                            <div class="col-sm-6">
                                <label class="text-muted small d-block">Date of Birth</label>
                                <p class="fw-bold"><?php echo $student['dob']; ?></p>
                            </div>
                            <div class="col-sm-6">
                                <label class="text-muted small d-block">Gender</label>
                                <p class="fw-bold"><?php echo $student['gender']; ?></p>
                            </div>
                            <div class="col-sm-6">
                                <label class="text-muted small d-block">Phone Number</label>
                                <p class="fw-bold"><?php echo $student['phone']; ?></p>
                            </div>
                        </div>
                    </div>

                    <div class="glass-card mb-4">
                        <h5 class="fw-bold mb-4 border-bottom pb-2">Emergency Contact (Guardian)</h5>
                        <?php if ($guardian): ?>
                        <div class="row g-3">
                            <div class="col-sm-6">
                                <label class="text-muted small d-block">Guardian Name</label>
                                <p class="fw-bold"><?php echo $guardian['gname']; ?></p>
                            </div>
                            <div class="col-sm-6">
                                <label class="text-muted small d-block">Relationship</label>
                                <p class="fw-bold"><?php echo $guardian['relation']; ?></p>
                            </div>
                            <div class="col-sm-6">
                                <label class="text-muted small d-block">Guardian Phone</label>
                                <p class="fw-bold"><?php echo $guardian['gphone']; ?></p>
                            </div>
                            <div class="col-sm-12">
                                <label class="text-muted small d-block">Guardian Address</label>
                                <p class="fw-bold"><?php echo $guardian['gaddress'] . ", " . $guardian['gcity']; ?></p>
                            </div>
                        </div>
                        <?php else: ?>
                        <p class="text-muted">No guardian details found.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php else: ?>
            <div class="alert alert-danger">No student profile access.</div>
            <?php endif; ?>
        </div>
    </main>
</div>

<?php include("./partials/_footer.php"); ?>
