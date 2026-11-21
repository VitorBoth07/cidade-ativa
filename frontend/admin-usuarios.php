<?php
// Configurações, sessão e funções auxiliares
require_once '../backend/config/config.php';
require_once '../backend/config/Database.php';
require_once '../backend/includes/funcoes.php';
require_once '../backend/models/Usuario.php';

// Usado no menu para destacar a página atual
$paginaAtual = 'admin-usuarios';

// Página restrita: só o administrador pode acessar
exigirAdmin();

$conexao = conectar();

// Busca por nome ou e-mail (opcional)
$busca = '';
if (isset($_GET['busca']) && is_string($_GET['busca'])) {
    $busca = trim($_GET['busca']);
}

$usuarios = listarUsuarios($conexao, $busca);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Gerenciar Usuários — Cidade Ativa</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="css/style.css?v=2">
</head>
<body>

  <div class="admin-wrapper">

    <!-- Sidebar -->
    <?php include 'partials/admin-sidebar.php'; ?>

    <!-- Conteúdo -->
    <main class="admin-content">

      <div class="admin-header">
        <div>
          <h1>Gerenciar Usuários</h1>
          <p style="color:var(--text-muted); font-size:.875rem;">Contas cadastradas no sistema</p>
        </div>
      </div>

      <?php include 'partials/mensagem.php'; ?>

      <!-- Tabela de usuários -->
      <div class="table-card fade-in">

        <!-- Header da tabela com busca -->
        <div style="padding:1.25rem 1.5rem; display:flex; align-items:center; justify-content:space-between; gap:1rem; flex-wrap:wrap; border-bottom:1px solid var(--gray-100);">
          <h3 style="font-size:.95rem; font-weight:700;">Usuários</h3>
          <form method="GET" action="admin-usuarios.php" style="position:relative;">
            <i class="bi bi-search" style="position:absolute; left:.8rem; top:50%; transform:translateY(-50%); color:var(--gray-400); font-size:.85rem;"></i>
            <input type="text" name="busca" value="<?php echo e($busca); ?>" class="form-control-ca" placeholder="Buscar por nome ou e-mail..." style="padding-left:2.3rem; font-size:.85rem; width:240px;">
          </form>
        </div>

        <div style="overflow-x:auto;">
          <table class="table-ca">
            <thead>
              <tr>
                <th>Nome</th>
                <th>E-mail</th>
                <th>Telefone</th>
                <th>Perfil</th>
                <th>Denúncias</th>
                <th>Cadastro</th>
                <th>Ações</th>
              </tr>
            </thead>
            <tbody>

              <?php if (count($usuarios) == 0) { ?>
                <tr>
                  <td colspan="7" style="text-align:center; color:var(--text-muted); padding:2rem;">Nenhum usuário encontrado.</td>
                </tr>
              <?php } ?>

              <?php foreach ($usuarios as $usuario) {
                  $ehVoce  = ($usuario['id'] == $_SESSION['usuario_id']);
                  $ehAdmin = ($usuario['tipo'] == 'administrador');
              ?>
              <tr>
                <td style="font-weight:600;">
                  <?php echo e($usuario['nome']); ?>
                  <?php if ($ehVoce) { ?><span style="font-size:.75rem; color:var(--text-muted); font-weight:400;">(você)</span><?php } ?>
                </td>
                <td style="font-size:.875rem;"><?php echo e($usuario['email']); ?></td>
                <td style="font-size:.875rem; color:var(--text-muted);"><?php echo $usuario['telefone'] ? e($usuario['telefone']) : '—'; ?></td>
                <td>
                  <?php if ($ehAdmin) { ?>
                    <span class="badge-ca badge-analise">Administrador</span>
                  <?php } else { ?>
                    <span class="badge-ca badge-categoria">Usuário</span>
                  <?php } ?>
                </td>
                <td><span class="badge-ca badge-categoria"><?php echo $usuario['total_denuncias']; ?></span></td>
                <td style="color:var(--text-muted); font-size:.82rem;"><?php echo formatarData($usuario['data_cadastro']); ?></td>
                <td>
                  <?php if ($ehVoce) { ?>
                    <span style="font-size:.8rem; color:var(--text-muted);">—</span>
                  <?php } else { ?>
                  <div class="table-actions">
                    <!-- Alterna entre usuário comum e administrador -->
                    <form method="POST" action="../backend/controllers/AdminController.php">
                      <input type="hidden" name="acao" value="alterar_tipo">
                      <input type="hidden" name="usuario_id" value="<?php echo $usuario['id']; ?>">
                      <?php if ($ehAdmin) { ?>
                        <input type="hidden" name="tipo" value="usuario">
                        <button type="submit" class="btn-ca btn-outline btn-sm" title="Tornar usuário comum">
                          <i class="bi bi-person"></i> Tornar usuário
                        </button>
                      <?php } else { ?>
                        <input type="hidden" name="tipo" value="administrador">
                        <button type="submit" class="btn-ca btn-outline btn-sm" title="Tornar administrador">
                          <i class="bi bi-shield-check"></i> Tornar admin
                        </button>
                      <?php } ?>
                    </form>

                    <form method="POST" action="../backend/controllers/AdminController.php" onsubmit="return confirm('Excluir este usuário? As denúncias dele continuarão no sistema, sem autor.');">
                      <input type="hidden" name="acao" value="excluir_usuario">
                      <input type="hidden" name="usuario_id" value="<?php echo $usuario['id']; ?>">
                      <button type="submit" class="btn-ca btn-danger btn-sm" title="Excluir usuário">
                        <i class="bi bi-trash"></i>
                      </button>
                    </form>
                  </div>
                  <?php } ?>
                </td>
              </tr>
              <?php } ?>

            </tbody>
          </table>
        </div>

        <div style="padding:1rem 1.5rem; border-top:1px solid var(--gray-100);">
          <span style="font-size:.82rem; color:var(--text-muted);"><?php echo count($usuarios); ?> usuário(s)</span>
        </div>
      </div>

    </main>
  </div>

</body>
</html>
