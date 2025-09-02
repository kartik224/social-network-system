<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../src/Helpers/helpers.php';
require_once __DIR__ . '/../src/Core/Database.php';
require_once __DIR__ . '/../src/Core/Response.php';
require_once __DIR__ . '/../src/Services/Auth.php';

use App\Core\Database;
use App\Core\Response;
use App\Services\Auth;

$config = require __DIR__ . '/../config/config.php';
$db = new Database($config);
$auth = new Auth($db);

$email = trim($_POST['email'] ?? '');
$password = (string)($_POST['password'] ?? '');

if (!$email || !$password) {
  Response::json(['ok' => false, 'error' => 'Email and password required'], 422);
}

if (!$auth->attempt($email, $password)) {
  Response::json(['ok' => false, 'error' => 'Invalid credentials'], 401);
}

Response::json(['ok' => true, 'redirect' => 'profile.php']);
