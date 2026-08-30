<?php
// Configurações, sessão e funções auxiliares
require_once '../backend/config/config.php';
require_once '../backend/includes/funcoes.php';

// Usado no menu para destacar a página atual
$paginaAtual = 'index';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Cidade Ativa — Denúncias Urbanas</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="css/style.css">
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
        <div class="hero-stat"><div class="num">1.248</div><div class="label">Denúncias</div></div>
        <div class="hero-stat"><div class="num">342</div><div class="label">Resolvidas</div></div>
        <div class="hero-stat"><div class="num">89</div><div class="label">Em análise</div></div>
      </div>
    </div>
  </section>

  <!-- ── Conteúdo principal ──────────────────────────────── -->
  <div class="layout-main" id="denuncias">

    <!-- Sidebar de filtros -->
    <aside class="sidebar">
      <div class="filter-card">
        <h3><i class="bi bi-funnel"></i> &nbsp;Filtros</h3>

        <!-- Filtro por categoria -->
        <div class="filter-group">
          <p style="font-size:.85rem; font-weight:600; margin-bottom:.6rem; color:var(--text);">Categoria</p>

          <label class="filter-item">
            <input type="checkbox" checked>
            <i class="bi bi-cone-striped" style="color:var(--warning);"></i> Via Pública
          </label>
          <label class="filter-item">
            <input type="checkbox">
            <i class="bi bi-lightbulb" style="color:#EAB308;"></i> Iluminação
          </label>
          <label class="filter-item">
            <input type="checkbox">
            <i class="bi bi-droplet" style="color:#3B82F6;"></i> Saneamento
          </label>
          <label class="filter-item">
            <input type="checkbox">
            <i class="bi bi-tree" style="color:var(--success);"></i> Meio Ambiente
          </label>
        </div>

        <div class="divider"></div>

        <!-- Filtro por status -->
        <div class="filter-group">
          <p style="font-size:.85rem; font-weight:600; margin-bottom:.6rem; color:var(--text);">Status</p>

          <label class="filter-item active">
            <input type="checkbox" checked>
            <span class="badge-ca badge-pendente" style="font-size:.7rem;">Pendente</span>
          </label>
          <label class="filter-item">
            <input type="checkbox">
            <span class="badge-ca badge-analise" style="font-size:.7rem;">Em análise</span>
          </label>
          <label class="filter-item">
            <input type="checkbox">
            <span class="badge-ca badge-resolvido" style="font-size:.7rem;">Resolvido</span>
          </label>
        </div>

        <div class="divider"></div>

        <button class="btn-ca btn-outline btn-full btn-sm">
          <i class="bi bi-x-circle"></i> Limpar filtros
        </button>
      </div>
    </aside>

    <!-- Grid de denúncias -->
    <main>
      <?php include 'partials/mensagem.php'; ?>

      <div class="section-header">
        <h2>Denúncias recentes <span style="font-size:.85rem; font-weight:400; color:var(--text-muted);">(1.248 resultados)</span></h2>
        <select class="form-control-ca" style="width:auto; font-size:.85rem; padding:.4rem .85rem;">
          <option>Mais recentes</option>
          <option>Mais antigas</option>
          <option>Por status</option>
        </select>
      </div>

      <div class="denuncias-grid fade-in">

        <!-- Card 1 -->
        <a href="denuncia.php" style="text-decoration:none; color:inherit;">
          <div class="card-ca">
            <div class="card-img-placeholder"><i class="bi bi-cone-striped"></i></div>
            <div class="card-body">
              <div class="card-meta">
                <span class="badge-ca badge-categoria"><i class="bi bi-cone-striped"></i> Via Pública</span>
                <span class="badge-ca badge-pendente">Pendente</span>
              </div>
              <h3 class="card-title">Buraco profundo na Rua das Acácias prejudica motoristas</h3>
              <div class="card-info">
                <span><i class="bi bi-geo-alt"></i> Centro</span>
                <span><i class="bi bi-calendar3"></i> 10 jun. 2026</span>
              </div>
            </div>
          </div>
        </a>

        <!-- Card 2 -->
        <a href="denuncia.php" style="text-decoration:none; color:inherit;">
          <div class="card-ca">
            <div class="card-img-placeholder"><i class="bi bi-lightbulb-off"></i></div>
            <div class="card-body">
              <div class="card-meta">
                <span class="badge-ca badge-categoria"><i class="bi bi-lightbulb"></i> Iluminação</span>
                <span class="badge-ca badge-analise">Em análise</span>
              </div>
              <h3 class="card-title">Postes apagados na Av. Brasil deixam rua perigosa à noite</h3>
              <div class="card-info">
                <span><i class="bi bi-geo-alt"></i> Vila Nova</span>
                <span><i class="bi bi-calendar3"></i> 8 jun. 2026</span>
              </div>
            </div>
          </div>
        </a>

        <!-- Card 3 -->
        <a href="denuncia.php" style="text-decoration:none; color:inherit;">
          <div class="card-ca">
            <div class="card-img-placeholder"><i class="bi bi-droplet"></i></div>
            <div class="card-body">
              <div class="card-meta">
                <span class="badge-ca badge-categoria"><i class="bi bi-droplet"></i> Saneamento</span>
                <span class="badge-ca badge-resolvido">Resolvido</span>
              </div>
              <h3 class="card-title">Vazamento de água há duas semanas sem reparo</h3>
              <div class="card-info">
                <span><i class="bi bi-geo-alt"></i> Jardim América</span>
                <span><i class="bi bi-calendar3"></i> 2 jun. 2026</span>
              </div>
            </div>
          </div>
        </a>

        <!-- Card 4 -->
        <a href="denuncia.php" style="text-decoration:none; color:inherit;">
          <div class="card-ca">
            <div class="card-img-placeholder"><i class="bi bi-tree"></i></div>
            <div class="card-body">
              <div class="card-meta">
                <span class="badge-ca badge-categoria"><i class="bi bi-tree"></i> Meio Ambiente</span>
                <span class="badge-ca badge-pendente">Pendente</span>
              </div>
              <h3 class="card-title">Lixo acumulado no parque municipal há mais de uma semana</h3>
              <div class="card-info">
                <span><i class="bi bi-geo-alt"></i> Parque Sul</span>
                <span><i class="bi bi-calendar3"></i> 7 jun. 2026</span>
              </div>
            </div>
          </div>
        </a>

        <!-- Card 5 -->
        <a href="denuncia.php" style="text-decoration:none; color:inherit;">
          <div class="card-ca">
            <div class="card-img-placeholder"><i class="bi bi-cone-striped"></i></div>
            <div class="card-body">
              <div class="card-meta">
                <span class="badge-ca badge-categoria"><i class="bi bi-cone-striped"></i> Via Pública</span>
                <span class="badge-ca badge-analise">Em análise</span>
              </div>
              <h3 class="card-title">Calçada irregular causa quedas na Rua Tiradentes</h3>
              <div class="card-info">
                <span><i class="bi bi-geo-alt"></i> Santa Luzia</span>
                <span><i class="bi bi-calendar3"></i> 5 jun. 2026</span>
              </div>
            </div>
          </div>
        </a>

        <!-- Card 6 -->
        <a href="denuncia.php" style="text-decoration:none; color:inherit;">
          <div class="card-ca">
            <div class="card-img-placeholder"><i class="bi bi-lightbulb-off"></i></div>
            <div class="card-body">
              <div class="card-meta">
                <span class="badge-ca badge-categoria"><i class="bi bi-lightbulb"></i> Iluminação</span>
                <span class="badge-ca badge-resolvido">Resolvido</span>
              </div>
              <h3 class="card-title">Semáforo quebrado causa confusão no cruzamento central</h3>
              <div class="card-info">
                <span><i class="bi bi-geo-alt"></i> Centro</span>
                <span><i class="bi bi-calendar3"></i> 1 jun. 2026</span>
              </div>
            </div>
          </div>
        </a>

      </div><!-- /grid -->

      <!-- Paginação -->
      <div style="display:flex; justify-content:center; gap:.5rem; margin-top:2rem;">
        <button class="btn-ca btn-outline btn-sm" disabled><i class="bi bi-chevron-left"></i></button>
        <button class="btn-ca btn-primary btn-sm">1</button>
        <button class="btn-ca btn-ghost btn-sm">2</button>
        <button class="btn-ca btn-ghost btn-sm">3</button>
        <button class="btn-ca btn-outline btn-sm"><i class="bi bi-chevron-right"></i></button>
      </div>

    </main>
  </div><!-- /layout-main -->

  <!-- ── Footer ─────────────────────────────────────────── -->
  <?php include 'partials/footer.php'; ?>


</body>
</html>
