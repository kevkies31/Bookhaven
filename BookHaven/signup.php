<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="style.css">
  <title>Sign Up Page</title>
</head>
<body>
  <div class="login-container">
    <h2>Sign Up</h2>
    <form action="process_signup.php" method="POST" enctype="multipart/form-data">
      
      <div class="input-group">
        <label for="fullname">Full Name</label>
        <input type="text" id="fullname" name="fullname" required>
      </div>

      <div class="input-group">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" required>
      </div>

      <div class="input-group">
        <label for="username">Username</label>
        <input type="text" id="username" name="username" required>
      </div>

      <div class="input-group">
       <label for="profile_image">Profile Picture</label>
      <input type="file" id="profile_image" name="profile_image" accept="image/*">
       </div>


      <div class="input-group">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" required>
      </div>

      <div class="input-group">
        <label for="confirm-password">Confirm Password</label>
        <input type="password" id="confirm-password" name="confirm_password" required>
      </div>

      <button type="submit">Sign Up</button>
      <p class="signup-text">Already have an account? <a href="login.php">Login</a></p>
    </form>
  </div>
</body>
</html>
