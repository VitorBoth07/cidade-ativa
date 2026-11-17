<?php
// ============================================================
// admin-sidebar.php — Menu lateral do painel administrativo
// A página define $paginaAtual para destacar o item aberto.
// ============================================================
?>
<aside class="admin-sidebar">
  <div class="brand">
    <div style="width:30px; height:30px; background:var(--primary); border-radius:6px; display:flex; align-items:center; justify-content:center;">
      <i class="bi bi-geo-alt-fill" style="font-size:.9rem;"></i>
    </div>
    Cidade Ativa
  </div>

  <div class="admin-nav-section">Painel</div>
  <a href="admin-dashboard.php" class="admin-nav-item <?php if ($paginaAtual == 'admin-dashboard') echo 'active'; ?>">
    <i class="bi bi-speedometer2"></i> Dashboard
  </a>

  <div class="admin-nav-section">Gestão</div>
  <a href="admin-denuncias.php" class="admin-nav-item <?php if ($paginaAtual == 'admin-denuncias') echo 'active'; ?>">
    <i class="bi bi-clipboard-check"></i> Denúncias
  </a>
  <a href="admin-categorias.php" class="admin-nav-item <?php if ($paginaAtual == 'admin-categorias') echo 'active'; ?>">
    <i class="bi bi-tags"></i> Categorias
  </a>
  <a href="admin-usuarios.php" class="admin-nav-item <?php if ($paginaAtual == 'admin-usuarios') echo 'active'; ?>">
    <i class="bi bi-people"></i> Usuários
  </a>

  <div class="admin-nav-section">Conta</div>
  <a href="perfil.php" class="admin-nav-item">
    <i class="bi bi-person-circle"></i> Meu Perfil
  </a>
  <a href="../backend/controllers/AuthController.php?acao=logout" class="admin-nav-item" style="color:rgba(255,100,100,.7);">
    <i class="bi bi-box-arrow-left"></i> Sair
  </a>
</aside>
