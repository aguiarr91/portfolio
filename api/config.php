<?php
declare(strict_types=1);

// Impede acesso direto via navegador
if (basename(__FILE__) === basename($_SERVER['SCRIPT_FILENAME'] ?? '')) {
    http_response_code(403);
    exit('Acesso negado.');
}

// Credenciais MySQL (HostGator Plano M) — arquivo ignorado pelo Git (.gitignore)
define('DB_HOST', 'localhost');
define('DB_NAME', 'raf78522_hub');
define('DB_USER', 'raf78522_admin');
define('DB_PASS', '');
define('SITE_EMAIL', 'contato@aguiarr.com');

/**
 * Retorna uma conexão PDO reutilizável configurada para UTF-8 e Prepared Statements reais.
 */
function get_db_connection(): PDO
{
    static $pdo = null;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $dsn = sprintf('mysql:host=%s;dbname=%s;charset=utf8mb4', DB_HOST, DB_NAME);
    $pdo = new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);

    return $pdo;
}
