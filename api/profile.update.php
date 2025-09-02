<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../src/Helpers/helpers.php';
require_once __DIR__ . '/../src/Core/Database.php';
require_once __DIR__ . '/../src/Core/Response.php';
require_once __DIR__ . '/../src/Core/Validator.php';
require_once __DIR__ . '/../src/Models/User.php';
require_once __DIR__ . '/../src/Services/Auth.php';
require_once __DIR__ . '/../src/Services/Uploader.php';

use App\Core\Database;
use App\Core\Response;
use App\Core\Validator;
use App\Models\User;
use App\Services\Auth;
use App\Services\Uploader;

$config = require __DIR__ . '/../config/config.php';
$db = new Database($config);
$auth = new Auth($db);

if (!is_logged_in()) {
  Response::json(['ok' => false, 'error' => 'Unauthorized'], 401);
}

$user = $auth->user();
$model = new User($db);

if (!empty($_FILES['profile_pic']['name'])) {
  $uploader = new Uploader($config);
  $save = $uploader->saveImage($_FILES['profile_pic'], true);
  if (!$save['ok']) {
    Response::json(['ok' => false, 'error' => $save['error']], 422);
  }
  $model->updateProfile((int)$user->id, ['profile_pic' => $save['path']]);
  Response::json(['ok' => true, 'path' => $save['path']]);
}

$field = $_POST['field'] ?? '';
$value = trim((string)($_POST['value'] ?? ''));

$allowed = ['full_name', 'age']; // email not editable
if (!in_array($field, $allowed, true)) {
  Response::json(['ok' => false, 'error' => 'Invalid field'], 422);
}

$updateData = [];
if ($field === 'full_name') {
  if (!Validator::name($value)) Response::json(['ok'=>false,'error'=>'Invalid name'],422);
  $updateData['full_name'] = $value;
} elseif ($field === 'age') {
  if (!Validator::age($value)) Response::json(['ok'=>false,'error'=>'Invalid age'],422);
  $updateData['age'] = (int)$value;
}

$model->updateProfile((int)$user->id, $updateData);
Response::json(['ok' => true]);
