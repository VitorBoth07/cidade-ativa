<?php
// ============================================================
// navbar.php — Barra de navegação do site
// Mostra links diferentes para visitante, usuário e administrador.
// Antes de incluir, a página define $paginaAtual (ex.: 'index')
// para destacar o link da página aberta.
// ============================================================
?>
<nav class="navbar-ca">
  <div class="container-fluid">
    <a href="index.php" class="nav-brand">
      <div class="brand-icon"><i class="bi bi-geo-alt-fill"></i></div>
      Cidade Ativa
    </a>

    <ul class="nav-links" id="navLinks">
      <li><a href="index.php" <?php if ($paginaAtual == 'index') echo 'class="active"'; ?>>Início</a></li>
      <li><a href="index.php#denuncias" <?php if ($paginaAtual == 'denuncia') echo 'class="active"'; ?>>Denúncias</a></li>

      <?php if (usuarioLogado()) { ?>
        <!-- Links que só aparecem para quem está logado -->
        <li><a href="nova-denuncia.php" <?php if ($paginaAtual == 'nova-denuncia') echo 'class="active"'; ?>>Nova Denúncia</a></li>
        <li><a href="minhas-denuncias.php" <?php if ($paginaAtual == 'minhas-denuncias') echo 'class="active"'; ?>>Minhas Denúncias</a></li>
      <?php } ?>

      <?php if (ehAdmin()) { ?>
        <!-- Link que só aparece para o administrador -->
        <li><a href="admin-dashboard.php">Painel</a></li>
      <?php } ?>
    </ul>

    <div class="nav-actions">
      <?php if (usuarioLogado()) { ?>
        <a href="perfil.php" class="btn-ca btn-ghost btn-sm">
          <i class="bi bi-person-circle"></i> <?php echo e($_SESSION['usuario_nome']); ?>
        </a>
        <a href="../backend/controllers/AuthController.php?acao=logout" class="btn-ca btn-outline btn-sm">Sair</a>
      <?php } else { ?>
        <a href="login.php" class="btn-ca btn-outline btn-sm">Entrar</a>
        <a href="cadastro.php" class="btn-ca btn-primary btn-sm">Cadastrar-se</a>
      <?php } ?>

      <!-- Hamburguer para mobile -->
      <button class="btn-ca btn-ghost btn-sm" id="menuToggle" style="display:none;" aria-label="Menu">
        <i class="bi bi-list" style="font-size:1.2rem;"></i>
      </button>
    </div>
  </div>
</nav>
