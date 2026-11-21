<?php
// Configurações, sessão e funções auxiliares
require_once '../backend/config/config.php';
require_once '../backend/includes/funcoes.php';

// Usado no menu para destacar a página atual
$paginaAtual = 'cadastro';

// Quem já está logado não precisa se cadastrar
if (usuarioLogado()) {
    redirecionar('index.php');
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Criar Conta — Cidade Ativa</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="css/style.css?v=2">
</head>
<body>

  <div class="auth-wrapper">
    <div class="auth-card fade-in" style="max-width:500px;">

      <div class="auth-header">
        <div class="auth-logo"><i class="bi bi-person-plus-fill"></i></div>
        <h1>Crie sua conta</h1>
        <p>Junte-se a milhares de cidadãos ativos</p>
      </div>

      <?php include 'partials/mensagem.php'; ?>

      <!-- Os dados são enviados para o AuthController (ação "cadastrar") -->
      <form id="cadastroForm" method="POST" action="../backend/controllers/AuthController.php" novalidate>
        <input type="hidden" name="acao" value="cadastrar">

        <div class="form-group">
          <label class="form-label" for="nome">Nome completo</label>
          <input type="text" id="nome" name="nome" class="form-control-ca" placeholder="João da Silva" maxlength="100" required>
          <span class="form-error">Informe seu nome.</span>
        </div>

        <div class="form-group">
          <label class="form-label" for="email">E-mail</label>
          <input type="email" id="email" name="email" class="form-control-ca" placeholder="seu@email.com" maxlength="150" required>
          <span class="form-error">Informe um e-mail válido.</span>
        </div>

        <div class="form-group">
          <label class="form-label" for="telefone">
            Telefone
            <span style="font-weight:400; color:var(--text-muted);">(opcional)</span>
          </label>
          <input type="tel" id="telefone" name="telefone" class="form-control-ca" placeholder="(51) 99999-9999" maxlength="20">
          <p class="form-hint">Usado para recuperar sua senha, caso esqueça.</p>
        </div>

        <!-- Linha: senha + confirmar -->
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:1rem;">
          <div class="form-group">
            <label class="form-label" for="senha">Senha</label>
            <input type="password" id="senha" name="senha" class="form-control-ca" placeholder="••••••••" required minlength="6">
            <span class="form-error">Mínimo 6 caracteres.</span>
          </div>
          <div class="form-group">
            <label class="form-label" for="confirmar">Confirmar senha</label>
            <input type="password" id="confirmar" name="confirmar" class="form-control-ca" placeholder="••••••••" required>
            <span class="form-error">As senhas não coincidem.</span>
          </div>
        </div>

        <!-- Força da senha -->
        <div id="senhaForca" style="margin-top:-.75rem; margin-bottom:1rem; display:none;">
          <div style="display:flex; gap:.35rem; margin-bottom:.3rem;">
            <div class="barra-forca" id="b1" style="height:4px; flex:1; border-radius:99px; background:var(--gray-200);"></div>
            <div class="barra-forca" id="b2" style="height:4px; flex:1; border-radius:99px; background:var(--gray-200);"></div>
            <div class="barra-forca" id="b3" style="height:4px; flex:1; border-radius:99px; background:var(--gray-200);"></div>
          </div>
          <p id="forcaLabel" style="font-size:.75rem; color:var(--text-muted);"></p>
        </div>

        <div class="form-group" style="display:flex; align-items:flex-start; gap:.6rem; margin-bottom:1.25rem;">
          <input type="checkbox" id="termos" name="termos" style="margin-top:.2rem; width:16px; height:16px; accent-color:var(--primary); flex-shrink:0; cursor:pointer;" required>
          <label for="termos" style="font-size:.85rem; color:var(--text-muted); cursor:pointer;">
            Concordo com os <a href="#">Termos de Uso</a> e a <a href="#">Política de Privacidade</a>.
          </label>
        </div>

        <button type="submit" class="btn-ca btn-primary btn-full btn-lg">
          <i class="bi bi-person-check-fill"></i> Criar conta
        </button>

      </form>

      <div class="divider"></div>

      <p style="text-align:center; font-size:.875rem; color:var(--text-muted);">
        Já possui conta? <a href="login.php" style="font-weight:600;">Entrar</a>
      </p>

    </div>
  </div>

  <script>
    /* Força da senha */
    document.getElementById('senha').addEventListener('input', function () {
      const val = this.value;
      const div  = document.getElementById('senhaForca');
      const b    = [1,2,3].map(n => document.getElementById('b'+n));
      const lbl  = document.getElementById('forcaLabel');

      div.style.display = val ? 'block' : 'none';

      let score = 0;
      if (val.length >= 6) score++;
      if (/[A-Z]/.test(val) || /[0-9]/.test(val)) score++;
      if (/[^A-Za-z0-9]/.test(val) && val.length >= 8) score++;

      const colors = ['var(--danger)', 'var(--warning)', 'var(--success)'];
      const labels = ['Fraca', 'Média', 'Forte'];

      b.forEach((el, i) => {
        el.style.background = i < score ? colors[score - 1] : 'var(--gray-200)';
      });
      lbl.textContent = score ? 'Senha ' + labels[score - 1] : '';
      lbl.style.color = score ? colors[score - 1] : 'var(--text-muted)';
    });

    /* Validação no navegador (o PHP valida de novo no servidor) */
    document.getElementById('cadastroForm').addEventListener('submit', function (e) {
      let valid = true;

      const nome     = document.getElementById('nome');
      const email    = document.getElementById('email');
      const senha    = document.getElementById('senha');
      const confirmar = document.getElementById('confirmar');

      [nome, email, senha, confirmar].forEach(el => el.classList.remove('is-invalid'));

      if (!nome.value.trim()) { nome.classList.add('is-invalid'); valid = false; }
      if (!email.value || !/\S+@\S+\.\S+/.test(email.value)) { email.classList.add('is-invalid'); valid = false; }
      if (!senha.value || senha.value.length < 6) { senha.classList.add('is-invalid'); valid = false; }
      if (confirmar.value !== senha.value) { confirmar.classList.add('is-invalid'); valid = false; }

      /* Só impede o envio se algum campo estiver errado */
      if (!valid) e.preventDefault();
    });
  </script>

</body>
</html>
