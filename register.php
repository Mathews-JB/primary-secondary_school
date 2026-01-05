<?php
error_reporting(0);
session_start();

if (isset($_SESSION['uid'])) {
  header('Location: login.php');
  exit();
}
?>
<!DOCTYPE html>
<html lang="en" dir="ltr">

<head>
  <meta charset="UTF-8">
  <title>Register - School Management</title>
  <!-- Fontawesome CDN Link -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.3.0/font/bootstrap-icons.css" />
  <link rel="stylesheet" href="login-form-style.css?v=<?php echo time(); ?>">

  <style>
    .register-form .input-boxes {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 10px;
    }
    .register-form .input-box.full-width {
      grid-column: 1 / -1;
    }
    @media (max-width: 600px) {
      .register-form .input-boxes {
        grid-template-columns: 1fr;
      }
    }
  </style>
</head>

<body>
  <div class="container">
    <div class="forms">
      <div class="form-content">
        <div class="login-form register-form">

          <div class="title">Create Admin Account</div>

          <div class="alert-box">
            <div class="alert alert-danger text-center mt-3" role="alert" id="error-msg"></div>
            <div class="alert alert-success text-center mt-3" role="alert" id="success-msg" style="display:none;"></div>
          </div>

          <form action="register-backend.php" id="register-form" method="post">
            <div class="input-boxes">
              <div class="input-box">
                <i class="fas fa-user"></i>
                <input type="text" name="fname" placeholder="First Name" required>
              </div>
              <div class="input-box">
                <i class="fas fa-user"></i>
                <input type="text" name="lname" placeholder="Last Name" required>
              </div>
              <div class="input-box full-width">
                <i class="fas fa-envelope"></i>
                <input type="email" name="email" placeholder="Email Address" required>
              </div>
              <div class="input-box">
                <i class="fas fa-phone"></i>
                <input type="tel" name="phone" placeholder="Phone Number" required>
              </div>
              <div class="input-box">
                <i class="fas fa-calendar"></i>
                <input type="date" name="dob" placeholder="Date of Birth" required>
              </div>
              <div class="input-box full-width">
                <i class="fas fa-venus-mars"></i>
                <select name="gender" required style="border:none; outline:none; padding:0 30px; font-size:16px; width:100%;">
                  <option value="">Select Gender</option>
                  <option value="male">Male</option>
                  <option value="female">Female</option>
                  <option value="other">Other</option>
                </select>
              </div>
              <div class="input-box full-width">
                <i class="fas fa-map-marker-alt"></i>
                <input type="text" name="address" placeholder="Address" required>
              </div>
              <div class="input-box">
                <i class="fas fa-lock"></i>
                <input type="password" name="password" id="password" placeholder="Password" required>
              </div>
              <div class="input-box">
                <i class="fas fa-lock"></i>
                <input type="password" name="confirm_password" id="confirm_password" placeholder="Confirm Password" required>
              </div>
              <div class="text full-width" style="margin-top: 10px;">
                Already have an account? <a href="login.php">Login here</a>
              </div>
              <div class="button input-box full-width">
                <button type="submit" class="btn">Register</button>
              </div>
            </div>
          </form>

        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    const registerForm = document.getElementById('register-form');
    const errorMsg = document.getElementById('error-msg');
    const successMsg = document.getElementById('success-msg');
    const password = document.getElementById('password');
    const confirmPassword = document.getElementById('confirm_password');

    registerForm.addEventListener('submit', async (e) => {
      e.preventDefault();

      // Hide previous messages
      errorMsg.style.display = 'none';
      successMsg.style.display = 'none';

      // Validate passwords match
      if (password.value !== confirmPassword.value) {
        errorMsg.textContent = 'Passwords do not match!';
        errorMsg.style.display = 'block';
        return;
      }

      // Validate password length
      if (password.value.length < 6) {
        errorMsg.textContent = 'Password must be at least 6 characters long!';
        errorMsg.style.display = 'block';
        return;
      }

      const formData = new FormData(registerForm);

      try {
        const response = await fetch('register-backend.php', {
          method: 'POST',
          body: formData
        });

        console.log('Response status:', response.status);
        const responseText = await response.text();
        console.log('Response text:', responseText);
        
        const data = JSON.parse(responseText);
        console.log('Parsed data:', data);

        if (data.status === 'success') {
          successMsg.textContent = data.message;
          successMsg.style.display = 'block';
          registerForm.reset();
          
          // Redirect to login after 2 seconds
          setTimeout(() => {
            window.location.href = 'login.php';
          }, 2000);
        } else {
          errorMsg.textContent = data.message;
          errorMsg.style.display = 'block';
        }
      } catch (error) {
        console.error('Error:', error);
        errorMsg.textContent = 'An error occurred: ' + error.message;
        errorMsg.style.display = 'block';
      }
    });
  </script>
</body>

</html>
