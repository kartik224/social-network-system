<?php
declare(strict_types=1);

namespace App\Services;

class Uploader {
  private array $config;
  public function __construct(array $config) {
    $this->config = $config;
  }

  public function saveImage(array $file, bool $isProfile = false): array {
    if ($file['error'] !== UPLOAD_ERR_OK) {
      return ['ok' => false, 'error' => 'Upload failed.'];
    }

    $allowed = $this->config['security']['allowed_image_mimes'];
    $sizeLimit = $isProfile ? $this->config['security']['max_profile_pic'] : $this->config['security']['max_post_image'];

    $finfo = new \finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']) ?: '';
    if (!in_array($mime, $allowed, true)) {
      return ['ok' => false, 'error' => 'Invalid image type.'];
    }

    if ($file['size'] > $sizeLimit) {
      return ['ok' => false, 'error' => 'File too large.'];
    }

    $ext = match ($mime) {
      'image/jpeg' => 'jpg',
      'image/png'  => 'png',
      'image/webp' => 'webp',
      default => 'bin'
    };

    $safeBase = bin2hex(random_bytes(8));
    $filename = ($isProfile ? 'profile_' : 'post_') . $safeBase . '.' . $ext;

    $destDir = rtrim($this->config['paths']['uploads'], '/');
    if (!is_dir($destDir)) {
      @mkdir($destDir, 0755, true);
    }

    $dest = $destDir . '/' . $filename;
    if (!move_uploaded_file($file['tmp_name'], $dest)) {
      return ['ok' => false, 'error' => 'Could not store file.'];
    }

    // Return relative path under /public
    return ['ok' => true, 'path' => 'uploads/' . $filename];
  }
}
