<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../src/Helpers/helpers.php';
require_once __DIR__ . '/../src/Core/Database.php';
require_once __DIR__ . '/../src/Core/Response.php';
require_once __DIR__ . '/../src/Models/Post.php';
require_once __DIR__ . '/../src/Services/Auth.php';

use App\Core\Database;
use App\Core\Response;
use App\Models\Post;
use App\Services\Auth;

$config = require __DIR__ . '/../config/config.php';
$db = new Database($config);
$auth = new Auth($db);

if (!is_logged_in()) {
  Response::json(['ok'=>false,'error'=>'Unauthorized'],401);
}

$user = $auth->user();
$postId = (int)($_POST['post_id'] ?? 0);
if ($postId <= 0) Response::json(['ok'=>false,'error'=>'Invalid post'],422);

$postModel = new Post($db);
$ok = $postModel->delete((int)$user->id, $postId);
Response::json(['ok'=>$ok, 'error'=>$ok?null:'Delete failed']);
