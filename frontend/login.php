<?php
// Configurações, sessão e funções auxiliares
require_once '../backend/config/config.php';
require_once '../backend/includes/funcoes.php';

// Usado no menu para destacar a página atual
$paginaAtual = 'login';

// Quem já está logado não precisa ver a tela de login
if (usuarioLogado()) {
    redirecionar('index.php');
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Entrar — Cidade Ativa</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="css/style.css?v=2">
</head>
<body>

  <div class="auth-wrapper">
    <div class="auth-card fade-in">

      <!-- Cabeçalho -->
      <div class="auth-header">
        <div class="auth-logo"><i class="bi bi-geo-alt-fill"></i></div>
        <h1>Bem-vindo de volta</h1>
        <p>Entre na sua conta para registrar denúncias</p>
      </div>

      <?php include 'partials/mensagem.php'; ?>

      <!-- Formulário -->
      <form id="loginForm" method="POST" action="../backend/controllers/AuthController.php" novalidate>
        <input type="hidden" name="acao" value="login">

        <div class="form-group">
          <label class="form-label" for="email">E-mail</label>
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
          <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:.45rem;">
            <label class="form-label" for="senha" style="margin:0;">Senha</label>
            <a href="recuperar-senha.php" style="font-size:.8rem;">Esqueci minha senha</a>
          </div>
          <div style="position:relative;">
            <i class="bi bi-lock" style="position:absolute; left:.9rem; top:50%; transform:translateY(-50%); color:var(--gray-400);"></i>
            <input
              type="password"
              id="senha"
              name="senha"
              class="form-control-ca"
              placeholder="••••••••"
              style="padding-left:2.6rem; padding-right:2.6rem;"
              required
            >
            <button type="button" id="toggleSenha" style="position:absolute; right:.9rem; top:50%; transform:translateY(-50%); background:none; border:none; cursor:pointer; color:var(--gray-400); padding:0;" aria-label="Mostrar senha">
              <i class="bi bi-eye" id="eyeIcon"></i>
            </button>
          </div>
          <span class="form-error">Informe sua senha.</span>
        </div>

        <button type="submit" class="btn-ca btn-primary btn-full btn-lg" style="margin-top:.5rem;">
          <i class="bi bi-box-arrow-in-right"></i> Entrar
        </button>

      </form>

      <div class="divider"></div>

      <p style="text-align:center; font-size:.875rem; color:var(--text-muted);">
        Não tem conta ainda?
        <a href="cadastro.php" style="font-weight:600;">Cadastre-se gratuitamente</a>
      </p>

      <!-- Demo: acesso rápido -->
      <div class="alert-ca alert-info" style="margin-top:1.25rem; font-size:.8rem;">
        <i class="bi bi-info-circle-fill"></i>
        <span>
          <strong>Demo:</strong> administrador <em>admin@cidade.gov.br</em> / <em>admin123</em> &bull;
          usuário <em>joao@email.com</em> / <em>123456</em>
        </span>
      </div>

    </div>
  </div>

  <script>
    /* Toggle visibilidade da senha */
    document.getElementById('toggleSenha').addEventListener('click', function () {
      const input = document.getElementById('senha');
      const icon  = document.getElementById('eyeIcon');
      if (input.type === 'password') {
        input.type = 'text';
        icon.className = 'bi bi-eye-slash';
      } else {
        input.type = 'password';
        icon.className = 'bi bi-eye';
      }
    });

    /* Validação simples no navegador (o PHP confere a senha no servidor) */
    document.getElementById('loginForm').addEventListener('submit', function (e) {
      let valid = true;

      const email = document.getElementById('email');
      const senha = document.getElementById('senha');

      [email, senha].forEach(el => {
        el.classList.remove('is-invalid');
      });

      if (!email.value || !/\S+@\S+\.\S+/.test(email.value)) {
        email.classList.add('is-invalid');
        valid = false;
      }
      if (!senha.value) {
        senha.classList.add('is-invalid');
        valid = false;
      }

      /* Só impede o envio se algum campo estiver errado */
      if (!valid) e.preventDefault();
    });
  </script>

</body>
</html>
