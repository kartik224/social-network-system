<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../src/Helpers/helpers.php';
require_once __DIR__ . '/../src/Core/Database.php';
require_once __DIR__ . '/../src/Core/Response.php';
require_once __DIR__ . '/../src/Core/Validator.php';
require_once __DIR__ . '/../src/Models/User.php';
require_once __DIR__ . '/../src/Services/Uploader.php';
require_once __DIR__ . '/../src/Services/Auth.php';



use App\Core\Database;
use App\Core\Response;
use App\Core\Validator;
use App\Models\User;
use App\Services\Uploader;
use App\Services\Auth;

$config = require __DIR__ . '/../config/config.php';
$db = new Database($config);
$userModel = new User($db);
$uploader = new Uploader($config);
$auth = new Auth($db);

$full_name = trim($_POST['full_name'] ?? '');
$email     = trim($_POST['email'] ?? '');
$password  = (string)($_POST['password'] ?? '');
$age       = trim($_POST['age'] ?? '');

$profilePath = null;
if (!empty($_FILES['profile_pic']['name'])) {
  $save = $uploader->saveImage($_FILES['profile_pic'], true);
  if (!$save['ok']) {
    Response::json(['ok' => false, 'error' => $save['error']], 422);
  }
  $profilePath = $save['path'];
}

$res = $userModel->create([
  'full_name'   => $full_name,
  'email'       => $email,
  'password'    => $password,
  'age'         => $age,
  'profile_pic' => $profilePath,
]);

if (!$res['ok']) {
  Response::json(['ok' => false, 'error' => $res['error'] ?? 'Signup failed'], 422);
}

// Auto-login
$auth->attempt($email, $password);
Response::json(['ok' => true, 'redirect' => 'profile.php']);
