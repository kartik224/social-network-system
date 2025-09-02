<?php
declare(strict_types=1);

namespace App\Core;

class Validator {
  public static function email(string $email): bool {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
  }

  public static function age($age): bool {
    return is_numeric($age) && (int)$age >= 13 && (int)$age <= 120;
  }

  public static function name(string $name): bool {
    $name = trim($name);
    return $name !== '' && mb_strlen($name) <= 120;
  }

  public static function password(string $pwd): bool {
    return mb_strlen($pwd) >= 6;
  }
}
