<?php
// Configurações, sessão e funções auxiliares
require_once '../backend/config/config.php';
require_once '../backend/includes/funcoes.php';

// Usado no menu para destacar a página atual
$paginaAtual = 'recuperar-senha';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Recuperar Senha — Cidade Ativa</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

  <div class="auth-wrapper">
    <div class="auth-card fade-in">

      <!-- Estado: formulário -->
      <div id="formState">
        <div class="auth-header">
          <div class="auth-logo" style="background:var(--warning);"><i class="bi bi-key-fill"></i></div>
          <h1>Recuperar senha</h1>
          <p>Informe seu e-mail e enviaremos um link para redefinir sua senha.</p>
        </div>

        <?php include 'partials/mensagem.php'; ?>

        <div class="alert-ca alert-info">
          <i class="bi bi-info-circle-fill"></i>
          <span>Você receberá um link válido por <strong>24 horas</strong>.</span>
        </div>

        <form id="recuperarForm" novalidate>
          <div class="form-group">
            <label class="form-label" for="email">E-mail cadastrado</label>
            <div style="position:relative;">
              <i class="bi bi-envelope" style="position:absolute; left:.9rem; top:50%; transform:translateY(-50%); color:var(--gray-400);"></i>
              <input
                type="email"
                id="email"
                class="form-control-ca"
                placeholder="seu@email.com"
                style="padding-left:2.6rem;"
                required
              >
            </div>
            <span class="form-error">Informe um e-mail válido.</span>
          </div>

          <button type="submit" class="btn-ca btn-primary btn-full btn-lg">
            <i class="bi bi-send-fill"></i> Enviar link de recuperação
          </button>
        </form>
      </div>

      <!-- Estado: sucesso (oculto inicialmente) -->
      <div id="successState" style="display:none; text-align:center; padding:1rem 0;">
        <div style="width:72px; height:72px; background:var(--success-light); border-radius:50%; display:flex; align-items:center; justify-content:center; margin:0 auto 1.25rem; font-size:2rem; color:var(--success);">
          <i class="bi bi-envelope-check-fill"></i>
        </div>
        <h2 style="margin-bottom:.5rem;">E-mail enviado!</h2>
        <p style="color:var(--text-muted); margin-bottom:1.75rem;">
          Verifique sua caixa de entrada. Caso não encontre, confira também a pasta de spam.
        </p>
        <a href="login.php" class="btn-ca btn-outline btn-full">
          <i class="bi bi-arrow-left"></i> Voltar para o login
        </a>
      </div>

      <div class="divider" id="divLogin"></div>
      <p style="text-align:center; font-size:.875rem; color:var(--text-muted);" id="linkLogin">
        Lembrou a senha? <a href="login.php" style="font-weight:600;">Entrar</a>
      </p>

    </div>
  </div>

  <script>
    document.getElementById('recuperarForm').addEventListener('submit', function (e) {
      e.preventDefault();
      const email = document.getElementById('email');
      email.classList.remove('is-invalid');

      if (!email.value || !/\S+@\S+\.\S+/.test(email.value)) {
        email.classList.add('is-invalid');
        return;
      }

      /* Simula envio e exibe feedback de sucesso */
      document.getElementById('formState').style.display  = 'none';
      document.getElementById('successState').style.display = 'block';
      document.getElementById('divLogin').style.display   = 'none';
      document.getElementById('linkLogin').style.display  = 'none';
    });
  </script>

</body>
</html>
