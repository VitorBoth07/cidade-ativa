<?php
// Configurações, sessão e funções auxiliares
require_once '../backend/config/config.php';
require_once '../backend/includes/funcoes.php';

// Usado no menu para destacar a página atual
$paginaAtual = 'recuperar-senha';

// Link "Cancelar" do passo 2: desiste da recuperação
if (isset($_GET['cancelar'])) {
    unset($_SESSION['recuperar_id']);
    redirecionar('login.php');
}

// Se o e-mail e o telefone já foram conferidos (passo 1),
// a página mostra o formulário de nova senha (passo 2)
$passo2 = isset($_SESSION['recuperar_id']);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Recuperar Senha — Cidade Ativa</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="css/style.css?v=2">
</head>
<body>

  <div class="auth-wrapper">
    <div class="auth-card fade-in">

      <div class="auth-header">
        <div class="auth-logo" style="background:var(--warning);"><i class="bi bi-key-fill"></i></div>
        <h1>Recuperar senha</h1>
        <?php if (!$passo2) { ?>
          <p>Informe seu e-mail e o telefone cadastrados para redefinir sua senha.</p>
        <?php } else { ?>
          <p>Dados confirmados! Agora escolha uma nova senha.</p>
        <?php } ?>
      </div>

      <?php include 'partials/mensagem.php'; ?>

      <?php if (!$passo2) { ?>

        <!-- PASSO 1: confirmar e-mail e telefone -->
        <div class="alert-ca alert-info">
          <i class="bi bi-info-circle-fill"></i>
          <span>Use o mesmo <strong>telefone</strong> informado no seu cadastro.</span>
        </div>

        <form id="recuperarForm" method="POST" action="../backend/controllers/AuthController.php" novalidate>
          <input type="hidden" name="acao" value="verificar_recuperacao">

          <div class="form-group">
            <label class="form-label" for="email">E-mail cadastrado</label>
            <div style="position:relative;">
              <i class="bi bi-envelope" style="position:absolute; left:.9rem; top:50%; transform:translateY(-50%); color:var(--gray-400);"></i>
              <input
                type="email"
                id="email"
                name="email"
                class="form-control-ca"
                placeholder="seu@email.com"
                style="padding-left:2.6rem;"
                required
              >
            </div>
            <span class="form-error">Informe um e-mail válido.</span>
          </div>

          <div class="form-group">
            <label class="form-label" for="telefone">Telefone cadastrado</label>
            <div style="position:relative;">
              <i class="bi bi-telephone" style="position:absolute; left:.9rem; top:50%; transform:translateY(-50%); color:var(--gray-400);"></i>
              <input
                type="tel"
                id="telefone"
                name="telefone"
                class="form-control-ca"
                placeholder="(51) 99999-9999"
                style="padding-left:2.6rem;"
                required
              >
            </div>
            <span class="form-error">Informe seu telefone.</span>
          </div>

          <button type="submit" class="btn-ca btn-primary btn-full btn-lg">
            <i class="bi bi-shield-check"></i> Confirmar dados
          </button>
        </form>

      <?php } else { ?>

        <!-- PASSO 2: definir a nova senha -->
        <form id="novaSenhaForm" method="POST" action="../backend/controllers/AuthController.php" novalidate>
          <input type="hidden" name="acao" value="redefinir_senha">

          <div class="form-group">
            <label class="form-label" for="senha">Nova senha</label>
            <input type="password" id="senha" name="senha" class="form-control-ca" placeholder="••••••••" required minlength="6">
            <span class="form-error">Mínimo 6 caracteres.</span>
          </div>

          <div class="form-group">
            <label class="form-label" for="confirmar">Confirmar nova senha</label>
            <input type="password" id="confirmar" name="confirmar" class="form-control-ca" placeholder="••••••••" required>
            <span class="form-error">As senhas não coincidem.</span>
          </div>

          <button type="submit" class="btn-ca btn-primary btn-full btn-lg">
            <i class="bi bi-key-fill"></i> Salvar nova senha
          </button>
        </form>

        <a href="recuperar-senha.php?cancelar=1" class="btn-ca btn-outline btn-full" style="margin-top:.75rem;">
          <i class="bi bi-arrow-left"></i> Cancelar
        </a>

      <?php } ?>

      <div class="divider"></div>
      <p style="text-align:center; font-size:.875rem; color:var(--text-muted);">
        Lembrou a senha? <a href="login.php" style="font-weight:600;">Entrar</a>
      </p>

    </div>
  </div>

  <script>
    /* Validação simples no navegador (o PHP confere tudo no servidor).
       Só um dos dois formulários existe na página, por isso o "if". */
    const recuperarForm = document.getElementById('recuperarForm');
    const novaSenhaForm = document.getElementById('novaSenhaForm');

    if (recuperarForm) {
      recuperarForm.addEventListener('submit', function (e) {
        const email    = document.getElementById('email');
        const telefone = document.getElementById('telefone');
        let valid = true;

        [email, telefone].forEach(el => el.classList.remove('is-invalid'));

        if (!email.value || !/\S+@\S+\.\S+/.test(email.value)) { email.classList.add('is-invalid'); valid = false; }
        if (!telefone.value.trim()) { telefone.classList.add('is-invalid'); valid = false; }

        if (!valid) e.preventDefault();
      });
    }

    if (novaSenhaForm) {
      novaSenhaForm.addEventListener('submit', function (e) {
        const senha     = document.getElementById('senha');
        const confirmar = document.getElementById('confirmar');
        let valid = true;

        [senha, confirmar].forEach(el => el.classList.remove('is-invalid'));

        if (senha.value.length < 6)         { senha.classList.add('is-invalid'); valid = false; }
        if (confirmar.value !== senha.value) { confirmar.classList.add('is-invalid'); valid = false; }

        if (!valid) e.preventDefault();
      });
    }
  </script>

</body>
</html>
