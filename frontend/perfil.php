<?php
// Configurações, sessão e funções auxiliares
require_once '../backend/config/config.php';
require_once '../backend/config/Database.php';
require_once '../backend/includes/funcoes.php';
require_once '../backend/models/Usuario.php';

// Usado no menu para destacar a página atual
$paginaAtual = 'perfil';

// Página restrita: só usuários logados podem acessar
exigirLogin();

// Busca os dados atualizados do usuário logado
$conexao = conectar();
$usuario = buscarUsuarioPorId($conexao, $_SESSION['usuario_id']);
$totalDenuncias = contarDenunciasDoUsuario($conexao, $usuario['id']);

// Primeira letra do nome, exibida no círculo do avatar
$inicial = mb_strtoupper(mb_substr($usuario['nome'], 0, 1));
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Meu Perfil — Cidade Ativa</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="css/style.css?v=2">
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
        <div class="profile-avatar"><?php echo e($inicial); ?></div>
        <div>
          <h2 style="font-size:1.25rem; margin-bottom:.25rem;"><?php echo e($usuario['nome']); ?></h2>
          <p style="color:var(--text-muted); font-size:.9rem;">
            <i class="bi bi-envelope"></i> <?php echo e($usuario['email']); ?>
          </p>
          <p style="color:var(--text-muted); font-size:.85rem; margin-top:.2rem;">
            <i class="bi bi-calendar3"></i> Membro desde <?php echo formatarData($usuario['data_cadastro']); ?> &bull;
            <i class="bi bi-clipboard-check"></i> <?php echo $totalDenuncias; ?> denúncia(s) registrada(s)
          </p>
        </div>
      </div>

      <div class="divider"></div>

      <!-- Formulário de edição -->
      <h3 style="font-size:1rem; margin-bottom:1.25rem; display:flex; align-items:center; gap:.5rem;">
        <i class="bi bi-pencil-square" style="color:var(--primary);"></i> Editar informações
      </h3>

      <form id="perfilForm" method="POST" action="../backend/controllers/AuthController.php" novalidate>
        <input type="hidden" name="acao" value="atualizar_perfil">

        <div class="form-group">
          <label class="form-label" for="nome">Nome completo</label>
          <input type="text" id="nome" name="nome" class="form-control-ca" value="<?php echo e($usuario['nome']); ?>" maxlength="100" required>
          <span class="form-error">O nome é obrigatório.</span>
        </div>

        <div class="form-group">
          <label class="form-label" for="email">E-mail</label>
          <input type="email" id="email" name="email" class="form-control-ca" value="<?php echo e($usuario['email']); ?>" maxlength="150" required>
          <span class="form-error">Informe um e-mail válido.</span>
        </div>

        <div class="form-group">
          <label class="form-label" for="telefone">
            Telefone
            <span style="font-weight:400; color:var(--text-muted);">(opcional)</span>
          </label>
          <input type="tel" id="telefone" name="telefone" class="form-control-ca" value="<?php echo e($usuario['telefone']); ?>" placeholder="(51) 99999-9999" maxlength="20">
          <p class="form-hint">Usado para recuperar sua senha, caso esqueça.</p>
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

      <form id="senhaForm" method="POST" action="../backend/controllers/AuthController.php" novalidate>
        <input type="hidden" name="acao" value="alterar_senha">

        <div class="form-group">
          <label class="form-label" for="senhaAtual">Senha atual</label>
          <input type="password" id="senhaAtual" name="senha_atual" class="form-control-ca" placeholder="••••••••" required>
          <span class="form-error">Informe sua senha atual.</span>
        </div>

        <div style="display:grid; grid-template-columns:1fr 1fr; gap:1rem;">
          <div class="form-group">
            <label class="form-label" for="novaSenha">Nova senha</label>
            <input type="password" id="novaSenha" name="nova_senha" class="form-control-ca" placeholder="••••••••" required minlength="6">
            <span class="form-error">Mínimo 6 caracteres.</span>
          </div>
          <div class="form-group">
            <label class="form-label" for="confirmarSenha">Confirmar nova senha</label>
            <input type="password" id="confirmarSenha" name="confirmar_senha" class="form-control-ca" placeholder="••••••••" required>
            <span class="form-error">As senhas não coincidem.</span>
          </div>
        </div>

        <button type="submit" class="btn-ca btn-outline">
          <i class="bi bi-key-fill"></i> Alterar senha
        </button>
      </form>
    </div>

    <?php if (!ehAdmin()) { ?>
    <!-- Zona de perigo (não aparece para o administrador) -->
    <div class="card-ca" style="padding:2rem; border-color:#FECACA;">
      <h3 style="font-size:1rem; margin-bottom:.5rem; display:flex; align-items:center; gap:.5rem; color:var(--danger);">
        <i class="bi bi-exclamation-triangle-fill"></i> Zona de risco
      </h3>
      <p style="font-size:.875rem; color:var(--text-muted); margin-bottom:1.25rem;">
        A exclusão da conta é permanente e irreversível. Todas as suas denúncias serão mantidas, mas sem vínculo com sua conta.
      </p>
      <form method="POST" action="../backend/controllers/AuthController.php" onsubmit="return confirm('Tem certeza? Esta ação não pode ser desfeita.');">
        <input type="hidden" name="acao" value="excluir_conta">
        <button type="submit" class="btn-ca btn-danger btn-sm">
          <i class="bi bi-person-x-fill"></i> Excluir minha conta
        </button>
      </form>
    </div>
    <?php } ?>

  </div><!-- /page-wrapper -->

  <?php include 'partials/footer.php'; ?>

  <script>
    /* Validação no navegador (o PHP valida de novo no servidor).
       Só impede o envio quando algum campo está errado. */

    /* Salvar perfil */
    document.getElementById('perfilForm').addEventListener('submit', function (e) {
      const nome  = document.getElementById('nome');
      const email = document.getElementById('email');
      let valid = true;

      [nome, email].forEach(el => el.classList.remove('is-invalid'));

      if (!nome.value.trim()) { nome.classList.add('is-invalid'); valid = false; }
      if (!email.value || !/\S+@\S+\.\S+/.test(email.value)) { email.classList.add('is-invalid'); valid = false; }

      if (!valid) e.preventDefault();
    });

    /* Alterar senha */
    document.getElementById('senhaForm').addEventListener('submit', function (e) {
      const atual    = document.getElementById('senhaAtual');
      const nova     = document.getElementById('novaSenha');
      const confirmar = document.getElementById('confirmarSenha');
      let valid = true;

      [atual, nova, confirmar].forEach(el => el.classList.remove('is-invalid'));

      if (!atual.value)                        { atual.classList.add('is-invalid'); valid = false; }
      if (!nova.value || nova.value.length < 6) { nova.classList.add('is-invalid'); valid = false; }
      if (confirmar.value !== nova.value)       { confirmar.classList.add('is-invalid'); valid = false; }

      if (!valid) e.preventDefault();
    });
  </script>

</body>
</html>
