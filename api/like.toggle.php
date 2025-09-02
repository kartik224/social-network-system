<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../src/Helpers/helpers.php';
require_once __DIR__ . '/../src/Core/Database.php';
require_once __DIR__ . '/../src/Core/Response.php';
require_once __DIR__ . '/../src/Models/Like.php';
require_once __DIR__ . '/../src/Services/Auth.php';

use App\Core\Database;
use App\Core\Response;
use App\Models\Like;
use App\Services\Auth;

$config = require __DIR__ . '/../config/config.php';
$db = new Database($config);
$auth = new Auth($db);

if (!is_logged_in()) {
  Response::json(['ok'=>false,'error'=>'Unauthorized'],401);
}

$user = $auth->user();
$postId = (int)($_POST['post_id'] ?? 0);
$value  = (int)($_POST['value'] ?? 0);
if (!in_array($value,[1,-1],true) || $postId<=0) {
  Response::json(['ok'=>false,'error'=>'Bad request'],422);
}

$like = new Like($db);
$res = $like->toggle((int)$user->id, $postId, $value);
Response::json(['ok'=>true, 'likes'=>$res['likes'], 'dislikes'=>$res['dislikes']]);
