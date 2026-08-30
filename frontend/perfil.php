<?php
// Configurações, sessão e funções auxiliares
require_once '../backend/config/config.php';
require_once '../backend/includes/funcoes.php';

// Usado no menu para destacar a página atual
$paginaAtual = 'perfil';

// Página restrita: só usuários logados podem acessar
exigirLogin();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Meu Perfil — Cidade Ativa</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

  <!-- Navbar -->
  <?php include 'partials/navbar.php'; ?>

  <div class="page-wrapper" style="max-width:700px; margin-top:2.5rem;">

    <?php include 'partials/mensagem.php'; ?>

    <!-- Card do perfil -->
    <div class="card-ca fade-in" style="padding:2rem; margin-bottom:1.5rem;">

      <!-- Avatar e nome -->
      <div style="display:flex; align-items:center; gap:1.25rem; margin-bottom:2rem; flex-wrap:wrap;">
        <div class="profile-avatar">J</div>
        <div>
          <h2 style="font-size:1.25rem; margin-bottom:.25rem;">João Ferreira</h2>
          <p style="color:var(--text-muted); font-size:.9rem;">
            <i class="bi bi-envelope"></i> joao@email.com
          </p>
          <p style="color:var(--text-muted); font-size:.85rem; margin-top:.2rem;">
            <i class="bi bi-calendar3"></i> Membro desde jan. 2026 &bull;
            <i class="bi bi-clipboard-check"></i> 5 denúncias registradas
          </p>
        </div>
      </div>

      <div class="divider"></div>

      <!-- Formulário de edição -->
      <h3 style="font-size:1rem; margin-bottom:1.25rem; display:flex; align-items:center; gap:.5rem;">
        <i class="bi bi-pencil-square" style="color:var(--primary);"></i> Editar informações
      </h3>

      <form id="perfilForm" novalidate>

        <div class="form-group">
          <label class="form-label" for="nome">Nome completo</label>
          <input type="text" id="nome" class="form-control-ca" value="João Ferreira" required>
          <span class="form-error">O nome é obrigatório.</span>
        </div>

        <div class="form-group">
          <label class="form-label" for="email">E-mail</label>
          <input type="email" id="email" class="form-control-ca" value="joao@email.com" required>
          <span class="form-error">Informe um e-mail válido.</span>
        </div>

        <div class="form-group">
          <label class="form-label" for="bairro">Bairro</label>
          <select id="bairro" class="form-control-ca">
            <option>Centro</option>
            <option selected>Vila Nova</option>
            <option>Jardim América</option>
            <option>Parque Sul</option>
            <option>Santa Luzia</option>
            <option>Outro</option>
          </select>
        </div>

        <!-- Sucesso ao salvar -->
        <div id="saveSuccess" class="alert-ca alert-success" style="display:none;">
          <i class="bi bi-check-circle-fill"></i>
          <span>Informações salvas com sucesso!</span>
        </div>

        <div style="display:flex; gap:1rem; flex-wrap:wrap;">
          <button type="submit" class="btn-ca btn-primary">
            <i class="bi bi-floppy"></i> Salvar alterações
          </button>
        </div>

      </form>

    </div><!-- /card perfil -->

    <!-- Card alterar senha -->
    <div class="card-ca" style="padding:2rem; margin-bottom:1.5rem;">
      <h3 style="font-size:1rem; margin-bottom:1.25rem; display:flex; align-items:center; gap:.5rem;">
        <i class="bi bi-key" style="color:var(--primary);"></i> Alterar senha
      </h3>

      <form id="senhaForm" novalidate>
        <div class="form-group">
          <label class="form-label" for="senhaAtual">Senha atual</label>
          <input type="password" id="senhaAtual" class="form-control-ca" placeholder="••••••••" required>
          <span class="form-error">Informe sua senha atual.</span>
        </div>

        <div style="display:grid; grid-template-columns:1fr 1fr; gap:1rem;">
          <div class="form-group">
            <label class="form-label" for="novaSenha">Nova senha</label>
            <input type="password" id="novaSenha" class="form-control-ca" placeholder="••••••••" required minlength="6">
            <span class="form-error">Mínimo 6 caracteres.</span>
          </div>
          <div class="form-group">
            <label class="form-label" for="confirmarSenha">Confirmar nova senha</label>
            <input type="password" id="confirmarSenha" class="form-control-ca" placeholder="••••••••" required>
            <span class="form-error">As senhas não coincidem.</span>
          </div>
        </div>

        <div id="senhaSuccess" class="alert-ca alert-success" style="display:none;">
          <i class="bi bi-check-circle-fill"></i>
          <span>Senha alterada com sucesso!</span>
        </div>

        <button type="submit" class="btn-ca btn-outline">
          <i class="bi bi-key-fill"></i> Alterar senha
        </button>
      </form>
    </div>

    <!-- Zona de perigo -->
    <div class="card-ca" style="padding:2rem; border-color:#FECACA;">
      <h3 style="font-size:1rem; margin-bottom:.5rem; display:flex; align-items:center; gap:.5rem; color:var(--danger);">
        <i class="bi bi-exclamation-triangle-fill"></i> Zona de risco
      </h3>
      <p style="font-size:.875rem; color:var(--text-muted); margin-bottom:1.25rem;">
        A exclusão da conta é permanente e irreversível. Todas as suas denúncias serão mantidas, mas sem vínculo com sua conta.
      </p>
      <button class="btn-ca btn-danger btn-sm" onclick="if(confirm('Tem certeza? Esta ação não pode ser desfeita.')) window.location.href='login.php'">
        <i class="bi bi-person-x-fill"></i> Excluir minha conta
      </button>
    </div>

  </div><!-- /page-wrapper -->

  <?php include 'partials/footer.php'; ?>

  <script>
    /* Salvar perfil */
    document.getElementById('perfilForm').addEventListener('submit', function (e) {
      e.preventDefault();
      const nome  = document.getElementById('nome');
      const email = document.getElementById('email');
      let valid = true;

      [nome, email].forEach(el => el.classList.remove('is-invalid'));

      if (!nome.value.trim()) { nome.classList.add('is-invalid'); valid = false; }
      if (!email.value || !/\S+@\S+\.\S+/.test(email.value)) { email.classList.add('is-invalid'); valid = false; }

      if (valid) {
        const msg = document.getElementById('saveSuccess');
        msg.style.display = 'flex';
        setTimeout(() => msg.style.display = 'none', 3000);
      }
    });

    /* Alterar senha */
    document.getElementById('senhaForm').addEventListener('submit', function (e) {
      e.preventDefault();
      const atual    = document.getElementById('senhaAtual');
      const nova     = document.getElementById('novaSenha');
      const confirmar = document.getElementById('confirmarSenha');
      let valid = true;

      [atual, nova, confirmar].forEach(el => el.classList.remove('is-invalid'));

      if (!atual.value)                        { atual.classList.add('is-invalid'); valid = false; }
      if (!nova.value || nova.value.length < 6) { nova.classList.add('is-invalid'); valid = false; }
      if (confirmar.value !== nova.value)       { confirmar.classList.add('is-invalid'); valid = false; }

      if (valid) {
        const msg = document.getElementById('senhaSuccess');
        msg.style.display = 'flex';
        [atual, nova, confirmar].forEach(el => el.value = '');
        setTimeout(() => msg.style.display = 'none', 3000);
      }
    });
  </script>

</body>
</html>
