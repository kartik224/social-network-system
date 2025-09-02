<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../src/Helpers/helpers.php';
require_once __DIR__ . '/../src/Core/Database.php';
require_once __DIR__ . '/../src/Core/Response.php';
require_once __DIR__ . '/../src/Models/Post.php';
require_once __DIR__ . '/../src/Services/Auth.php';
require_once __DIR__ . '/../src/Services/Uploader.php';

use App\Core\Database;
use App\Core\Response;
use App\Models\Post;
use App\Services\Auth;
use App\Services\Uploader;

$config = require __DIR__ . '/../config/config.php';
$db = new Database($config);
$auth = new Auth($db);

if (!is_logged_in()) {
  Response::json(['ok'=>false,'error'=>'Unauthorized'],401);
}

$user = $auth->user();
$description = trim((string)($_POST['description'] ?? ''));
if ($description === '' || mb_strlen($description) > 500) {
  Response::json(['ok'=>false,'error'=>'Description required (max 500 chars)'],422);
}

$imagePath = null;
if (!empty($_FILES['image']['name'])) {
  $uploader = new Uploader($config);
  $save = $uploader->saveImage($_FILES['image'], false);
  if (!$save['ok']) {
    Response::json(['ok'=>false,'error'=>$save['error']],422);
  }
  $imagePath = $save['path'];
}

$postModel = new Post($db);
$id = $postModel->create((int)$user->id, $description, $imagePath);

Response::json(['ok'=>true,'post'=>[
  'id'=>$id, 'description'=>$description, 'image_path'=>$imagePath, 'likes'=>0, 'dislikes'=>0
]]);
