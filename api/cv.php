<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

// Permite chamadas entre aguiarr.com e 2qns.com
$origin = $_SERVER['HTTP_ORIGIN'] ?? '';
$allowedOrigins = [
    'https://aguiarr.com',
    'https://www.aguiarr.com',
    'https://2qns.com',
    'https://www.2qns.com',
];
if (in_array($origin, $allowedOrigins, true)) {
    header('Access-Control-Allow-Origin: ' . $origin);
    header('Vary: Origin');
}
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'OPTIONS') {
    http_response_code(204);
    exit;
}

function json_response(int $status, array $payload): void
{
    http_response_code($status);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function sanitize_slug(string $raw): string
{
    $slug = strtolower(trim($raw));
    $slug = preg_replace('/[^a-z0-9-]+/', '-', $slug) ?? '';
    $slug = preg_replace('/-+/', '-', $slug) ?? '';
    return trim($slug, '-');
}

function generate_short_slug(int $length = 6): string
{
    $alphabet = 'abcdefghjkmnpqrstuvwxyz23456789';
    $max = strlen($alphabet) - 1;
    $out = '';
    for ($i = 0; $i < $length; $i++) {
        $out .= $alphabet[random_int(0, $max)];
    }
    return $out;
}

$configPath = __DIR__ . '/config.php';
if (!is_file($configPath)) {
    json_response(503, [
        'ok'    => false,
        'error' => 'API ainda não configurada (config.php ausente).',
    ]);
}

require_once $configPath;

try {
    $pdo = get_db_connection();
} catch (Throwable $e) {
    json_response(503, [
        'ok'    => false,
        'error' => 'Falha ao conectar ao banco de dados.',
    ]);
}

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

if ($method === 'GET') {
    $rawSlug = (string) ($_GET['s'] ?? '');
    $slug = sanitize_slug($rawSlug);

    if ($slug === '' || strlen($slug) > 64) {
        json_response(400, [
            'ok'    => false,
            'error' => 'Parâmetro de slug inválido.',
        ]);
    }

    try {
        $stmt = $pdo->prepare(
            'SELECT id, slug, profile_key, selected_items, note, views, created_at, updated_at
             FROM cv_presets
             WHERE slug = :slug
             LIMIT 1'
        );
        $stmt->execute([':slug' => $slug]);
        $row = $stmt->fetch();

        if (!$row) {
            json_response(404, [
                'ok'    => false,
                'error' => 'Recorte não encontrado.',
            ]);
        }

        $updateStmt = $pdo->prepare('UPDATE cv_presets SET views = views + 1 WHERE id = :id');
        $updateStmt->execute([':id' => (int) $row['id']]);

        $decodedItems = json_decode((string) $row['selected_items'], true);
        if (!is_array($decodedItems)) {
            $decodedItems = [];
        }

        json_response(200, [
            'ok'             => true,
            'slug'           => $row['slug'],
            'profile_key'    => $row['profile_key'],
            'selected_items' => array_values($decodedItems),
            'note'           => $row['note'] ?? '',
            'views'          => ((int) $row['views']) + 1,
        ]);
    } catch (Throwable $e) {
        json_response(500, [
            'ok'    => false,
            'error' => 'Erro ao consultar o recorte no banco.',
        ]);
    }
}

if ($method === 'POST') {
    $rawBody = file_get_contents('php://input');
    $data = json_decode($rawBody ?: '', true);

    if (!is_array($data)) {
        json_response(400, [
            'ok'    => false,
            'error' => 'Payload JSON inválido.',
        ]);
    }

    $allowedProfiles = ['default', 'gamedev', 'hibrido'];
    $profileKey = trim((string) ($data['profile_key'] ?? 'default'));
    if (!in_array($profileKey, $allowedProfiles, true)) {
        json_response(400, [
            'ok'    => false,
            'error' => 'Perfil inválido.',
        ]);
    }

    $rawItems = $data['selected_items'] ?? null;
    if (!is_array($rawItems)) {
        json_response(400, [
            'ok'    => false,
            'error' => 'Lista selected_items deve ser um array.',
        ]);
    }

    $selectedItems = [];
    foreach ($rawItems as $item) {
        if (!is_string($item)) {
            continue;
        }
        $cleanId = trim($item);
        if (preg_match('/^[a-zA-Z0-9_-]{2,64}$/', $cleanId) === 1) {
            $selectedItems[] = $cleanId;
        }
    }
    $selectedItems = array_values(array_unique($selectedItems));

    if (count($selectedItems) === 0) {
        json_response(400, [
            'ok'    => false,
            'error' => 'Selecione ao menos um item para salvar o recorte.',
        ]);
    }

    $rawSlug = (string) ($data['slug'] ?? '');
    $slug = sanitize_slug($rawSlug);
    if ($slug === '') {
        $slug = generate_short_slug(6);
    } elseif (strlen($slug) < 2 || strlen($slug) > 64) {
        json_response(400, [
            'ok'    => false,
            'error' => 'O apelido do link deve ter entre 2 e 64 caracteres (letras, números e hífen).',
        ]);
    }

    $note = trim((string) ($data['note'] ?? ''));
    if (function_exists('mb_substr')) {
        $note = mb_substr($note, 0, 255, 'UTF-8');
    } else {
        $note = substr($note, 0, 255);
    }

    try {
        $stmt = $pdo->prepare(
            'INSERT INTO cv_presets (slug, profile_key, selected_items, note)
             VALUES (:slug, :profile_key, :selected_items, :note)
             ON DUPLICATE KEY UPDATE
               profile_key = VALUES(profile_key),
               selected_items = VALUES(selected_items),
               note = VALUES(note),
               updated_at = CURRENT_TIMESTAMP'
        );

        $stmt->execute([
            ':slug'           => $slug,
            ':profile_key'    => $profileKey,
            ':selected_items' => json_encode($selectedItems, JSON_UNESCAPED_UNICODE),
            ':note'           => $note !== '' ? $note : null,
        ]);

        json_response(200, [
            'ok'   => true,
            'slug' => $slug,
        ]);
    } catch (Throwable $e) {
        json_response(500, [
            'ok'    => false,
            'error' => 'Erro ao salvar recorte no banco de dados.',
        ]);
    }
}

json_response(405, [
    'ok'    => false,
    'error' => 'Método HTTP não permitido.',
]);
