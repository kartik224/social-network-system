<?php
return [
  'db' => [
    'host' => '127.0.0.1',
    'port' => 3306,
    'name' => 'social_network',
    'user' => 'root',
    'pass' => 'Ritik@g4ur',
    'charset' => 'utf8mb4',
  ],
  'security' => [
    // Max upload sizes (bytes)
    'max_profile_pic' => 2 * 1024 * 1024, // 2MB
    'max_post_image'  => 4 * 1024 * 1024, // 4MB
    // Allowed mime types
    'allowed_image_mimes' => ['image/jpeg','image/png','image/webp'],
  ],
  'paths' => [
    'uploads' => __DIR__ . '/../public/uploads',
    'base_url' => '/social-network', // adjust if in subfolder
  ],
  'session' => [
    'name' => 'SNSESSID',
  ],
];
