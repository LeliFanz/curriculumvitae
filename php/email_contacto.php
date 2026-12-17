<?php
$allowedOrigin = 'https://lelifanz.github.io';
if (($_SERVER['HTTP_ORIGIN'] ?? '') === $allowedOrigin) {
    header('Access-Control-Allow-Origin: ' . $allowedOrigin);
    header('Vary: Origin');
}

header('Content-Type: application/json; charset=utf-8');

function respond($status, $message)
{
    http_response_code($status);
    echo json_encode(['message' => $message], JSON_UNESCAPED_UNICODE);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    respond(405, 'Método no permitido.');
}

foreach (['first_name', 'mail', 'phone', 'country', 'comment'] as $field) {
    if (!isset($_POST[$field]) || !is_string($_POST[$field])) {
        respond(422, 'Completa todos los campos del formulario.');
    }
}

$firstName = trim($_POST['first_name']);
$email = trim($_POST['mail']);
$phone = trim($_POST['phone']);
$country = trim($_POST['country']);
$comment = trim($_POST['comment']);

if (
    mb_strlen($firstName, 'UTF-8') < 2 ||
    mb_strlen($firstName, 'UTF-8') > 40 ||
    !preg_match("/^[\p{L}\p{M}][\p{L}\p{M} .'-]*$/u", $firstName)
) {
    respond(422, 'Ingresa un nombre válido.');
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 254) {
    respond(422, 'Ingresa un email válido.');
}

$phoneDigits = preg_replace('/\D/', '', $phone);
if (
    !preg_match('/^[+0-9(). -]{7,20}$/', $phone) ||
    strlen($phoneDigits) < 7 ||
    strlen($phoneDigits) > 15
) {
    respond(422, 'Ingresa un teléfono válido.');
}

if ($country === '' || mb_strlen($country, 'UTF-8') > 60) {
    respond(422, 'Selecciona un país.');
}

if (mb_strlen($comment, 'UTF-8') < 10 || mb_strlen($comment, 'UTF-8') > 1000) {
    respond(422, 'El mensaje debe tener entre 10 y 1000 caracteres.');
}

$escape = static function ($value) {
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
};

$message = '<p><strong>Nombre:</strong> ' . $escape($firstName) . '</p>'
    . '<p><strong>Email:</strong> ' . $escape($email) . '</p>'
    . '<p><strong>Teléfono:</strong> ' . $escape($phone) . '</p>'
    . '<p><strong>País:</strong> ' . $escape($country) . '</p>'
    . '<p><strong>Mensaje:</strong><br>' . nl2br($escape($comment), false) . '</p>';

$headers = [
    'From: LF Vitae <lelifanz@gmail.com>',
    'Reply-To: ' . $email,
    'MIME-Version: 1.0',
    'Content-Type: text/html; charset=UTF-8',
];

if (!mail('lelifanz@gmail.com', 'Contacto desde LF Vitae', $message, implode("\r\n", $headers))) {
    respond(500, 'No se pudo enviar el mensaje. Inténtalo nuevamente más tarde.');
}

respond(200, 'Tu mensaje se envió correctamente.');