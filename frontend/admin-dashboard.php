<?php
// Configurações, sessão e funções auxiliares
require_once '../backend/config/config.php';
require_once '../backend/config/Database.php';
require_once '../backend/includes/funcoes.php';
require_once '../backend/models/Denuncia.php';

// Usado no menu para destacar a página atual
$paginaAtual = 'admin-dashboard';

// Página restrita: só o administrador pode acessar
exigirAdmin();

$conexao = conectar();

// ------------------------------------------------------------
// Cartões de resumo
// ------------------------------------------------------------
// O painel vê também as denúncias ocultas ao público ('incluir_ocultas').
// O total conta todos os status, menos "Removida".
$totalGeral      = contarDenuncias($conexao, array('incluir_ocultas' => true,
                       'status' => array(STATUS_PENDENTE, STATUS_EM_ANALISE, STATUS_EM_ANDAMENTO, STATUS_RESOLVIDA)));
$totalPendentes  = contarDenuncias($conexao, array('incluir_ocultas' => true, 'status' => array(STATUS_PENDENTE)));
$totalAnalise    = contarDenuncias($conexao, array('incluir_ocultas' => true, 'status' => array(STATUS_EM_ANALISE)));
$totalResolvidas = contarDenuncias($conexao, array('incluir_ocultas' => true, 'status' => array(STATUS_RESOLVIDA)));

// ------------------------------------------------------------
// Gráfico por mês: de janeiro a dezembro do ano atual
// ------------------------------------------------------------
$ano = date('Y');
$totaisMes     = contarDenunciasPorMes($conexao, $ano, false);
$resolvidasMes = contarDenunciasPorMes($conexao, $ano, true);
$nomesMeses = array('', 'Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun', 'Jul', 'Ago', 'Set', 'Out', 'Nov', 'Dez');

$grafico = array();
$maiorTotal = 1; // usado para calcular a altura das barras (evita divisão por zero)
for ($mes = 1; $mes <= 12; $mes++) {
    // Meses sem nenhuma denúncia ficam com zero
    $total = 0;
    if (isset($totaisMes[$mes])) {
        $total = $totaisMes[$mes];
    }
    $resolvidas = 0;
    if (isset($resolvidasMes[$mes])) {
        $resolvidas = $resolvidasMes[$mes];
    }

    if ($total > $maiorTotal) {
        $maiorTotal = $total;
    }
    $grafico[] = array(
        'nome'       => $nomesMeses[$mes],
        'total'      => $total,
        'resolvidas' => $resolvidas
    );
}

// ------------------------------------------------------------
// Barras por categoria
// ------------------------------------------------------------
$porCategoria = contarDenunciasPorCategoria($conexao);
$coresCategoria = array('var(--primary)', 'var(--warning)', '#06B6D4', 'var(--success)', 'var(--danger)', 'var(--gray-500)');

// ------------------------------------------------------------
// Denúncias mais recentes (inclui as removidas)
// ------------------------------------------------------------
$recentes = listarDenuncias($conexao, array('incluir_ocultas' => true), 'recentes', 5, 0);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Admin — Cidade Ativa</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="css/style.css?v=2">
</head>
<body>

  <div class="admin-wrapper">

    <!-- ── Sidebar ──────────────────────────────────────── -->
    <?php include 'partials/admin-sidebar.php'; ?>

    <!-- ── Conteúdo ──────────────────────────────────────── -->
    <main class="admin-content">

      <!-- Header -->
      <div class="admin-header">
        <div>
          <h1>Dashboard</h1>
          <p style="color:var(--text-muted); font-size:.875rem;">Visão geral do sistema &bull; Atualizado em <?php echo formatarData(date('Y-m-d')); ?></p>
        </div>
        <a href="admin-denuncias.php" class="btn-ca btn-primary btn-sm">
          <i class="bi bi-eye"></i> Ver denúncias
        </a>
      </div>

      <?php include 'partials/mensagem.php'; ?>

      <?php if ($totalPendentes > 0) { ?>
        <!-- Destaque: denúncias novas esperando a aprovação do administrador -->
        <div class="alert-ca alert-warning" style="justify-content:space-between; flex-wrap:wrap;">
          <span><i class="bi bi-hourglass-split"></i> <strong><?php echo $totalPendentes; ?></strong> denúncia(s) aguardando aprovação. Elas só ficam públicas depois de aprovadas.</span>
          <a href="admin-denuncias.php?status=<?php echo STATUS_PENDENTE; ?>" class="btn-ca btn-primary btn-sm">Ver e aprovar</a>
        </div>
      <?php } ?>

      <!-- Stat cards -->
      <div class="stats-grid fade-in">
        <div class="stat-card">
          <div class="stat-icon stat-icon-blue"><i class="bi bi-clipboard-data-fill"></i></div>
          <div class="num"><?php echo $totalGeral; ?></div>
          <div class="label">Total de denúncias</div>
        </div>
        <!-- Clicar neste cartão abre a lista das que aguardam aprovação -->
        <a href="admin-denuncias.php?status=<?php echo STATUS_PENDENTE; ?>" class="stat-card" style="text-decoration:none; color:inherit;">
          <div class="stat-icon stat-icon-yellow"><i class="bi bi-hourglass-split"></i></div>
          <div class="num"><?php echo $totalPendentes; ?></div>
          <div class="label">Aguardando aprovação</div>
        </a>
        <div class="stat-card">
          <div class="stat-icon stat-icon-sky"><i class="bi bi-arrow-repeat"></i></div>
          <div class="num"><?php echo $totalAnalise; ?></div>
          <div class="label">Em análise</div>
        </div>
        <div class="stat-card">
          <div class="stat-icon stat-icon-green"><i class="bi bi-check2-circle"></i></div>
          <div class="num"><?php echo $totalResolvidas; ?></div>
          <div class="label">Resolvidas</div>
        </div>
      </div>

      <!-- Gráfico CSS puro: denúncias por mês ──────────── -->
      <div class="chart-card fade-in">
        <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:1.5rem; flex-wrap:wrap; gap:.5rem;">
          <h3 class="chart-title" style="margin:0;">Denúncias por mês</h3>
          <div style="display:flex; gap:1rem; font-size:.78rem; color:var(--text-muted);">
            <span style="display:flex; align-items:center; gap:.3rem;"><span style="width:10px; height:10px; background:var(--primary); border-radius:2px; display:inline-block;"></span>Total</span>
            <span style="display:flex; align-items:center; gap:.3rem;"><span style="width:10px; height:10px; background:var(--success); border-radius:2px; display:inline-block;"></span>Resolvidas</span>
          </div>
        </div>

        <div class="chart-bars">
          <?php foreach ($grafico as $mes) {
              // Altura de cada barra em % (a maior barra do gráfico = 100%)
              $alturaTotal      = round($mes['total'] / $maiorTotal * 100);
              $alturaResolvidas = round($mes['resolvidas'] / $maiorTotal * 100);
          ?>
          <div class="chart-bar-col">
            <div style="display:flex; gap:3px; width:100%; align-items:flex-end; height:100%;">
              <div class="chart-bar bar-blue" style="flex:1; height:<?php echo $alturaTotal; ?>%;" title="<?php echo $mes['total']; ?> denúncia(s)"></div>
              <div class="chart-bar bar-green" style="flex:1; height:<?php echo $alturaResolvidas; ?>%;" title="<?php echo $mes['resolvidas']; ?> resolvida(s)"></div>
            </div>
          </div>
          <?php } ?>
        </div>

        <!-- Labels dos meses -->
        <div style="display:flex; gap:1.25rem; margin-top:.75rem;">
          <?php foreach ($grafico as $mes) { ?>
            <div class="chart-label" style="flex:1;"><?php echo $mes['nome']; ?></div>
          <?php } ?>
        </div>
      </div>

      <!-- Gráfico de barras horizontais: por categoria -->
      <div class="chart-card fade-in">
        <h3 class="chart-title">Denúncias por categoria</h3>

        <div style="display:flex; flex-direction:column; gap:1rem;">

          <?php foreach ($porCategoria as $indice => $categoria) {
              // Porcentagem em relação ao total (cuidado com divisão por zero)
              $porcentagem = 0;
              if ($totalGeral > 0) {
                  $porcentagem = round($categoria['total'] / $totalGeral * 100);
              }
              // Cada categoria usa uma cor da lista (volta ao início se acabar)
              $cor = $coresCategoria[$indice % count($coresCategoria)];
          ?>
          <div>
            <div style="display:flex; justify-content:space-between; font-size:.85rem; margin-bottom:.4rem;">
              <span style="font-weight:600;"><i class="bi <?php echo e($categoria['icone']); ?>"></i> <?php echo e($categoria['nome']); ?></span>
              <span style="color:var(--text-muted);"><?php echo $categoria['total']; ?> &nbsp;(<?php echo $porcentagem; ?>%)</span>
            </div>
            <div style="height:10px; background:var(--gray-100); border-radius:99px; overflow:hidden;">
              <div style="height:100%; width:<?php echo $porcentagem; ?>%; background:<?php echo $cor; ?>; border-radius:99px;"></div>
            </div>
          </div>
          <?php } ?>

        </div>
      </div>

      <!-- Denúncias recentes -->
      <div class="table-card fade-in">
        <div style="padding:1.25rem 1.5rem; display:flex; align-items:center; justify-content:space-between; border-bottom:1px solid var(--gray-100);">
          <h3 style="font-size:.95rem; font-weight:700;">Denúncias recentes</h3>
          <a href="admin-denuncias.php" class="btn-ca btn-outline btn-sm">Ver todas</a>
        </div>
        <table class="table-ca">
          <thead>
            <tr>
              <th>ID</th>
              <th>Título</th>
              <th>Categoria</th>
              <th>Status</th>
              <th>Data</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($recentes as $denuncia) { ?>
            <tr>
              <td style="color:var(--text-muted); font-size:.82rem;">#<?php echo str_pad($denuncia['id'], 4, '0', STR_PAD_LEFT); ?></td>
              <td style="font-weight:600;"><a href="denuncia.php?id=<?php echo $denuncia['id']; ?>" style="color:inherit;"><?php echo e($denuncia['titulo']); ?></a></td>
              <td><span class="badge-ca badge-categoria"><?php echo e($denuncia['categoria_nome']); ?></span></td>
              <td><span class="badge-ca <?php echo classeStatus($denuncia['status_id']); ?>"><?php echo e($denuncia['status_nome']); ?></span></td>
              <td style="color:var(--text-muted); font-size:.85rem;"><?php echo formatarData($denuncia['data_criacao']); ?></td>
            </tr>
            <?php } ?>
          </tbody>
        </table>
      </div>

    </main>
  </div><!-- /admin-wrapper -->

</body>
</html>
