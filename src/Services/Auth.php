<?php
declare(strict_types=1);

namespace App\Services;

// 👇 Add this to load User model manually
require_once __DIR__ . '/../Models/User.php';

use App\Core\Database;
use App\Models\User;
use PDO;

class Auth {
  private Database $db;

  public function __construct(Database $db) {
    $this->db = $db;
    $this->ensureSession();
  }

  private function ensureSession(): void {
    if (session_status() === PHP_SESSION_NONE) {
      $config = require __DIR__ . '/../../config/config.php';
      session_name($config['session']['name']);
      session_start();
    }
  }

  public function attempt(string $email, string $password): bool {
    $stmt = $this->db->pdo()->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
    $stmt->execute([$email]);
    $row = $stmt->fetch();
    if (!$row) return false;

    if (password_verify($password, $row['password_hash'])) {
      $_SESSION['user_id'] = (int)$row['id'];
      return true;
    }
    return false;
  }

  public function user(): ?User {
    if (empty($_SESSION['user_id'])) return null;
    $user = new User($this->db);
    return $user->findById((int)$_SESSION['user_id']);
  }

  public function logout(): void {
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
      $params = session_get_cookie_params();
      setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
    }
    session_destroy();
  }
}
