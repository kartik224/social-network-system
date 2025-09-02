<?php
declare(strict_types=1);

namespace App\Core;

use PDO;
use PDOException;

class Database {
  private PDO $pdo;

  public function __construct(array $config) {
    $dsn = sprintf('mysql:host=%s;port=%d;dbname=%s;charset=%s',
      $config['db']['host'],
      $config['db']['port'],
      $config['db']['name'],
      $config['db']['charset']
    );
    $this->pdo = new PDO($dsn, $config['db']['user'], $config['db']['pass'], [
      PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
      PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
  }

  public function pdo(): PDO {
    return $this->pdo;
  }
}
