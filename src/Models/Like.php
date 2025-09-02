<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use PDO;

class Like {
  private Database $db;
  public function __construct(Database $db) { $this->db = $db; }

  public function toggle(int $userId, int $postId, int $value): array {
    // value: 1 or -1
    $pdo = $this->db->pdo();

    // Check if exists
    $stmt = $pdo->prepare('SELECT id, value FROM likes WHERE user_id = ? AND post_id = ? LIMIT 1');
    $stmt->execute([$userId, $postId]);
    $row = $stmt->fetch();

    if ($row) {
      if ((int)$row['value'] === $value) {
        // remove toggle
        $del = $pdo->prepare('DELETE FROM likes WHERE id = ?');
        $del->execute([$row['id']]);
      } else {
        // update to opposite
        $upd = $pdo->prepare('UPDATE likes SET value = ? WHERE id = ?');
        $upd->execute([$value, $row['id']]);
      }
    } else {
      $ins = $pdo->prepare('INSERT INTO likes (user_id, post_id, value) VALUES (?, ?, ?)');
      $ins->execute([$userId, $postId, $value]);
    }

    // Return aggregates
    $agg = $pdo->prepare(
      'SELECT 
         COALESCE(SUM(CASE WHEN value = 1 THEN 1 END),0) as likes,
         COALESCE(SUM(CASE WHEN value = -1 THEN 1 END),0) as dislikes
       FROM likes WHERE post_id = ?'
    );
    $agg->execute([$postId]);
    $counts = $agg->fetch() ?: ['likes' => 0, 'dislikes' => 0];

    return ['likes' => (int)$counts['likes'], 'dislikes' => (int)$counts['dislikes']];
  }
}
