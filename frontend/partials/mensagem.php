<?php
// ============================================================
// mensagem.php — Exibe o aviso guardado na sessão
// (criado pela função definirMensagem() nos controllers).
// Depois de mostrar, apaga a mensagem para não repetir.
// ============================================================

if (isset($_SESSION['mensagem'])) {
    $tipo  = $_SESSION['mensagem']['tipo'];
    $texto = $_SESSION['mensagem']['texto'];

    // Escolhe o ícone de acordo com o tipo da mensagem
    if ($tipo == 'success') {
        $icone = 'bi-check-circle-fill';
    } elseif ($tipo == 'danger') {
        $icone = 'bi-x-circle-fill';
    } elseif ($tipo == 'warning') {
        $icone = 'bi-exclamation-triangle-fill';
    } else {
        $icone = 'bi-info-circle-fill';
    }
?>
  <div class="alert-ca alert-<?php echo e($tipo); ?>" style="margin-bottom:1.25rem;">
    <i class="bi <?php echo $icone; ?>"></i>
    <span><?php echo e($texto); ?></span>
  </div>
<?php
    unset($_SESSION['mensagem']);
}
?>
