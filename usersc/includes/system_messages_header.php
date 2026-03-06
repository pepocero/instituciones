<?php
// Override de UserSpice: mensajes centrados y más legibles en crear_usuario y join
$pag = function_exists('currentPage') ? currentPage() : '';

if (in_array($pag, ['crear_usuario.php', 'join.php'], true)) {
    $system_messages_justify = 'center';
}

// Set default justify if not already set
if (!isset($system_messages_justify)) { $system_messages_justify = 'left'; }

$justify = in_array($system_messages_justify, ['left','center','right'], true) ? $system_messages_justify : 'left';

$pos = [
  'left' => 'top-0 start-0',
  'center' => 'top-0 start-50 translate-middle-x',
  'right' => 'top-0 end-0'
][$justify];

$containerClasses = 'toast-container position-fixed ' . $pos;
$esCentrado = ($justify === 'center');
?>
<style>
#us-toast-container {
    padding-top: <?= $esCentrado ? '2rem' : '4.6rem' ?>; 
    padding-left: .5rem;
    padding-right: 1rem;   
    z-index: 9999;
}

.us-toast {
    background: white !important;
    border: none !important;
    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
    border-radius: 0.5rem !important;
    overflow: hidden !important;
    min-width: <?= $esCentrado ? 'min(420px, 90vw)' : '30vw' ?>;
    max-width: 85vw;
    margin-bottom: 0.5rem !important;
}

<?php if ($esCentrado): ?>
/* Toast centrado: más grande y legible en crear_usuario/join */
#us-toast-container .us-toast {
    min-width: min(420px, 90vw) !important;
    font-size: 1.05rem !important;
}
#us-toast-container .toast-body {
    padding: 1.25rem 1.5rem !important;
    line-height: 1.5 !important;
    color: #212529 !important;
}
#us-toast-container .us-toast-bar.danger {
    height: 5px !important;
}
<?php endif; ?>

.us-toast-bar {
    height: 4px;
    width: 100%;
}

.us-toast-bar.success {
    background: linear-gradient(90deg, #28a745, #20c997);
}

.us-toast-bar.danger {
    background: linear-gradient(90deg, #dc3545, #fd7e14);
}

.us-toast-bar.warning {
    background: linear-gradient(90deg, #ffc107, #fd7e14);
}

.us-toast-bar.info {
    background: linear-gradient(90deg, #17a2b8, #6f42c1);
}

.us-toast-bar.primary {
    background: linear-gradient(90deg, #007bff, #6610f2);
}

.us-toast-bar.dark {
    background: linear-gradient(90deg, #343a40, #6c757d);
}

.us-toast-body {
    padding: 1rem 1.25rem;
    color: #495057 !important;
    font-weight: 500;
}

.us-toast .btn-close {
    margin: 0.75rem 0.75rem 0 0;
    opacity: 0.6;
}

.us-toast .btn-close:hover {
    opacity: 1;
}

.us-toast-left .btn-close {
    order: -1;
    margin: 0.75rem 0.75rem 0 0.75rem;
}

.us-toast-left .us-toast-body {
    padding-left: 0.75rem;
}
</style>

<div id="us-toast-container"
     class="<?= htmlspecialchars($containerClasses, ENT_QUOTES, 'UTF-8') ?>"
     data-justify="<?= htmlspecialchars($justify, ENT_QUOTES, 'UTF-8') ?>">
</div>
