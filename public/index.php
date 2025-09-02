<?php
// require __DIR__ . '/../vendor/autoload.php'; // if you add composer later (optional)
$config = require __DIR__ . '/../config/config.php';

use App\Core\Database;
use App\Services\Auth;

require_once __DIR__ . '/../src/Helpers/helpers.php';
require_once __DIR__ . '/../src/Core/Database.php';
require_once __DIR__ . '/../src/Services/Auth.php';

$db = new App\Core\Database($config);
$auth = new App\Services\Auth($db);

if (is_logged_in()) { redirect('public/profile.php'); }
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Login — Social Network</title>
  <link rel="stylesheet" href="assets/css/styles.css">
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>
<body>
  <div class="container auth">
    <div class="card">
      <h1>Welcome back</h1>
      <p class="muted">Sign in to continue</p>
      <form id="loginForm" action="../api/login.php" method="post" novalidate>
        <div class="form-row"><input class="input" type="email" name="email" id="email" placeholder="Email" required></div>
        <div class="form-row"><input class="input" type="password" name="password" id="password" placeholder="Password" required></div>
        <div id="loginError" class="error"></div>
        <div class="form-row"><button id="loginBtn" class="btn" type="submit">Login</button></div>
      </form>
      <div>New here? <a href="signup.php">Create an account</a></div>
    </div>
  </div>
  <script src="assets/js/app.js"></script>
</body>
</html>
