<?php
$host     = getenv('DB_HOST') ?: ($_ENV['DB_HOST'] ?? 'db');
$port     = getenv('DB_PORT') ?: ($_ENV['DB_PORT'] ?? '3306');
$dbname   = getenv('DB_NAME') ?: ($_ENV['DB_NAME'] ?? 'bd_maquillaje');
$usuario  = getenv('DB_USER') ?: ($_ENV['DB_USER'] ?? 'root');
$password = getenv('DB_PASSWORD');
$useSsl   = filter_var(getenv('DB_SSL') ?: ($_ENV['DB_SSL'] ?? 'false'), FILTER_VALIDATE_BOOLEAN);

if ($password === false) {
    $password = $_ENV['DB_PASSWORD'] ?? '';
}

try {
    $dsn = "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4";
    $opciones = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ];

    if ($useSsl) {
        $caPath = getenv('DB_SSL_CA') ?: '/etc/ssl/certs/ca-certificates.crt';
        if (file_exists($caPath)) {
            $opciones[PDO::MYSQL_ATTR_SSL_CA] = $caPath;
        }
        $opciones[PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT] = false;
    }

    $pdo = new PDO($dsn, $usuario, $password, $opciones);
} catch (PDOException $e) {
    $pdo = null;
}