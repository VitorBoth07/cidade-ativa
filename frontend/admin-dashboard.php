<?php
// Configurações, sessão e funções auxiliares
require_once '../backend/config/config.php';
require_once '../backend/includes/funcoes.php';

// Usado no menu para destacar a página atual
$paginaAtual = 'admin-dashboard';

// Página restrita: só o administrador pode acessar
exigirAdmin();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Admin — Cidade Ativa</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="css/style.css">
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
          <p style="color:var(--text-muted); font-size:.875rem;">Visão geral do sistema &bull; Atualizado em 12 jun. 2026</p>
        </div>
        <a href="admin-denuncias.php" class="btn-ca btn-primary btn-sm">
          <i class="bi bi-eye"></i> Ver denúncias
        </a>
      </div>

      <?php include 'partials/mensagem.php'; ?>

      <!-- Stat cards -->
      <div class="stats-grid fade-in">
        <div class="stat-card">
          <div class="stat-icon stat-icon-blue"><i class="bi bi-clipboard-data-fill"></i></div>
          <div class="num">1.248</div>
          <div class="label">Total de denúncias</div>
        </div>
        <div class="stat-card">
          <div class="stat-icon stat-icon-yellow"><i class="bi bi-hourglass-split"></i></div>
          <div class="num">817</div>
          <div class="label">Pendentes</div>
        </div>
        <div class="stat-card">
          <div class="stat-icon stat-icon-sky"><i class="bi bi-arrow-repeat"></i></div>
          <div class="num">89</div>
          <div class="label">Em análise</div>
        </div>
        <div class="stat-card">
          <div class="stat-icon stat-icon-green"><i class="bi bi-check2-circle"></i></div>
          <div class="num">342</div>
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
          <!-- Jan -->
          <div class="chart-bar-col">
            <div style="display:flex; gap:3px; width:100%; align-items:flex-end; height:100%;">
              <div class="chart-bar bar-blue" style="flex:1; height:60%;"></div>
              <div class="chart-bar bar-green" style="flex:1; height:22%;"></div>
            </div>
          </div>
          <!-- Fev -->
          <div class="chart-bar-col">
            <div style="display:flex; gap:3px; width:100%; align-items:flex-end; height:100%;">
              <div class="chart-bar bar-blue" style="flex:1; height:75%;"></div>
              <div class="chart-bar bar-green" style="flex:1; height:30%;"></div>
            </div>
          </div>
          <!-- Mar -->
          <div class="chart-bar-col">
            <div style="display:flex; gap:3px; width:100%; align-items:flex-end; height:100%;">
              <div class="chart-bar bar-blue" style="flex:1; height:85%;"></div>
              <div class="chart-bar bar-green" style="flex:1; height:40%;"></div>
            </div>
          </div>
          <!-- Abr -->
          <div class="chart-bar-col">
            <div style="display:flex; gap:3px; width:100%; align-items:flex-end; height:100%;">
              <div class="chart-bar bar-blue" style="flex:1; height:70%;"></div>
              <div class="chart-bar bar-green" style="flex:1; height:35%;"></div>
            </div>
          </div>
          <!-- Mai -->
          <div class="chart-bar-col">
            <div style="display:flex; gap:3px; width:100%; align-items:flex-end; height:100%;">
              <div class="chart-bar bar-blue" style="flex:1; height:90%;"></div>
              <div class="chart-bar bar-green" style="flex:1; height:50%;"></div>
            </div>
          </div>
          <!-- Jun -->
          <div class="chart-bar-col">
            <div style="display:flex; gap:3px; width:100%; align-items:flex-end; height:100%;">
              <div class="chart-bar bar-blue" style="flex:1; height:100%;"></div>
              <div class="chart-bar bar-green" style="flex:1; height:27%;"></div>
            </div>
          </div>
        </div>

        <!-- Labels dos meses -->
        <div style="display:flex; gap:1.25rem; margin-top:.75rem;">
          <div class="chart-label" style="flex:1;">Jan</div>
          <div class="chart-label" style="flex:1;">Fev</div>
          <div class="chart-label" style="flex:1;">Mar</div>
          <div class="chart-label" style="flex:1;">Abr</div>
          <div class="chart-label" style="flex:1;">Mai</div>
          <div class="chart-label" style="flex:1;">Jun</div>
        </div>
      </div>

      <!-- Gráfico de barras horizontais: por categoria -->
      <div class="chart-card fade-in">
        <h3 class="chart-title">Denúncias por categoria</h3>

        <div style="display:flex; flex-direction:column; gap:1rem;">

          <!-- Via Pública -->
          <div>
            <div style="display:flex; justify-content:space-between; font-size:.85rem; margin-bottom:.4rem;">
              <span style="font-weight:600;"><i class="bi bi-cone-striped"></i> Via Pública</span>
              <span style="color:var(--text-muted);">512 &nbsp;(41%)</span>
            </div>
            <div style="height:10px; background:var(--gray-100); border-radius:99px; overflow:hidden;">
              <div style="height:100%; width:41%; background:var(--primary); border-radius:99px;"></div>
            </div>
          </div>

          <!-- Iluminação -->
          <div>
            <div style="display:flex; justify-content:space-between; font-size:.85rem; margin-bottom:.4rem;">
              <span style="font-weight:600;"><i class="bi bi-lightbulb"></i> Iluminação</span>
              <span style="color:var(--text-muted);">324 &nbsp;(26%)</span>
            </div>
            <div style="height:10px; background:var(--gray-100); border-radius:99px; overflow:hidden;">
              <div style="height:100%; width:26%; background:var(--warning); border-radius:99px;"></div>
            </div>
          </div>

          <!-- Saneamento -->
          <div>
            <div style="display:flex; justify-content:space-between; font-size:.85rem; margin-bottom:.4rem;">
              <span style="font-weight:600;"><i class="bi bi-droplet"></i> Saneamento</span>
              <span style="color:var(--text-muted);">262 &nbsp;(21%)</span>
            </div>
            <div style="height:10px; background:var(--gray-100); border-radius:99px; overflow:hidden;">
              <div style="height:100%; width:21%; background:#06B6D4; border-radius:99px;"></div>
            </div>
          </div>

          <!-- Meio Ambiente -->
          <div>
            <div style="display:flex; justify-content:space-between; font-size:.85rem; margin-bottom:.4rem;">
              <span style="font-weight:600;"><i class="bi bi-tree"></i> Meio Ambiente</span>
              <span style="color:var(--text-muted);">150 &nbsp;(12%)</span>
            </div>
            <div style="height:10px; background:var(--gray-100); border-radius:99px; overflow:hidden;">
              <div style="height:100%; width:12%; background:var(--success); border-radius:99px;"></div>
            </div>
          </div>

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
            <tr>
              <td style="color:var(--text-muted); font-size:.82rem;">#2026-0042</td>
              <td style="font-weight:600;">Buraco na Rua das Acácias</td>
              <td><span class="badge-ca badge-categoria">Via Pública</span></td>
              <td><span class="badge-ca badge-pendente">Pendente</span></td>
              <td style="color:var(--text-muted); font-size:.85rem;">10 jun. 2026</td>
            </tr>
            <tr>
              <td style="color:var(--text-muted); font-size:.82rem;">#2026-0041</td>
              <td style="font-weight:600;">Postes apagados na Av. Brasil</td>
              <td><span class="badge-ca badge-categoria">Iluminação</span></td>
              <td><span class="badge-ca badge-analise">Em análise</span></td>
              <td style="color:var(--text-muted); font-size:.85rem;">8 jun. 2026</td>
            </tr>
            <tr>
              <td style="color:var(--text-muted); font-size:.82rem;">#2026-0040</td>
              <td style="font-weight:600;">Lixo no parque municipal</td>
              <td><span class="badge-ca badge-categoria">Meio Ambiente</span></td>
              <td><span class="badge-ca badge-pendente">Pendente</span></td>
              <td style="color:var(--text-muted); font-size:.85rem;">7 jun. 2026</td>
            </tr>
          </tbody>
        </table>
      </div>

    </main>
  </div><!-- /admin-wrapper -->

</body>
</html>
