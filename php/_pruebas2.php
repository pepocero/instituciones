<?php
require_once $_SERVER['DOCUMENT_ROOT']."/folder.php";
require_once $_SERVER['DOCUMENT_ROOT'].$folder."/users/init.php";
require_once $abs_us_root.$us_url_root.'users/includes/template/prep.php';
if (!securePage($_SERVER['PHP_SELF'])){die();}

$mensaje_resultado = '';
$tipo_resultado = '';

if (Input::exists() && Input::get('control') === 'enviar_brevo') {
    $email_destino = trim(Input::get('email_destino'));
    $asunto = trim(Input::get('asunto'));
    $cuerpo = Input::get('cuerpo');
    $nombre_destino = trim(Input::get('nombre_destino'));

    if ($email_destino === '' || $asunto === '' || $cuerpo === '') {
        $mensaje_resultado = 'Complete: email destino, asunto y cuerpo.';
        $tipo_resultado = 'danger';
    } elseif (!filter_var($email_destino, FILTER_VALIDATE_EMAIL)) {
        $mensaje_resultado = 'El email destino no es válido.';
        $tipo_resultado = 'danger';
    } else {
        if (!function_exists('sendinblue')) {
            $mensaje_resultado = 'La función sendinblue no existe. Verifique que el plugin Brevo/Sendinblue está instalado y activado.';
            $tipo_resultado = 'danger';
        } else {
            $resultado = sendinblue($email_destino, $asunto, $cuerpo, $nombre_destino);
            if ($resultado === true) {
                $mensaje_resultado = 'Email enviado correctamente con Brevo.';
                $tipo_resultado = 'success';
            } else {
                $mensaje_resultado = 'Error al enviar: ' . htmlspecialchars($resultado);
                $tipo_resultado = 'danger';
            }
        }
    }
}

$brevo_config = $db->query("SELECT id, `from`, from_name, reply, `key` FROM plg_sendinblue LIMIT 1")->first();
$brevo_ok = ($brevo_config && !empty(trim($brevo_config->key ?? '')));
?>
<style>
.card-brevo-test {
  background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 50%, #bae6fd 100%);
  border: 1px solid rgba(14, 165, 233, 0.2);
  box-shadow: 0 4px 16px rgba(14, 165, 233, 0.08);
  border-radius: 0.75rem;
}
.card-brevo-test .card-header {
  background: linear-gradient(to right, rgba(14, 165, 233, 0.15), rgba(56, 189, 248, 0.08));
  border-bottom: 1px solid rgba(14, 165, 233, 0.2);
  font-weight: 600;
  color: #0369a1;
}
</style>


<div class="container py-4">
  <div class="text-center mb-4">
    <h1 class="mb-2" style="font-family: 'Anton', sans-serif; font-size: clamp(1.5rem, 3.5vw, 2.5rem); color: #0369a1;">PRUEBA ENVÍO EMAIL BREVO</h1>
    <p class="text-muted mb-0">Sistema para probar el envío de correos electrónicos con Brevo (Sendinblue)</p>
  </div>

  <?php if (!$brevo_ok): ?>
  <div class="alert alert-warning">
    <i class="fas fa-exclamation-triangle me-2"></i>
    <strong>Brevo no configurado.</strong> Configure el plugin Sendinblue/Brevo en 
    <a href="<?= $us_url_root ?>users/admin.php?view=plugins_config&plugin=sendinblue">Administración > Plugins > Sendinblue</a> 
    con su API Key y correo de origen.
  </div>
  <?php else: ?>
  <div class="row justify-content-center">
    <div class="col-lg-8">
      <?php if ($mensaje_resultado): ?>
      <div class="alert alert-<?= $tipo_resultado ?> alert-dismissible fade show">
        <strong>Resultado:</strong><br>
        <span class="d-inline-block mt-1" style="word-break: break-word;"><?= nl2br(htmlspecialchars($mensaje_resultado)) ?></span>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
      </div>
      <?php endif; ?>

      <?php $from_email = $brevo_config->from ?? ''; ?>
      <div class="alert alert-info">
        <i class="fas fa-info-circle me-2"></i>
        <strong>Importante – Remitente verificado:</strong> Brevo exige que el email "From" (<?= htmlspecialchars($from_email) ?>) esté <strong>registrado y verificado</strong> en su cuenta. 
        Vaya a <a href="https://app.brevo.com/senders/list" target="_blank" rel="noopener">Brevo → Senders</a>, agregue este correo, complete el código de verificación enviado a ese email y vuelva a intentar.
      </div>

      <div class="card card-brevo-test mb-4">
        <div class="card-header">
          <i class="fas fa-envelope me-2"></i>Enviar email de prueba
        </div>
        <div class="card-body">
          <form method="POST" action="">
            <input type="hidden" name="control" value="enviar_brevo">
            <input type="hidden" name="csrf" value="<?= Token::generate() ?>">
            <div class="mb-3">
              <label for="email_destino" class="form-label">Email destino *</label>
              <input type="email" class="form-control" id="email_destino" name="email_destino" 
                placeholder="ejemplo@correo.com" required 
                value="<?= htmlspecialchars(Input::get('email_destino') ?? '') ?>">
            </div>
            <div class="mb-3">
              <label for="nombre_destino" class="form-label">Nombre destinatario (opcional)</label>
              <input type="text" class="form-control" id="nombre_destino" name="nombre_destino" 
                placeholder="Juan Pérez"
                value="<?= htmlspecialchars(Input::get('nombre_destino') ?? '') ?>">
            </div>
            <div class="mb-3">
              <label for="asunto" class="form-label">Asunto *</label>
              <input type="text" class="form-control" id="asunto" name="asunto" 
                placeholder="Asunto del email" required 
                value="<?= htmlspecialchars(Input::get('asunto') ?? 'Prueba Brevo - ETBB') ?>">
            </div>
            <div class="mb-3">
              <label for="cuerpo" class="form-label">Cuerpo del mensaje (HTML) *</label>
              <textarea class="form-control font-monospace" id="cuerpo" name="cuerpo" rows="8" required><?= htmlspecialchars(Input::get('cuerpo') ?? '<h2>Prueba de envío</h2><p>Este es un email de prueba enviado desde el sistema ETBB usando Brevo.</p><p><strong>Fecha:</strong> ' . date('d/m/Y H:i:s') . '</p>') ?></textarea>
              <div class="form-text">Puede usar HTML: &lt;h2&gt;, &lt;p&gt;, &lt;strong&gt;, &lt;br&gt;, etc.</div>
            </div>
            <div class="d-flex gap-2">
              <button type="submit" class="btn btn-primary">
                <i class="fas fa-paper-plane me-1"></i> Enviar email
              </button>
              <button type="button" class="btn btn-outline-secondary" onclick="document.getElementById('cuerpo').value='<h2>Prueba</h2><p>Email de prueba ETBB - ' + new Date().toLocaleString('es-AR') + '</p>'">
                <i class="fas fa-sync me-1"></i> Cuerpo por defecto
              </button>
            </div>
          </form>
        </div>
      </div>

      <div class="card border-secondary mb-4">
        <div class="card-header bg-secondary text-white">
          <i class="fas fa-info-circle me-2"></i>Configuración actual de Brevo
        </div>
        <div class="card-body small">
          <?php if ($brevo_config): ?>
          <p class="mb-1"><strong>From:</strong> <?= htmlspecialchars($brevo_config->from_name ?? '') ?> &lt;<?= htmlspecialchars($brevo_config->from ?? '') ?>&gt;</p>
          <p class="mb-1"><strong>Reply to:</strong> <?= htmlspecialchars($brevo_config->reply ?? '') ?></p>
          <p class="mb-0"><strong>API Key:</strong> <?= $brevo_ok ? 'Configurada' : 'No configurada' ?></p>
          <?php else: ?>
          <p class="mb-0 text-muted">No hay configuración de Brevo.</p>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
  <?php endif; ?>
</div>

<?php require_once $abs_us_root . $us_url_root . 'users/includes/html_footer.php';
