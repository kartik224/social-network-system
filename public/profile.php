<?php
$config = require __DIR__ . '/../config/config.php';

require_once __DIR__ . '/../src/Helpers/helpers.php';
require_once __DIR__ . '/../src/Core/Database.php';
require_once __DIR__ . '/../src/Services/Auth.php';
require_once __DIR__ . '/../src/Models/Post.php';

use App\Core\Database;
use App\Services\Auth;
use App\Models\Post;

$db = new Database($config);
$auth = new Auth($db);

require_login();
$user = $auth->user();

$postModel = new Post($db);
$posts = $postModel->listByUser((int)$user->id);
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Profile — Social Network</title>
  <link rel="stylesheet" href="assets/css/styles.css">
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>
<body>
  <div class="container">
    <div class="header">
      <h2>Profile</h2>
      <div class="right">
        <a href="logout.php">Logout</a>
      </div>
    </div>

    <div class="card profile">
      <div>
        <img id="profileImage" class="profile-pic" src="<?= e($user->profile_pic ? $user->profile_pic : 'https://placehold.co/400x400?text=Profile') ?>" alt="Profile">
        <form id="profilePicForm" enctype="multipart/form-data">
          <input type="file" name="profile_pic" id="profile_pic" accept="image/jpeg,image/png,image/webp">
        </form>
      </div>
      <div class="meta">
        <p><strong>Name:</strong> <span class="editable" data-field="full_name"><?= e($user->full_name) ?></span></p>
        <p><strong>Email:</strong> <span><?= e($user->email) ?></span> <!-- Email not editable --></p>
        <p><strong>Age:</strong> <span class="editable" data-field="age"><?= e((string)$user->age) ?></span></p>
      </div>
    </div>

    <div class="card" style="margin-top:16px;">
      <h3>Create Post</h3>
      <form id="postForm" enctype="multipart/form-data">
        <div class="form-row"><textarea class="input" name="description" placeholder="Say something..." required></textarea></div>
        <div class="form-row">
          <label>Attach image (optional — jpg/png/webp, max 4MB)</label>
          <input type="file" name="image" accept="image/jpeg,image/png,image/webp">
        </div>
        <div id="postMsg" class=""></div>
        <div class="form-row"><button id="postBtn" class="btn" type="submit">Post</button></div>
      </form>
    </div>

    <div class="card posts">
      <h3>Your Posts</h3>
      <div id="posts" class="posts">
        <?php foreach ($posts as $p): ?>
          <div class="post" data-id="<?= (int)$p['id'] ?>">
            <div class="row">
              <div><strong><?= e($p['description']) ?></strong></div>
              <div class="actions">
                <button class="btn btn-like">Like</button>
                <button class="btn btn-dislike">Dislike</button>
                <button class="btn danger btn-delete">Delete</button>
              </div>
            </div>
            <?php if (!empty($p['image_path'])): ?>
              <img class="image" src="<?= e($p['image_path']) ?>" alt="">
            <?php endif; ?>
            <div class="counter">Likes: <span class="count-likes"><?= (int)$p['likes'] ?></span> |
              Dislikes: <span class="count-dislikes"><?= (int)$p['dislikes'] ?></span></div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>

  <script src="assets/js/app.js"></script>
</body>
</html>
