<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use App\Core\Validator;
use PDO;

class User {
  private Database $db;

  public function __construct(Database $db) {
    $this->db = $db;
  }

  public function create(array $data): array {
    // Server-side validation
    if (!Validator::name($data['full_name'] ?? '')) return ['ok' => false, 'error' => 'Invalid name'];
    if (!Validator::email($data['email'] ?? '')) return ['ok' => false, 'error' => 'Invalid email'];
    if (!Validator::password($data['password'] ?? '')) return ['ok' => false, 'error' => 'Weak password'];
    if (!Validator::age($data['age'] ?? '')) return ['ok' => false, 'error' => 'Invalid age'];

    // Unique email
    $q = $this->db->pdo()->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
    $q->execute([$data['email']]);
    if ($q->fetch()) return ['ok' => false, 'error' => 'Email already registered'];

    $hash = password_hash($data['password'], PASSWORD_BCRYPT);

    $stmt = $this->db->pdo()->prepare(
      'INSERT INTO users (full_name, email, password_hash, age, profile_pic) VALUES (?, ?, ?, ?, ?)'
    );
    $stmt->execute([
      $data['full_name'],
      $data['email'],
      $hash,
      (int)$data['age'],
      $data['profile_pic'] ?? null,
    ]);

    return ['ok' => true, 'id' => (int)$this->db->pdo()->lastInsertId()];
  }

  public function updateProfile(int $id, array $data): bool {
    $fields = [];
    $params = [];

    if (isset($data['full_name'])) {
      if (!Validator::name($data['full_name'])) return false;
      $fields[] = 'full_name = ?';
      $params[] = $data['full_name'];
    }

    if (isset($data['age'])) {
      if (!Validator::age($data['age'])) return false;
      $fields[] = 'age = ?';
      $params[] = (int)$data['age'];
    }

    if (isset($data['profile_pic'])) {
      $fields[] = 'profile_pic = ?';
      $params[] = $data['profile_pic'];
    }

    if (!$fields) return true;

    $params[] = $id;
    $sql = 'UPDATE users SET ' . implode(', ', $fields) . ' WHERE id = ?';
    $stmt = $this->db->pdo()->prepare($sql);
    return $stmt->execute($params);
  }

  public function findById(int $id): ?self {
    $stmt = $this->db->pdo()->prepare('SELECT * FROM users WHERE id = ?');
    $stmt->execute([$id]);
    $row = $stmt->fetch();
    if (!$row) return null;

    $u = new self($this->db);
    foreach ($row as $k => $v) {
      $u->$k = $v;
    }
    return $u;
  }

  // Public properties populated by findById
  public int $id;
  public string $full_name;
  public string $email;
  public string $password_hash;
  public int $age;
  public ?string $profile_pic = null;
  public string $created_at;
  public string $updated_at;
}
