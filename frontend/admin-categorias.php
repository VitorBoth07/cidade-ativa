<?php
// Configurações, sessão e funções auxiliares
require_once '../backend/config/config.php';
require_once '../backend/config/Database.php';
require_once '../backend/includes/funcoes.php';
require_once '../backend/models/Categoria.php';

// Usado no menu para destacar a página atual
$paginaAtual = 'admin-categorias';

// Página restrita: só o administrador pode acessar
exigirAdmin();

$conexao = conectar();
$categorias = listarCategoriasComTotal($conexao);

// Modo edição: admin-categorias.php?editar=ID preenche o formulário
$editando = null;
if (isset($_GET['editar'])) {
    $editando = buscarCategoriaPorId($conexao, (int) $_GET['editar']);
}

// Valores que aparecem no formulário (vazios para uma nova categoria)
$formId        = '';
$formNome      = '';
$formDescricao = '';
$formIcone     = 'bi-tag';
if ($editando) {
    $formId        = $editando['id'];
    $formNome      = $editando['nome'];
    $formDescricao = $editando['descricao'];
    $formIcone     = $editando['icone'];
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Gerenciar Categorias — Cidade Ativa</title>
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
          <h1>Gerenciar Categorias</h1>
          <p style="color:var(--text-muted); font-size:.875rem;">Categorias usadas para classificar as denúncias</p>
        </div>
      </div>

      <?php include 'partials/mensagem.php'; ?>

      <!-- Layout: formulário + tabela lado a lado -->
      <div style="display:grid; grid-template-columns:320px 1fr; gap:1.5rem; align-items:start;">

        <!-- Formulário de nova categoria / edição -->
        <div class="card-ca" style="padding:1.75rem;">
          <h3 style="font-size:1rem; font-weight:700; margin-bottom:1.25rem; display:flex; align-items:center; gap:.5rem;">
            <i class="bi <?php echo $editando ? 'bi-pencil-square' : 'bi-plus-circle'; ?>" style="color:var(--primary);"></i>
            <span><?php echo $editando ? 'Editar categoria' : 'Nova categoria'; ?></span>
          </h3>

          <form method="POST" action="../backend/controllers/CategoriaController.php" novalidate>
            <input type="hidden" name="acao" value="salvar">
            <!-- Vazio = nova categoria; preenchido = edição -->
            <input type="hidden" name="id" value="<?php echo e($formId); ?>">

            <div class="form-group">
              <label class="form-label" for="nomeCategoria">Nome da categoria <span style="color:var(--danger);">*</span></label>
              <input type="text" id="nomeCategoria" name="nome" class="form-control-ca" placeholder="Ex: Trânsito" maxlength="100" value="<?php echo e($formNome); ?>" required>
            </div>

            <div class="form-group">
              <label class="form-label" for="descricaoCategoria">Descrição <span style="font-weight:400; color:var(--text-muted);">(opcional)</span></label>
              <input type="text" id="descricaoCategoria" name="descricao" class="form-control-ca" placeholder="Ex: Semáforos, sinalização e faixas" maxlength="255" value="<?php echo e($formDescricao); ?>">
            </div>

            <!-- Seletor de ícones: o administrador só clica no ícone desejado -->
            <div class="form-group">
              <label class="form-label">Ícone</label>
              <div class="icones-grid">
                <?php foreach ($iconesCategoria as $classe => $nomeIcone) { ?>
                  <label class="icone-opcao" title="<?php echo e($nomeIcone); ?>">
                    <input type="radio" name="icone" value="<?php echo e($classe); ?>" <?php if ($classe == $formIcone) echo 'checked'; ?>>
                    <i class="bi <?php echo e($classe); ?>"></i>
                    <?php echo e($nomeIcone); ?>
                  </label>
                <?php } ?>
              </div>
            </div>

            <div style="display:flex; gap:.75rem; flex-wrap:wrap;">
              <button type="submit" class="btn-ca btn-primary">
                <i class="bi <?php echo $editando ? 'bi-floppy' : 'bi-plus-lg'; ?>"></i> <?php echo $editando ? 'Salvar' : 'Adicionar'; ?>
              </button>
              <?php if ($editando) { ?>
                <a href="admin-categorias.php" class="btn-ca btn-ghost btn-sm">Cancelar</a>
              <?php } ?>
            </div>
          </form>
        </div>

        <!-- Tabela de categorias -->
        <div class="table-card fade-in">
          <div style="padding:1.25rem 1.5rem; border-bottom:1px solid var(--gray-100);">
            <h3 style="font-size:.95rem; font-weight:700;">Categorias cadastradas</h3>
          </div>

          <table class="table-ca">
            <thead>
              <tr>
                <th>ID</th>
                <th>Nome</th>
                <th>Ícone</th>
                <th>Denúncias</th>
                <th>Ações</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($categorias as $categoria) {
                  // Nome amigável do ícone (ex.: "Gota d'água")
                  $nomeDoIcone = 'Etiqueta';
                  if (isset($iconesCategoria[$categoria['icone']])) {
                      $nomeDoIcone = $iconesCategoria[$categoria['icone']];
                  }
              ?>
              <tr>
                <td style="color:var(--text-muted); font-size:.82rem; font-weight:600;"><?php echo str_pad($categoria['id'], 2, '0', STR_PAD_LEFT); ?></td>
                <td>
                  <span style="font-weight:600;"><?php echo e($categoria['nome']); ?></span>
                  <?php if ($categoria['descricao']) { ?>
                    <p style="font-size:.78rem; color:var(--text-muted);"><?php echo e($categoria['descricao']); ?></p>
                  <?php } ?>
                </td>
                <td style="font-size:.85rem;"><i class="bi <?php echo e($categoria['icone']); ?>" style="color:var(--primary);"></i> <?php echo e($nomeDoIcone); ?></td>
                <td><span class="badge-ca badge-categoria"><?php echo $categoria['total_denuncias']; ?></span></td>
                <td>
                  <div class="table-actions">
                    <a href="admin-categorias.php?editar=<?php echo $categoria['id']; ?>" class="btn-ca btn-outline btn-sm" title="Editar">
                      <i class="bi bi-pencil"></i>
                    </a>
                    <form method="POST" action="../backend/controllers/CategoriaController.php" onsubmit="return confirm('Excluir esta categoria?');">
                      <input type="hidden" name="acao" value="excluir">
                      <input type="hidden" name="id" value="<?php echo $categoria['id']; ?>">
                      <button type="submit" class="btn-ca btn-danger btn-sm" title="Excluir">
                        <i class="bi bi-trash"></i>
                      </button>
                    </form>
                  </div>
                </td>
              </tr>
              <?php } ?>
            </tbody>
          </table>

          <div style="padding:1rem 1.5rem; border-top:1px solid var(--gray-100);">
            <span style="font-size:.82rem; color:var(--text-muted);"><?php echo count($categorias); ?> categoria(s) cadastrada(s)</span>
          </div>
        </div>

      </div><!-- /grid -->

    </main>
  </div>

</body>
</html>
