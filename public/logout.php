<?php
$config = require __DIR__ . '/../config/config.php';

require_once __DIR__ . '/../src/Helpers/helpers.php';
require_once __DIR__ . '/../src/Core/Database.php';
require_once __DIR__ . '/../src/Services/Auth.php';

use App\Core\Database;
use App\Services\Auth;

$db = new Database($config);
$auth = new Auth($db);
$auth->logout();

redirect('public/index.php');
