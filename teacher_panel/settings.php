<?php include('partials/_header.php') ?>

<div class="modal fade" id="edit-confirmation-modal" tabindex="-1" aria-labelledby="exampleModalLabel"
    aria-hidden="true">
    <div class="modal-dialog  modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
            </div>
            <div class="modal-body">
                <strong>Do you want to edit your profile.</strong>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-danger" id="EditProfileBtn">Edit</button>
            </div>
        </div>
    </div>
</div>
 
<div class='toast-container position-fixed text-success bottom-0 end-0 p-3' style="z-index: 9000;">
    <div id='liveToast' class='toast' role='alert' aria-live='assertive' aria-atomic='true' style="color:black;">
    <div class='d-flex'>
      <div class='toast-body' id="toast-alert-message">
        
      </div>
      <button type='button' class='btn-close me-2 m-auto text-danger' data-bs-dismiss='toast' aria-label='Close'></button>
    </div>
    </div>
  </div>

    <!-- edit profile model -->
    <div class="modal" style="z-index: 2000;" id="edit-profile-model" tabindex="-1" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Edit Profile</h1>
                    <button type="button" class="close mr-2" data-bs-dismiss="modal" aria-label="Close"><i
                            class='bx bx-x'></i></button>
                </div>

                <form class="needs-validation" id="editProfileForm" novalidate>
                <div class="modal-body">
                    <div class="container">
                    <div class="mb-2">
                            <label for="fullname" class="form-label">Full Name</label>
                            <div class="row">
                                <div class="col">
                                    <input type="text" class="form-control" placeholder="First name"
                                        aria-label="First name" id="eidtFname" name="fname" required>
                                    <div class="invalid-feedback">
                                        required!
                                    </div>
                                </div>
                                <div class="col">
                                    <input type="text" class="form-control" placeholder="Last name"
                                        aria-label="Last name" id="editLname" name="lname" required>
                                    <div class="invalid-feedback">
                                        required!
                                    </div>
                                </div>
                            </div>
                        </div>

                       

                        <div class="mb-2">
                            <label for="editEmail" class="form-label">Email</label>
                            <input type="email" class="form-control" id="editEmail" name="email"
                                aria-describedby="emailHelp" required>

                                <div class="invalid-feedback">
                                        invalid email!
                                    </div>
                        </div>

                        <div class="mb-2">
                            <div class="row">
                                <div class="col-6">
                                    <label for="dob" class="form-label">Date of Birth</label>
                                    <input type="date" class="form-control" id="editDOB" acceptaria-describedby="emailHelp"
                                        name="dob" required>
                                    <div class="invalid-feedback">
                                        required!
                                    </div>
                                </div>
                                <div class="col-6 student-image">

                                    <label for="gender" class="form-label">Gender</label>
                                    <select class="form-select" id="editGender" name="gender" style="width:100%;" required>
                                        <option selected disabled value="">--select--</option>
                                        <option value="Male">Male</option>
                                        <option value="Female">Female</option>
                                        <option value="Other">Other</option>
                                    </select>
                                    <div class="invalid-feedback">
                                        required!
                                    </div>
                                </div>
                            </div>
                        </div>


                        <div class="mb-2">
                            <label for="editPhone" class="form-label">Phone Number</label>
                            <input type="tel" class="form-control" id="editPhone" name="phone"
                                placeholder="Enter phone number" required>
                            <div class="valid-feedback">
                            </div>
                            <div class="invalid-feedback" id="phone-mdg">
                                Please enter a valid 10-digit phone number.
                            </div>
                        </div>

                        <div class="mb-2">
                            <label for="editAddress" class="form-label">Address</label>
                            <textarea class="form-control" id="editAddress" name="address" rows="2" required></textarea>
                            <div class="invalid-feedback">
                                       this field can't be empty!
                                    </div>
                        </div>


                    </div>
                </div>
                <div class="modal-footer">

                    <button type="button" class="btn btn-primary" id="saveChangesBtn"></i><span>
                            <small>Save Changes</small></span>
                        </button>
                </div>

                </form>
            </div>
        </div>
    </div>
    </div>

    <!-- end of edit profile model-->

    <!--change pswd-->
    <div class="modal" style="z-index: 2000;" id="change-password" tabindex="-1" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Change Password</h1>
                    <button type="button" class="close mr-2" data-bs-dismiss="modal" aria-label="Close"><i
                            class='bx bx-x'></i></button>
                </div>
                <form class="needs-validation" id="changePasswordForm" novalidate>
                    <div class="modal-body">
                        <div class="container my-3">
                            <div class="mb-3">
                                <label for="currentPass" class="form-label">Current Password</label>
                                <input type="text" class="form-control" id="currentPass" name="currentPassword" required>
                                <div class="invalid-feedback invalidCurrentPassword">
                                    required!
                                 </div>
                               
                            </div>

                            <div class="mb-3">
                                <label for="newPass" class="form-label">New Password</label>
                                <input type="text" class="form-control" id="newPass" name="newPassword" required>
                                <div class="invalid-feedback invalidNewPassword">
                                    required!
                                 </div>
                            </div>


                            <div class="mb-3">
                                <label for="confirmPass" class="form-label">Confirm Password</label>
                                <input type="text" class="form-control" id="confirmPass" name="confirmPassword " required>
                                <div class="invalid-feedback invalidConfirmPassword">
                                    required!
                                 </div>
                            </div>


                            <div class="invalid-feedback notSamePasswords">
                                    new Password and confirm password must be same!
                                 </div>
                        </div>
                    </div>
                    <div class="modal-footer">

                        <button type="button" class="btn btn-primary" id="savePasswordBtn">
                            <div><i class='bx bxs-chevrons-right'></i><span> Save</span></div>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- end of change password-->

    <!-- Sidebar -->
    <?php include('partials/_sidebar.php') ?>
    <input type="hidden" value="10" id="checkFileName">
    <!-- End of Sidebar -->

    <!-- Main Content -->
    <div class="content">
        <!-- Navbar -->
        <?php include("partials/_navbar.php"); ?>

        <!-- End of Navbar -->

        <main>
            <div class="header">
                <div class="left">
                    <h1>Settings</h1>
                    <ul class="breadcrumb">
                        <li>
                            <a href="#">
                                Update Or Manage Your Profile
                            </a>
                        </li>
                    </ul>
                </div>

            </div>
            <div class="bottom-data">

                <div class="orders">



                    <!-- Tab panes -->
                    <div class="tab-content">
                        <div class="tab-pane active" id="home" role="tabpanel" aria-labelledby="home-tab" tabindex="0">
                            <br>
                            <!-- Take attendence -->
                            <div class="attendenceTable" style="display: block;">
                                <div class="header">
                                    <i class='bx bx-receipt'></i>

                                    <h3>Profile Settings</h3>
                                    <div class="student-btns">

                                    <div class="dropdown dropdown-center">
                                    <a class="notif" data-bs-toggle="dropdown" aria-expanded="false" id="dropDownListForSubmit">
                                        <i class='bx bx-filter'></i>
                                    </a>

                                    <ul class="dropdown-menu">
                                        <li><a class="dropdown-item submit-attendence" id="remove_pic" onclick="removeProfilePic()">Remove Profile Picture</a></li>
                                        <li><a class="dropdown-item reset-attendence" id="_change_password" >Change Password</a></li>
                                        <li style="display:none;"><a class="dropdown-item reset-attendence" id="_change_profile" >Edit Profile</a></li>
                                    </ul>
                                </div>
                                    </div>
                                </div>
                                <hr>
                                <!-- general profile settinds -->


                                <!-- general profile settinds -->
                                <div class="container-fluid p-0">
                                    <div class="row g-4">
                                        <!-- Left Column: Profile Image & System Appearance -->
                                        <div class="col-lg-4">
                                            <!-- Profile Image Card -->
                                            <div class="card border-0 shadow-sm glass-card">
                                                <div class="card-header bg-transparent border-0 pt-4 pb-0 text-center">
                                                    <h5 class="card-title fw-bold text-primary mb-0">Profile Image</h5>
                                                </div>
                                                <div class="card-body text-center d-flex flex-column justify-content-center align-items-center py-4">
                                                    <div class="profile-img-container mb-3" id="profileImageBox">
                                                        <img alt="User Profile" src="../images/user.png" class="rounded-circle" id="profile-image-user">
                                                        <label for="upload-file" class="upload-icon-btn">
                                                            <i class='bx bx-camera'></i>
                                                        </label>
                                                        <input type="file" id="upload-file" class="d-none" accept=".png, .jpeg, .jpg">
                                                    </div>
                                                    <p class="small text-muted mb-0">Allowed *.jpeg, *.jpg, *.png</p>
                                                    <p class="small text-muted mb-0">Max size of 3 MB</p>
                                                </div>
                                            </div>
                                            
                                            <!-- System Appearance Card -->
                                            <div class="card mt-4 border-0 shadow-sm glass-card">
                                                <div class="card-header bg-transparent border-0 pt-3">
                                                    <h6 class="card-title fw-bold text-primary mb-0"><i class='bx bx-palette me-2'></i>System Appearance</h6>
                                                </div>
                                                <div class="card-body pb-4">
                                                    <div class="mb-4">
                                                        <label class="form-label small text-muted text-uppercase fw-bold mb-2">Color Theme</label>
                                                        <div class="d-flex flex-wrap gap-2">
                                                            <div class="palette-swatch theme-blue" onclick="changePalette('theme-blue')" title="Blue"></div>
                                                            <div class="palette-swatch theme-purple" onclick="changePalette('theme-purple')" title="Purple"></div>
                                                            <div class="palette-swatch theme-green" onclick="changePalette('theme-green')" title="Green"></div>
                                                            <div class="palette-swatch theme-orange" onclick="changePalette('theme-orange')" title="Orange"></div>
                                                            <div class="palette-swatch theme-pink" onclick="changePalette('theme-pink')" title="Pink"></div>
                                                            <div class="palette-swatch theme-dark" onclick="changePalette('theme-dark')" title="Deep Dark"></div>
                                                        </div>
                                                    </div>
                                                    
                                                    <div>
                                                        <label class="form-label small text-muted text-uppercase fw-bold mb-2">Interface Mode</label>
                                                        <div class="btn-group w-100" role="group">
                                                            <button type="button" class="btn btn-outline-primary" onclick="changeTheme('light')"><i class='bx bx-sun me-1'></i> Light</button>
                                                            <button type="button" class="btn btn-outline-dark" onclick="changeTheme('dark')"><i class='bx bx-moon me-1'></i> Dark</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Right Column: Profile Info -->
                                        <div class="col-lg-8">
                                            <div class="card h-100 border-0 shadow-sm glass-card" id="profile-data">
                                                <div class="card-header bg-transparent border-0 pt-4 pb-0 d-flex justify-content-between align-items-center flex-wrap gap-2">
                                                    <h5 class="card-title fw-bold text-primary mb-0">Profile Information</h5>
                                                    <div class="d-flex gap-2">
                                                         <button class="btn btn-primary btn-sm d-flex align-items-center gap-1 shadow-sm px-3" id="passwordDialogBtn">
                                                            <i class='bx bxs-key'></i> Change Password
                                                        </button>
                                                        <button class="btn btn-outline-primary btn-sm d-flex align-items-center gap-1 shadow-sm px-3" id="showEditDialogBtn" style="display:none;">
                                                            <i class='bx bx-edit-alt'></i> Edit Profile
                                                        </button>
                                                    </div>
                                                </div>
                                                <div class="card-body pt-4">
                                                    <form>
                                                        <div class="row g-3">
                                                            <!-- UID -->
                                                            <div class="col-md-6">
                                                                <div class="info-card-item">
                                                                    <div class="d-flex align-items-center mb-2">
                                                                        <div class="icon-wrapper">
                                                                            <i class='bx bxs-cuboid'></i>
                                                                        </div>
                                                                        <span class="info-label">User ID</span>
                                                                    </div>
                                                                    <p class="info-value" id="teacher_id">_ _ _ _</p>
                                                                </div>
                                                            </div>

                                                            <!-- Name -->
                                                            <div class="col-md-6">
                                                                <div class="info-card-item">
                                                                    <div class="d-flex align-items-center mb-2">
                                                                        <div class="icon-wrapper">
                                                                            <i class='bx bxs-user-rectangle'></i>
                                                                        </div>
                                                                        <span class="info-label">Full Name</span>
                                                                    </div>
                                                                    <p class="info-value" id="userName">_ _ _ _</p>
                                                                </div>
                                                            </div>

                                                            <!-- BirthDay -->
                                                            <div class="col-md-6">
                                                                <div class="info-card-item">
                                                                     <div class="d-flex align-items-center mb-2">
                                                                        <div class="icon-wrapper">
                                                                             <i class='bx bxs-calendar'></i>
                                                                        </div>
                                                                        <span class="info-label">Birthday</span>
                                                                    </div>
                                                                    <p class="info-value" id="userDOB">_ _ _ _</p>
                                                                </div>
                                                            </div>
                                                            
                                                            <!-- Email -->
                                                            <div class="col-md-6">
                                                                <div class="info-card-item">
                                                                     <div class="d-flex align-items-center mb-2">
                                                                        <div class="icon-wrapper">
                                                                            <i class='bx bx-envelope'></i>
                                                                        </div>
                                                                        <span class="info-label">Email Address</span>
                                                                    </div>
                                                                    <p class="info-value text-break" id="userEmail">_ _ _ _</p>
                                                                </div>
                                                            </div>

                                                            <!-- Class & Section Row -->
                                                            <div class="col-md-6">
                                                                <div class="info-card-item">
                                                                     <div class="d-flex align-items-center mb-2">
                                                                        <div class="icon-wrapper">
                                                                            <i class="bi bi-c-circle-fill"></i>
                                                                        </div>
                                                                         <span class="info-label">Class & Section</span>
                                                                    </div>
                                                                    <div class="d-flex gap-2 ms-1">
                                                                        <span class="badge bg-primary fs-6" id="userClass">_ _</span>
                                                                        <span class="badge bg-secondary fs-6" id="userSection">_</span>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <!-- Phone -->
                                                            <div class="col-md-6">
                                                                <div class="info-card-item">
                                                                    <div class="d-flex align-items-center mb-2">
                                                                        <div class="icon-wrapper">
                                                                             <i class='bx bx-phone-call'></i>
                                                                        </div>
                                                                         <span class="info-label">Phone</span>
                                                                    </div>
                                                                    <p class="info-value" id="userPhone">_ _ _ _</p>
                                                                </div>
                                                            </div>

                                                            <!-- Gender -->
                                                            <div class="col-md-6">
                                                                <div class="info-card-item">
                                                                    <div class="d-flex align-items-center mb-2">
                                                                        <div class="icon-wrapper">
                                                                             <i class='bx bx-male-female'></i>
                                                                        </div>
                                                                         <span class="info-label">Gender</span>
                                                                    </div>
                                                                    <p class="info-value" id="userGender">_ _ _ _</p>
                                                                </div>
                                                            </div>

                                                             <!-- Address -->
                                                            <div class="col-12">
                                                                <div class="info-card-item">
                                                                    <div class="d-flex align-items-center mb-2">
                                                                        <div class="icon-wrapper">
                                                                             <i class='bx bxs-home-alt-2'></i>
                                                                        </div>
                                                                         <span class="info-label">Present Address</span>
                                                                    </div>
                                                                    <p class="info-value" id="userAddress">_ _ _ _</p>
                                                                </div>
                                                            </div>

                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- end of general profile settings -->
                                <hr class="my-5 border-0">

                            </div>



                            <!-- end of Take attendence -->
                        </div>







                    </div>

                </div>


            </div>

        </main>

    </div>



    <script src="../assets/js/settings.js"></script>
    <?php include('partials/_footer.php'); ?>