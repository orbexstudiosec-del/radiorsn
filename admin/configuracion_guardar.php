<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/includes/auth.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: configuracion.php');
    exit;
}

verificarCsrf();

$radioUrl = trim($_POST['stream_url'] ?? '');
$tvUrl = trim($_POST['tv_stream_url'] ?? '');

/** Acepta solo enlaces http(s) bien formados. */
function urlValida(string $url): bool
{
    return filter_var($url, FILTER_VALIDATE_URL) !== false
        && preg_match('#^https?://#i', $url) === 1;
}

$errores = [];
if ($radioUrl === '' || !urlValida($radioUrl)) {
    $errores[] = 'El enlace de la radio no es válido (debe empezar con https:// o http://).';
}
if ($tvUrl !== '' && !urlValida($tvUrl)) {
    $errores[] = 'El enlace de la TV no es válido (debe empezar con https:// o http://).';
}

if ($errores) {
    $_SESSION['flash_error'] = implode(' ', $errores);
    $_SESSION['form_previo'] = ['stream_url' => $radioUrl, 'tv_stream_url' => $tvUrl];
    header('Location: configuracion.php');
    exit;
}

guardarAjuste('stream_url', $radioUrl);
guardarAjuste('tv_stream_url', $tvUrl);

$aviso = 'Configuración guardada. Los visitantes verán los cambios al recargar el sitio.';
if (stripos($radioUrl, 'http://') === 0 || stripos($tvUrl, 'http://') === 0) {
    $aviso .= ' Ojo: un enlace con http:// puede ser bloqueado por el navegador; si no suena, pide al proveedor la versión https://.';
}
$_SESSION['flash'] = $aviso;
header('Location: configuracion.php');
exit;
