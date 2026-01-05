<?php include("partials/_header.php"); ?>

<!-- Sidebar -->
<?php include("partials/_sidebar.php"); ?>
<!-- End of Sidebar -->

<!-- Main Content -->
<div class="content">
    <!-- Navbar -->
    <?php include("partials/_navbar.php"); ?>
    <!-- End of Navbar -->

    <main>
        <div class="header">
            <div class="left">
                <h1>Reset Password</h1>
                <ul class="breadcrumb">
                    <li><a href="#">Admin</a></li>
                    /
                    <li><a href="#" class="active">Reset Password</a></li>
                </ul>
            </div>
        </div>

        <div class="bottom-data">
            <div class="orders">
                <div class="header">
                    <i class='bx bx-reset'></i>
                    <h3>Search User</h3>
                </div>
                
                <!-- Search Form -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <div class="input-group">
                            <input type="text" id="search-input" class="form-control" placeholder="Enter User ID or Email">
                            <button class="btn btn-primary" id="search-btn">Search</button>
                        </div>
                    </div>
                </div>

                <!-- Results Table -->
                <div id="search-results" style="display: none;">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>User ID</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody id="results-body">
                            <!-- Results will be populated here -->
                        </tbody>
                    </table>
                </div>
                
                <div id="no-results" class="alert alert-warning" style="display: none;">
                    No user found with that ID or Email.
                </div>
            </div>
        </div>
    </main>
</div>

<script>
document.getElementById('search-btn').addEventListener('click', function() {
    const query = document.getElementById('search-input').value;
    if (!query) return;

    fetch('reset_password_backend.php?action=search&query=' + encodeURIComponent(query))
        .then(response => response.json())
        .then(data => {
            const resultsDiv = document.getElementById('search-results');
            const noResultsDiv = document.getElementById('no-results');
            const tbody = document.getElementById('results-body');
            
            tbody.innerHTML = '';
            
            if (data.length > 0) {
                resultsDiv.style.display = 'block';
                noResultsDiv.style.display = 'none';
                
                data.forEach(user => {
                    const tr = document.createElement('tr');
                    tr.innerHTML = `
                        <td>${user.id}</td>
                        <td>${user.email}</td>
                        <td><span class="status ${user.role === 'teacher' ? 'completed' : 'pending'}">${user.role}</span></td>
                        <td>
                            <button class="btn btn-danger btn-sm reset-btn" data-id="${user.id}">
                                Reset to 'password123'
                            </button>
                        </td>
                    `;
                    tbody.appendChild(tr);
                });
                
                // Add event listeners to new reset buttons
                document.querySelectorAll('.reset-btn').forEach(btn => {
                    btn.addEventListener('click', function() {
                        const userId = this.getAttribute('data-id');
                        if(confirm('Are you sure you want to reset the password for user ' + userId + ' to "password123"?')) {
                            resetPassword(userId);
                        }
                    });
                });
                
            } else {
                resultsDiv.style.display = 'none';
                noResultsDiv.style.display = 'block';
            }
        })
        .catch(error => console.error('Error:', error));
});

function resetPassword(userId) {
    const formData = new FormData();
    formData.append('user_id', userId);
    formData.append('action', 'reset');

    fetch('reset_password_backend.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('✅ Success! Password has been reset to "password123".');
        } else {
            alert('❌ Error resetting password: ' + data.message);
        }
    })
    .catch(error => console.error('Error:', error));
}
</script>

<script src="../shared/app.js"></script>
</body>
</html>
