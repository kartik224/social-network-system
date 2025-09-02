<?php
declare(strict_types=1);

function base_url(string $path = ''): string {
  static $config;
  if (!$config) $config = require __DIR__ . '/../../config/config.php';
  $base = rtrim($config['paths']['base_url'], '/');
  $p = ltrim($path, '/');
  return $base . ($p ? '/' . $p : '');
}

function is_logged_in(): bool {
  return !empty($_SESSION['user_id']);
}

function require_login(): void {
  if (!is_logged_in()) {
    header('Location: ' . base_url('public/index.php'));
    exit;
  }
}

function e(string $str): string {
  return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

function redirect(string $path): void {
  header('Location: ' . base_url($path));
  exit;
}
