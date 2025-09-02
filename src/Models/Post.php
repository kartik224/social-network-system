<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use PDO;

class Post {
  private Database $db;
  public function __construct(Database $db) {
    $this->db = $db;
  }

  public function create(int $userId, string $description, ?string $imagePath): int {
    $stmt = $this->db->pdo()->prepare(
      'INSERT INTO posts (user_id, image_path, description) VALUES (?, ?, ?)'
    );
    $stmt->execute([$userId, $imagePath, $description]);
    return (int)$this->db->pdo()->lastInsertId();
  }

  public function delete(int $userId, int $postId): bool {
    // Only allow owner to delete
    $stmt = $this->db->pdo()->prepare('DELETE FROM posts WHERE id = ? AND user_id = ?');
    return $stmt->execute([$postId, $userId]);
  }

  public function listByUser(int $userId): array {
    $stmt = $this->db->pdo()->prepare(
      'SELECT p.*, 
         COALESCE(SUM(CASE WHEN l.value = 1 THEN 1 END),0) as likes,
         COALESCE(SUM(CASE WHEN l.value = -1 THEN 1 END),0) as dislikes
       FROM posts p
       LEFT JOIN likes l ON l.post_id = p.id
       WHERE p.user_id = ?
       GROUP BY p.id
       ORDER BY p.created_at DESC'
    );
    $stmt->execute([$userId]);
    return $stmt->fetchAll();
  }
}
