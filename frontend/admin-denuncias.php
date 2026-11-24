<?php
// Configurações, sessão e funções auxiliares
require_once '../backend/config/config.php';
require_once '../backend/config/Database.php';
require_once '../backend/includes/funcoes.php';
require_once '../backend/models/Denuncia.php';
require_once '../backend/models/Categoria.php';

// Usado no menu para destacar a página atual
$paginaAtual = 'admin-denuncias';

// Página restrita: só o administrador pode acessar
exigirAdmin();

$conexao = conectar();

// ------------------------------------------------------------
// Filtros (chegam pela URL, via GET)
// ------------------------------------------------------------
$busca = '';
if (isset($_GET['busca']) && is_string($_GET['busca'])) {
    $busca = trim($_GET['busca']);
}
$categoriaEscolhida = 0;
if (isset($_GET['categoria'])) {
    $categoriaEscolhida = (int) $_GET['categoria'];
}
$statusEscolhido = 0;
if (isset($_GET['status'])) {
    $statusEscolhido = (int) $_GET['status'];
}

// O administrador vê todas as denúncias, inclusive as removidas
$filtros = array(
    'busca'             => $busca,
    'incluir_ocultas' => true
);
if ($categoriaEscolhida > 0) {
    $filtros['categorias'] = array($categoriaEscolhida);
}
if ($statusEscolhido > 0) {
    $filtros['status'] = array($statusEscolhido);
}

// ------------------------------------------------------------
// Paginação: 10 por página
// ------------------------------------------------------------
$porPagina = 10;
$pagina = 1;
if (isset($_GET['pagina'])) {
    $pagina = max(1, (int) $_GET['pagina']);
}

$totalSistema    = contarDenuncias($conexao, array('incluir_ocultas' => true));
$totalAguardando = contarDenuncias($conexao, array('incluir_ocultas' => true, 'status' => array(STATUS_PENDENTE)));
$totalResultados = contarDenuncias($conexao, $filtros);
$totalPaginas    = max(1, ceil($totalResultados / $porPagina));
$inicio          = ($pagina - 1) * $porPagina;

$denuncias   = listarDenuncias($conexao, $filtros, 'recentes', $porPagina, $inicio);
$categorias  = listarCategorias($conexao);
$listaStatus = listarStatus($conexao);

// Monta o link de uma página mantendo os filtros atuais
function linkPagina($numero)
{
    $parametros = $_GET;
    $parametros['pagina'] = $numero;
    return 'admin-denuncias.php?' . http_build_query($parametros);
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Gerenciar Denúncias — Cidade Ativa</title>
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
          <h1>Gerenciar Denúncias</h1>
          <p style="color:var(--text-muted); font-size:.875rem;"><?php echo $totalSistema; ?> denúncia(s) registrada(s) no sistema</p>
        </div>
        <!-- Atalho para a lista das denúncias que esperam aprovação -->
        <a href="admin-denuncias.php?status=<?php echo STATUS_PENDENTE; ?>" class="btn-ca btn-sm <?php echo ($statusEscolhido == STATUS_PENDENTE) ? 'btn-primary' : 'btn-outline'; ?>">
          <i class="bi bi-hourglass-split"></i> Aguardando aprovação (<?php echo $totalAguardando; ?>)
        </a>
      </div>

      <?php include 'partials/mensagem.php'; ?>

      <!-- Filtros rápidos + busca (formulário GET) -->
      <form method="GET" action="admin-denuncias.php" style="background:var(--white); border-radius:var(--radius-lg); padding:1.25rem 1.5rem; border:1px solid var(--gray-200); box-shadow:var(--shadow-sm); margin-bottom:1.5rem; display:flex; flex-wrap:wrap; gap:1rem; align-items:center;">

        <div style="position:relative; flex:1; min-width:200px;">
          <i class="bi bi-search" style="position:absolute; left:.85rem; top:50%; transform:translateY(-50%); color:var(--gray-400); font-size:.85rem;"></i>
          <input type="text" name="busca" value="<?php echo e($busca); ?>" class="form-control-ca" placeholder="Buscar por título ou bairro..." style="padding-left:2.3rem; font-size:.875rem;">
        </div>

        <select name="categoria" class="form-control-ca" style="width:auto; font-size:.875rem;" onchange="this.form.submit()">
          <option value="">Todas as categorias</option>
          <?php foreach ($categorias as $categoria) { ?>
            <option value="<?php echo $categoria['id']; ?>" <?php if ($categoria['id'] == $categoriaEscolhida) echo 'selected'; ?>><?php echo e($categoria['nome']); ?></option>
          <?php } ?>
        </select>

        <select name="status" class="form-control-ca" style="width:auto; font-size:.875rem;" onchange="this.form.submit()">
          <option value="">Todos os status</option>
          <?php foreach ($listaStatus as $status) { ?>
            <option value="<?php echo $status['id']; ?>" <?php if ($status['id'] == $statusEscolhido) echo 'selected'; ?>><?php echo e($status['nome']); ?></option>
          <?php } ?>
        </select>

        <a href="admin-denuncias.php" class="btn-ca btn-ghost btn-sm">
          <i class="bi bi-x-circle"></i> Limpar
        </a>
      </form>

      <!-- Tabela -->
      <div class="table-card fade-in">
        <div style="overflow-x:auto;">
          <table class="table-ca">
            <thead>
              <tr>
                <th>ID</th>
                <th>Título</th>
                <th>Categoria</th>
                <th>Bairro</th>
                <th>Status</th>
                <th>Data</th>
                <th>Ações</th>
              </tr>
            </thead>
            <tbody>

              <?php if (count($denuncias) == 0) { ?>
                <tr>
                  <td colspan="7" style="text-align:center; color:var(--text-muted); padding:2rem;">Nenhuma denúncia encontrada.</td>
                </tr>
              <?php } ?>

              <?php foreach ($denuncias as $denuncia) { ?>
              <tr>
                <td style="color:var(--text-muted); font-size:.8rem; font-weight:600;">#<?php echo str_pad($denuncia['id'], 4, '0', STR_PAD_LEFT); ?></td>
                <td style="font-weight:600; max-width:180px;"><?php echo e($denuncia['titulo']); ?></td>
                <td><span class="badge-ca badge-categoria" style="font-size:.75rem;"><?php echo e($denuncia['categoria_nome']); ?></span></td>
                <td style="font-size:.875rem;"><?php echo e($denuncia['bairro']); ?></td>
                <td>
                  <!-- Ao trocar a opção, o formulário é enviado e o status muda -->
                  <form method="POST" action="../backend/controllers/AdminController.php">
                    <input type="hidden" name="acao" value="alterar_status">
                    <input type="hidden" name="denuncia_id" value="<?php echo $denuncia['id']; ?>">
                    <input type="hidden" name="observacao" value="">
                    <select name="status_id" class="status-select" onchange="this.form.submit()">
                      <?php foreach ($listaStatus as $status) { ?>
                        <option value="<?php echo $status['id']; ?>" <?php if ($status['id'] == $denuncia['status_id']) echo 'selected'; ?>><?php echo e($status['nome']); ?></option>
                      <?php } ?>
                    </select>
                  </form>
                </td>
                <td style="color:var(--text-muted); font-size:.82rem;"><?php echo formatarData($denuncia['data_criacao']); ?></td>
                <td>
                  <div class="table-actions">
                    <a href="denuncia.php?id=<?php echo $denuncia['id']; ?>" class="btn-ca btn-outline btn-sm" title="Visualizar">
                      <i class="bi bi-eye"></i>
                    </a>
                    <?php if ($denuncia['status_id'] == STATUS_PENDENTE) { ?>
                      <!-- Aprovar = mudar para "Em análise"; a denúncia passa a ser pública -->
                      <form method="POST" action="../backend/controllers/AdminController.php">
                        <input type="hidden" name="acao" value="alterar_status">
                        <input type="hidden" name="denuncia_id" value="<?php echo $denuncia['id']; ?>">
                        <input type="hidden" name="status_id" value="<?php echo STATUS_EM_ANALISE; ?>">
                        <input type="hidden" name="observacao" value="Denúncia aprovada pela moderação">
                        <button type="submit" class="btn-ca btn-primary btn-sm" title="Aprovar e tornar pública">
                          <i class="bi bi-check-lg"></i> Aprovar
                        </button>
                      </form>
                    <?php } ?>
                    <?php if ($denuncia['status_id'] != STATUS_REMOVIDA) { ?>
                      <!-- Remover = marcar como falsa (a denúncia não é apagada) -->
                      <form method="POST" action="../backend/controllers/AdminController.php" onsubmit="return confirm('Marcar esta denúncia como falsa e removê-la da lista pública?');">
                        <input type="hidden" name="acao" value="remover">
                        <input type="hidden" name="denuncia_id" value="<?php echo $denuncia['id']; ?>">
                        <button type="submit" class="btn-ca btn-danger btn-sm" title="Remover denúncia falsa">
                          <i class="bi bi-trash"></i>
                        </button>
                      </form>
                    <?php } ?>
                  </div>
                </td>
              </tr>
              <?php } ?>

            </tbody>
          </table>
        </div><!-- /overflow -->

        <!-- Paginação -->
        <div style="padding:1rem 1.5rem; display:flex; align-items:center; justify-content:space-between; border-top:1px solid var(--gray-100); flex-wrap:wrap; gap:.5rem;">
          <span style="font-size:.82rem; color:var(--text-muted);">Mostrando <?php echo count($denuncias); ?> de <?php echo $totalResultados; ?> denúncia(s)</span>
          <?php if ($totalPaginas > 1) { ?>
          <div style="display:flex; gap:.35rem;">
            <?php for ($i = 1; $i <= $totalPaginas; $i++) { ?>
              <a href="<?php echo e(linkPagina($i)); ?>" class="btn-ca btn-sm <?php echo ($i == $pagina) ? 'btn-primary' : 'btn-ghost'; ?>"><?php echo $i; ?></a>
            <?php } ?>
          </div>
          <?php } ?>
        </div>

      </div><!-- /table-card -->

    </main>
  </div>

</body>
</html>
