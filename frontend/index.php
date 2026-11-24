<?php
// Configurações, sessão e funções auxiliares
require_once '../backend/config/config.php';
require_once '../backend/config/Database.php';
require_once '../backend/includes/funcoes.php';
require_once '../backend/models/Denuncia.php';
require_once '../backend/models/Categoria.php';
require_once '../backend/models/Imagem.php';

// Usado no menu para destacar a página atual
$paginaAtual = 'index';

$conexao = conectar();

// ------------------------------------------------------------
// Filtros escolhidos pelo visitante (chegam pela URL, via GET)
// Ex.: index.php?categoria[]=1&bairro=Centro&ordem=antigas
// ------------------------------------------------------------
// is_array confere se veio uma lista (os checkboxes usam name="categoria[]")
$categoriasMarcadas = array();
if (isset($_GET['categoria']) && is_array($_GET['categoria'])) {
    $categoriasMarcadas = $_GET['categoria'];
}

$statusMarcados = array();
if (isset($_GET['status']) && is_array($_GET['status'])) {
    $statusMarcados = $_GET['status'];
}

$bairroEscolhido = '';
if (isset($_GET['bairro']) && is_string($_GET['bairro'])) {
    $bairroEscolhido = $_GET['bairro'];
}

$ordem = 'recentes';
if (isset($_GET['ordem'])) {
    $ordem = $_GET['ordem'];
}

$filtros = array(
    'categorias' => $categoriasMarcadas,
    'status'     => $statusMarcados,
    'bairro'     => $bairroEscolhido
);

// ------------------------------------------------------------
// Paginação: 9 denúncias por página
// ------------------------------------------------------------
$porPagina = 9;
$pagina = 1;
if (isset($_GET['pagina'])) {
    $pagina = max(1, (int) $_GET['pagina']);
}

$totalResultados = contarDenuncias($conexao, $filtros);
$totalPaginas = max(1, ceil($totalResultados / $porPagina));
$inicio = ($pagina - 1) * $porPagina;

$denuncias = listarDenuncias($conexao, $filtros, $ordem, $porPagina, $inicio);

// Dados para os filtros da barra lateral
$categorias = listarCategorias($conexao);
$listaStatus = listarStatus($conexao);

// Números do topo da página
$totalGeral     = contarDenuncias($conexao, array());
$totalResolvidas = contarDenuncias($conexao, array('status' => array(STATUS_RESOLVIDA)));
$totalAnalise   = contarDenuncias($conexao, array('status' => array(STATUS_EM_ANALISE)));

// Monta o link de uma página mantendo os filtros atuais
function linkPagina($numero)
{
    $parametros = $_GET;
    $parametros['pagina'] = $numero;
    return 'index.php?' . http_build_query($parametros) . '#denuncias';
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Cidade Ativa — Denúncias Urbanas</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="css/style.css?v=2">
</head>
<body>

  <!-- ── Navbar ─────────────────────────────────────────── -->
  <?php include 'partials/navbar.php'; ?>

  <!-- ── Hero ───────────────────────────────────────────── -->
  <section class="hero">
    <div class="hero-content" style="max-width:1280px; margin:0 auto; padding:0 1.5rem;">
      <p style="font-size:.85rem; opacity:.7; font-weight:600; text-transform:uppercase; letter-spacing:.08em; margin-bottom:.75rem;">
        <i class="bi bi-shield-check"></i> &nbsp;Plataforma oficial de participação cidadã
      </p>
      <h1>Ajude a melhorar<br>sua cidade</h1>
      <p>Reporte problemas urbanos e acompanhe a resolução. Sua voz transforma o espaço público.</p>
      <div style="display:flex; gap:1rem; flex-wrap:wrap;">
        <a href="nova-denuncia.php" class="btn-ca btn-lg" style="background:white; color:var(--primary); font-weight:700;">
          <i class="bi bi-plus-circle-fill"></i> Nova Denúncia
        </a>
        <a href="#denuncias" class="btn-ca btn-lg btn-outline" style="border-color:rgba(255,255,255,.5); color:white;">
          <i class="bi bi-search"></i> Ver Denúncias
        </a>
      </div>
      <div class="hero-stats">
        <div class="hero-stat"><div class="num"><?php echo $totalGeral; ?></div><div class="label">Denúncias</div></div>
        <div class="hero-stat"><div class="num"><?php echo $totalResolvidas; ?></div><div class="label">Resolvidas</div></div>
        <div class="hero-stat"><div class="num"><?php echo $totalAnalise; ?></div><div class="label">Em análise</div></div>
      </div>
    </div>
  </section>

  <!-- ── Conteúdo principal ──────────────────────────────── -->
  <div class="layout-main" id="denuncias">

    <!-- Sidebar de filtros (formulário GET: os filtros vão para a URL) -->
    <aside class="sidebar">
      <form id="filtrosForm" method="GET" action="index.php#denuncias" class="filter-card">
        <!-- Mantém a ordenação escolhida ao filtrar -->
        <input type="hidden" name="ordem" value="<?php echo e($ordem); ?>">
        <h3><i class="bi bi-funnel"></i> &nbsp;Filtros</h3>

        <!-- Filtro por categoria -->
        <div class="filter-group">
          <p style="font-size:.85rem; font-weight:600; margin-bottom:.6rem; color:var(--text);">Categoria</p>

          <?php foreach ($categorias as $categoria) { ?>
            <label class="filter-item">
              <input type="checkbox" name="categoria[]" value="<?php echo $categoria['id']; ?>"
                <?php if (in_array($categoria['id'], $categoriasMarcadas)) echo 'checked'; ?>>
              <i class="bi <?php echo e($categoria['icone']); ?>" style="color:var(--primary);"></i> <?php echo e($categoria['nome']); ?>
            </label>
          <?php } ?>
        </div>

        <div class="divider"></div>

        <!-- Filtro por status ("Pendente" e "Removida" não aparecem para o público) -->
        <div class="filter-group">
          <p style="font-size:.85rem; font-weight:600; margin-bottom:.6rem; color:var(--text);">Status</p>

          <?php foreach ($listaStatus as $status) { ?>
            <?php if ($status['id'] == STATUS_PENDENTE || $status['id'] == STATUS_REMOVIDA) continue; ?>
            <label class="filter-item">
              <input type="checkbox" name="status[]" value="<?php echo $status['id']; ?>"
                <?php if (in_array($status['id'], $statusMarcados)) echo 'checked'; ?>>
              <span class="badge-ca <?php echo classeStatus($status['id']); ?>" style="font-size:.7rem;"><?php echo e($status['nome']); ?></span>
            </label>
          <?php } ?>
        </div>

        <div class="divider"></div>

        <!-- Filtro por bairro -->
        <div class="filter-group">
          <p style="font-size:.85rem; font-weight:600; margin-bottom:.6rem; color:var(--text);">Bairro</p>
          <select name="bairro" class="form-control-ca" style="font-size:.85rem; padding:.4rem .85rem;">
            <option value="">Todos os bairros</option>
            <?php foreach ($bairros as $bairro) { ?>
              <option <?php if ($bairro == $bairroEscolhido) echo 'selected'; ?>><?php echo e($bairro); ?></option>
            <?php } ?>
          </select>
        </div>

        <div class="divider"></div>

        <button type="submit" class="btn-ca btn-primary btn-full btn-sm" style="margin-bottom:.5rem;">
          <i class="bi bi-search"></i> Filtrar
        </button>
        <a href="index.php#denuncias" class="btn-ca btn-outline btn-full btn-sm">
          <i class="bi bi-x-circle"></i> Limpar filtros
        </a>
      </form>
    </aside>

    <!-- Grid de denúncias -->
    <main>
      <?php include 'partials/mensagem.php'; ?>

      <div class="section-header">
        <h2>Denúncias recentes <span style="font-size:.85rem; font-weight:400; color:var(--text-muted);">(<?php echo $totalResultados; ?> resultados)</span></h2>
        <!-- Formulário da ordenação: os campos escondidos repetem os filtros
             atuais para eles não se perderem. Ao trocar a opção, envia sozinho. -->
        <form method="GET" action="index.php#denuncias">
          <?php foreach ($categoriasMarcadas as $id) { ?>
            <input type="hidden" name="categoria[]" value="<?php echo (int) $id; ?>">
          <?php } ?>
          <?php foreach ($statusMarcados as $id) { ?>
            <input type="hidden" name="status[]" value="<?php echo (int) $id; ?>">
          <?php } ?>
          <input type="hidden" name="bairro" value="<?php echo e($bairroEscolhido); ?>">

          <select name="ordem" onchange="this.form.submit()" class="form-control-ca" style="width:auto; font-size:.85rem; padding:.4rem .85rem;">
            <option value="recentes" <?php if ($ordem == 'recentes') echo 'selected'; ?>>Mais recentes</option>
            <option value="antigas" <?php if ($ordem == 'antigas') echo 'selected'; ?>>Mais antigas</option>
            <option value="status" <?php if ($ordem == 'status') echo 'selected'; ?>>Por status</option>
          </select>
        </form>
      </div>

      <?php if (count($denuncias) == 0) { ?>
        <!-- Nenhum resultado -->
        <div class="empty-state">
          <i class="bi bi-search"></i>
          <h3>Nenhuma denúncia encontrada</h3>
          <p>Tente mudar ou limpar os filtros.</p>
        </div>
      <?php } ?>

      <div class="denuncias-grid fade-in">

        <?php foreach ($denuncias as $denuncia) { ?>
        <a href="denuncia.php?id=<?php echo $denuncia['id']; ?>" style="text-decoration:none; color:inherit;">
          <div class="card-ca">
            <div class="card-img-placeholder">
              <?php $foto = buscarPrimeiraFoto($conexao, $denuncia['id']); ?>
              <?php if ($foto != '') { ?>
                <img src="<?php echo URL_UPLOADS . e($foto); ?>" alt="Foto da denúncia" style="width:100%; height:100%; object-fit:cover;">
              <?php } else { ?>
                <i class="bi <?php echo e($denuncia['categoria_icone']); ?>"></i>
              <?php } ?>
            </div>
            <div class="card-body">
              <div class="card-meta">
                <span class="badge-ca badge-categoria"><i class="bi <?php echo e($denuncia['categoria_icone']); ?>"></i> <?php echo e($denuncia['categoria_nome']); ?></span>
                <span class="badge-ca <?php echo classeStatus($denuncia['status_id']); ?>"><?php echo e($denuncia['status_nome']); ?></span>
              </div>
              <h3 class="card-title"><?php echo e($denuncia['titulo']); ?></h3>
              <div class="card-info">
                <span><i class="bi bi-geo-alt"></i> <?php echo e($denuncia['bairro']); ?></span>
                <span><i class="bi bi-calendar3"></i> <?php echo formatarData($denuncia['data_criacao']); ?></span>
              </div>
            </div>
          </div>
        </a>
        <?php } ?>

      </div><!-- /grid -->

      <?php if ($totalPaginas > 1) { ?>
      <!-- Paginação -->
      <div style="display:flex; justify-content:center; gap:.5rem; margin-top:2rem;">
        <?php if ($pagina > 1) { ?>
          <a href="<?php echo e(linkPagina($pagina - 1)); ?>" class="btn-ca btn-outline btn-sm"><i class="bi bi-chevron-left"></i></a>
        <?php } ?>

        <?php for ($i = 1; $i <= $totalPaginas; $i++) { ?>
          <a href="<?php echo e(linkPagina($i)); ?>" class="btn-ca btn-sm <?php echo ($i == $pagina) ? 'btn-primary' : 'btn-ghost'; ?>"><?php echo $i; ?></a>
        <?php } ?>

        <?php if ($pagina < $totalPaginas) { ?>
          <a href="<?php echo e(linkPagina($pagina + 1)); ?>" class="btn-ca btn-outline btn-sm"><i class="bi bi-chevron-right"></i></a>
        <?php } ?>
      </div>
      <?php } ?>

    </main>
  </div><!-- /layout-main -->

  <!-- ── Footer ─────────────────────────────────────────── -->
  <?php include 'partials/footer.php'; ?>

</body>
</html>
