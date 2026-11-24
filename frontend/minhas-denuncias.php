<?php
// Configurações, sessão e funções auxiliares
require_once '../backend/config/config.php';
require_once '../backend/config/Database.php';
require_once '../backend/includes/funcoes.php';
require_once '../backend/models/Denuncia.php';

// Usado no menu para destacar a página atual
$paginaAtual = 'minhas-denuncias';

// Página restrita: só usuários logados podem acessar
exigirLogin();

$conexao = conectar();

// Texto digitado na busca (opcional)
$busca = '';
if (isset($_GET['busca']) && is_string($_GET['busca'])) {
    $busca = trim($_GET['busca']);
}

// Todas as denúncias do usuário (inclusive as removidas pela moderação,
// para que ele saiba o que aconteceu com elas)
$filtros = array(
    'usuario_id'        => $_SESSION['usuario_id'],
    'incluir_ocultas' => true
);
$todas = listarDenuncias($conexao, $filtros, 'recentes', 1000, 0);

// Conta as denúncias para os cartões de resumo
$totalPendentes  = 0;
$totalResolvidas = 0;
foreach ($todas as $denuncia) {
    if ($denuncia['status_id'] == STATUS_PENDENTE) {
        $totalPendentes++;
    } elseif ($denuncia['status_id'] == STATUS_RESOLVIDA) {
        $totalResolvidas++;
    }
}

// Lista exibida na tabela (filtrada pela busca, se houver)
if ($busca != '') {
    $filtros['busca'] = $busca;
    $denuncias = listarDenuncias($conexao, $filtros, 'recentes', 1000, 0);
} else {
    $denuncias = $todas;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Minhas Denúncias — Cidade Ativa</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="css/style.css?v=2">
</head>
<body>

  <!-- Navbar -->
  <?php include 'partials/navbar.php'; ?>

  <div class="page-wrapper">

    <!-- Header + botão nova -->
    <div style="display:flex; align-items:flex-start; justify-content:space-between; flex-wrap:wrap; gap:1rem; margin-bottom:2rem;">
      <div class="page-header" style="margin-bottom:0;">
        <h1><i class="bi bi-list-check" style="color:var(--primary);"></i> Minhas Denúncias</h1>
        <p>Acompanhe o status de todas as suas denúncias registradas.</p>
      </div>
      <a href="nova-denuncia.php" class="btn-ca btn-primary">
        <i class="bi bi-plus-circle-fill"></i> Nova Denúncia
      </a>
    </div>

    <?php include 'partials/mensagem.php'; ?>

    <?php if ($totalPendentes > 0) { ?>
      <!-- Aviso: denúncias que ainda não foram aprovadas pela administração -->
      <div class="alert-ca alert-warning">
        <i class="bi bi-hourglass-split"></i>
        <span>Você tem <strong><?php echo $totalPendentes; ?></strong> denúncia(s) aguardando aprovação. Elas só aparecem para o público depois que a administração aprovar.</span>
      </div>
    <?php } ?>

    <!-- Cards de resumo rápido -->
    <div class="stats-grid" style="grid-template-columns: repeat(3, 1fr); margin-bottom:2rem;">
      <div class="stat-card">
        <div class="stat-icon stat-icon-blue"><i class="bi bi-clipboard-data"></i></div>
        <div class="num"><?php echo count($todas); ?></div>
        <div class="label">Total registradas</div>
      </div>
      <div class="stat-card">
        <div class="stat-icon stat-icon-yellow"><i class="bi bi-hourglass-split"></i></div>
        <div class="num"><?php echo $totalPendentes; ?></div>
        <div class="label">Aguardando aprovação</div>
      </div>
      <div class="stat-card">
        <div class="stat-icon stat-icon-green"><i class="bi bi-check-circle"></i></div>
        <div class="num"><?php echo $totalResolvidas; ?></div>
        <div class="label">Resolvidas</div>
      </div>
    </div>

    <!-- Tabela de denúncias -->
    <div class="table-card fade-in">

      <!-- Header da tabela com busca -->
      <div style="padding:1.25rem 1.5rem; display:flex; align-items:center; justify-content:space-between; gap:1rem; flex-wrap:wrap; border-bottom:1px solid var(--gray-100);">
        <h3 style="font-size:.95rem; font-weight:700;">Suas denúncias</h3>
        <form method="GET" action="minhas-denuncias.php" style="position:relative;">
          <i class="bi bi-search" style="position:absolute; left:.8rem; top:50%; transform:translateY(-50%); color:var(--gray-400); font-size:.85rem;"></i>
          <input type="text" name="busca" value="<?php echo e($busca); ?>" class="form-control-ca" placeholder="Buscar denúncias..." style="padding-left:2.3rem; font-size:.85rem; width:220px;">
        </form>
      </div>

      <div style="overflow-x:auto;">
        <table class="table-ca">
          <thead>
            <tr>
              <th>Título</th>
              <th>Categoria</th>
              <th>Bairro</th>
              <th>Status</th>
              <th>Data</th>
              <th>Ação</th>
            </tr>
          </thead>
          <tbody>
            <?php if (count($denuncias) == 0) { ?>
              <tr>
                <td colspan="6" style="text-align:center; color:var(--text-muted); padding:2rem;">
                  <?php if ($busca != '') { ?>
                    Nenhuma denúncia encontrada para "<?php echo e($busca); ?>".
                  <?php } else { ?>
                    Você ainda não registrou nenhuma denúncia.
                  <?php } ?>
                </td>
              </tr>
            <?php } ?>

            <?php foreach ($denuncias as $denuncia) { ?>
            <tr>
              <td style="font-weight:600; max-width:200px;"><?php echo e($denuncia['titulo']); ?></td>
              <td><span class="badge-ca badge-categoria"><i class="bi <?php echo e($denuncia['categoria_icone']); ?>"></i> <?php echo e($denuncia['categoria_nome']); ?></span></td>
              <td><?php echo e($denuncia['bairro']); ?></td>
              <td>
                <span class="badge-ca <?php echo classeStatus($denuncia['status_id']); ?>"><?php echo e($denuncia['status_nome']); ?></span>
                <?php if ($denuncia['status_id'] == STATUS_PENDENTE) { ?>
                  <p style="font-size:.75rem; color:var(--text-muted); margin-top:.3rem;">Aguardando aprovação</p>
                <?php } ?>
              </td>
              <td style="color:var(--text-muted); font-size:.85rem;"><?php echo formatarData($denuncia['data_criacao']); ?></td>
              <td>
                <div class="table-actions">
                  <a href="denuncia.php?id=<?php echo $denuncia['id']; ?>" class="btn-ca btn-outline btn-sm">
                    <i class="bi bi-eye"></i> Visualizar
                  </a>
                  <?php if ($denuncia['status_id'] == STATUS_PENDENTE) { ?>
                    <a href="editar-denuncia.php?id=<?php echo $denuncia['id']; ?>" class="btn-ca btn-ghost btn-sm" title="Editar">
                      <i class="bi bi-pencil"></i>
                    </a>
                  <?php } ?>
                </div>
              </td>
            </tr>
            <?php } ?>
          </tbody>
        </table>
      </div><!-- /overflow -->

    </div><!-- /table-card -->
  </div><!-- /page-wrapper -->

  <?php include 'partials/footer.php'; ?>

</body>
</html>
