<?php
// config/database.php
global $pdo, $db_connected, $db_error;

$envHost = $_ENV['DB_HOST'] ?? getenv('DB_HOST') ?: '';
$envPort = $_ENV['DB_PORT'] ?? getenv('DB_PORT') ?: '3306';
$envDb   = $_ENV['DB_DATABASE'] ?? getenv('DB_DATABASE') ?: 'mandarinku';
$envUser = $_ENV['DB_USERNAME'] ?? getenv('DB_USERNAME') ?: 'root';
$envPass = $_ENV['DB_PASSWORD'] ?? getenv('DB_PASSWORD');

$isVercel = (bool)(getenv('VERCEL') || getenv('VERCEL_ENV'));

$host = $envHost !== '' ? $envHost : '127.0.0.1';
$port = $envPort;
$db   = $envDb;
$user = $envUser;
$passwords = ($envPass !== false && $envPass !== null) ? [$envPass] : ['', 'ZhuoShanYi0908'];
$charset = 'utf8mb4';

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
    PDO::ATTR_TIMEOUT            => 3,
];

$pdo = null;
$db_connected = false;
$db_error = '';

// On Vercel without external DB_HOST configured, skip 127.0.0.1 lookup and use JSON store cleanly
if ($isVercel && ($envHost === '' || $envHost === '127.0.0.1' || $envHost === 'localhost')) {
    $db_error = 'Vercel serverless mode: using JSON data store (no external DB_HOST configured).';
} else {
    foreach ($passwords as $pass) {
        try {
            $dsnBase = "mysql:host={$host};port={$port};charset={$charset}";
            $tempPdo = new PDO($dsnBase, $user, $pass, $options);
            $tempPdo->exec("CREATE DATABASE IF NOT EXISTS `{$db}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");

            $pdo = new PDO("mysql:host={$host};port={$port};dbname={$db};charset={$charset}", $user, $pass, $options);
            $db_connected = true;
            break;
        } catch (\PDOException $e) {
            $db_error = $e->getMessage();
        }
    }
}

if (!$pdo) {
    $pdo = new class {
        public function exec($sql) { return 0; }
        public function lastInsertId() { return '1'; }
        public function query($sql) { return $this->prepare($sql); }
        public function prepare($sql) {
            return new class {
                public function execute($params = []) { return true; }
                public function fetchAll($mode = null) { return []; }
                public function fetch($mode = null) { return false; }
                public function fetchColumn($col = 0) { return 0; }
            };
        }
    };
}
?>
