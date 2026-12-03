<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/includes/auth.php';
requireLogin();

$pageTitle = 'Configuración';
$mensaje = $_SESSION['flash'] ?? '';
$error = $_SESSION['flash_error'] ?? '';
// Si hubo error, se muestran de nuevo los valores que el usuario escribió.
$previo = $_SESSION['form_previo'] ?? null;
unset($_SESSION['flash'], $_SESSION['flash_error'], $_SESSION['form_previo']);

$radioUrl = $previo['stream_url'] ?? urlStreamRadio();
$tvUrl = $previo['tv_stream_url'] ?? urlStreamTv();

include __DIR__ . '/includes/admin_header.php';
?>

<h1 class="h3 fw-bold mb-4">Configuración</h1>

<?php if ($mensaje): ?>
  <div class="alert alert-success py-2 small"><?= h($mensaje) ?></div>
<?php endif; ?>
<?php if ($error): ?>
  <div class="alert alert-danger py-2 small"><?= h($error) ?></div>
<?php endif; ?>

<div class="card admin-card p-4" style="max-width:720px;">
  <h2 class="h6 fw-bold mb-3"><i class="bi bi-broadcast"></i> Transmisiones en vivo</h2>
  <form action="configuracion_guardar.php" method="post">
    <input type="hidden" name="csrf_token" value="<?= h(csrfToken()) ?>">

    <div class="mb-4">
      <label class="form-label small fw-semibold" for="stream_url">Enlace de la radio (audio)</label>
      <input type="url" name="stream_url" id="stream_url" class="form-control" required
             value="<?= h($radioUrl) ?>" placeholder="https://servidor.com:8000/stream">
      <div class="form-text">
        Stream de Shoutcast/Icecast que suena en el reproductor de abajo del sitio.
        Usa un enlace que empiece con <code>https://</code>: los navegadores bloquean
        el audio <code>http://</code> en un sitio seguro.
      </div>
    </div>

    <div class="mb-4">
      <label class="form-label small fw-semibold" for="tv_stream_url">Enlace de la TV en vivo (video)</label>
      <input type="url" name="tv_stream_url" id="tv_stream_url" class="form-control"
             value="<?= h($tvUrl) ?>" placeholder="https://servidor.com:8081/1234/index.m3u8">
      <div class="form-text">
        Enlace HLS que termina en <code>.m3u8</code> (no el enlace de la página del
        reproductor). Déjalo vacío para ocultar el video del inicio.
      </div>
    </div>

    <button type="submit" class="btn btn-brand"><i class="bi bi-save"></i> Guardar cambios</button>
  </form>
</div>

<?php include __DIR__ . '/includes/admin_footer.php'; ?>
