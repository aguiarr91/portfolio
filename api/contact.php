<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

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
header('Access-Control-Allow-Methods: POST, OPTIONS');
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

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    json_response(405, [
        'ok'    => false,
        'error' => 'Método não permitido. Use POST.',
    ]);
}

$configPath = __DIR__ . '/config.php';
if (!is_file($configPath)) {
    json_response(503, [
        'ok'    => false,
        'error' => 'API ainda não configurada (config.php ausente).',
    ]);
}

require_once $configPath;

// Aceita JSON ou application/x-www-form-urlencoded
$contentType = $_SERVER['CONTENT_TYPE'] ?? '';
if (stripos($contentType, 'application/json') !== false) {
    $data = json_decode(file_get_contents('php://input') ?: '', true);
    if (!is_array($data)) {
        json_response(400, [
            'ok'    => false,
            'error' => 'Payload JSON inválido.',
        ]);
    }
} else {
    $data = $_POST;
}

// Honeypot anti-spam: bots costumam preencher campos ocultos
$honeypotFields = ['website', 'hp_field', 'company_url'];
foreach ($honeypotFields as $field) {
    if (isset($data[$field]) && trim((string) $data[$field]) !== '') {
        json_response(200, [
            'ok'      => true,
            'message' => 'Mensagem recebida.',
        ]);
    }
}

$stripHeaders = static fn(string $value): string => trim(preg_replace('/[\r\n]+/', ' ', $value) ?? '');
$clip = static function (string $value, int $max): string {
    return function_exists('mb_substr') ? mb_substr($value, 0, $max, 'UTF-8') : substr($value, 0, $max);
};

$name    = $clip($stripHeaders((string) ($data['name'] ?? '')), 120);
$email   = $clip($stripHeaders((string) ($data['email'] ?? '')), 180);
$subject = $clip($stripHeaders((string) ($data['subject'] ?? 'Contato via aguiarr.com')), 160);
$message = $clip(trim((string) ($data['message'] ?? '')), 5000);

if (strlen($name) < 2) {
    json_response(400, [
        'ok'    => false,
        'error' => 'Informe seu nome.',
    ]);
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    json_response(400, [
        'ok'    => false,
        'error' => 'Informe um e-mail válido.',
    ]);
}

if (strlen($message) < 5) {
    json_response(400, [
        'ok'    => false,
        'error' => 'Escreva uma mensagem com pelo menos 5 caracteres.',
    ]);
}

if ($subject === '') {
    $subject = 'Contato via aguiarr.com';
}

$ipAddress = $clip((string) ($_SERVER['REMOTE_ADDR'] ?? ''), 45);
$userAgent = $clip((string) ($_SERVER['HTTP_USER_AGENT'] ?? ''), 255);

try {
    $pdo = get_db_connection();
    $stmt = $pdo->prepare(
        'INSERT INTO contact_messages (name, email, subject, message, ip_address, user_agent)
         VALUES (:name, :email, :subject, :message, :ip_address, :user_agent)'
    );
    $stmt->execute([
        ':name'       => $name,
        ':email'      => $email,
        ':subject'    => $subject,
        ':message'    => $message,
        ':ip_address' => $ipAddress !== '' ? $ipAddress : null,
        ':user_agent' => $userAgent !== '' ? $userAgent : null,
    ]);
} catch (Throwable $e) {
    json_response(500, [
        'ok'    => false,
        'error' => 'Não foi possível salvar a mensagem no momento.',
    ]);
}

// Dispara notificação por e-mail para SITE_EMAIL
$encodedSubject = '=?UTF-8?B?' . base64_encode('[aguiarr.com] ' . $subject) . '?=';
$mailBody = "Nova mensagem recebida pelo site aguiarr.com\n\n"
    . "Nome: {$name}\n"
    . "E-mail: {$email}\n"
    . "Assunto: {$subject}\n"
    . "IP: {$ipAddress}\n\n"
    . "Mensagem:\n{$message}\n";

$headers = implode("\r\n", [
    'MIME-Version: 1.0',
    'Content-Type: text/plain; charset=UTF-8',
    'From: aguiarr.com <' . SITE_EMAIL . '>',
    'Reply-To: ' . $name . ' <' . $email . '>',
    'X-Mailer: PHP/' . phpversion(),
]);

$mailSent = @mail(SITE_EMAIL, $encodedSubject, $mailBody, $headers);

json_response(200, [
    'ok'        => true,
    'message'   => 'Mensagem enviada com sucesso.',
    'mail_sent' => (bool) $mailSent,
]);
