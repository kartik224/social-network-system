<?php
$config = require __DIR__ . '/../config/config.php';


require_once __DIR__ . '/../src/Helpers/helpers.php';
if (is_logged_in()) { redirect('public/profile.php'); }
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Signup — Social Network</title>
  <link rel="stylesheet" href="assets/css/styles.css">
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>
<body>
  <div class="container auth">
    <div class="card">
      <h1>Create account</h1>
      <form id="signupForm" action="../api/signup.php" method="post" enctype="multipart/form-data" novalidate>
        <div class="form-row"><input class="input" type="text" name="full_name" id="full_name" placeholder="Full Name" required></div>
        <div class="form-row"><input class="input" type="email" name="email" id="email" placeholder="Email" required></div>
        <div class="form-row"><input class="input" type="password" name="password" id="password" placeholder="Password (min 6 chars)" required></div>
        <div class="form-row"><input class="input" type="number" name="age" id="age" placeholder="Age (13–120)" required></div>
        <div class="form-row">
          <label>Profile Picture (jpg/png/webp, max 2MB)</label>
          <input type="file" name="profile_pic" id="profile_pic" accept="image/jpeg,image/png,image/webp">
        </div>
        <div id="signupError" class="error"></div>
        <div class="form-row"><button class="btn" type="submit">Sign Up</button></div>
      </form>
      <div>Have an account? <a href="index.php">Login</a></div>
    </div>
  </div>
  <script src="assets/js/app.js"></script>
</body>
</html>
