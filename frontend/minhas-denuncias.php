<?php
// Configurações, sessão e funções auxiliares
require_once '../backend/config/config.php';
require_once '../backend/includes/funcoes.php';

// Usado no menu para destacar a página atual
$paginaAtual = 'minhas-denuncias';

// Página restrita: só usuários logados podem acessar
exigirLogin();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Minhas Denúncias — Cidade Ativa</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="css/style.css">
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

    <!-- Cards de resumo rápido -->
    <div class="stats-grid" style="grid-template-columns: repeat(3, 1fr); margin-bottom:2rem;">
      <div class="stat-card">
        <div class="stat-icon stat-icon-blue"><i class="bi bi-clipboard-data"></i></div>
        <div class="num">5</div>
        <div class="label">Total registradas</div>
      </div>
      <div class="stat-card">
        <div class="stat-icon stat-icon-yellow"><i class="bi bi-hourglass-split"></i></div>
        <div class="num">2</div>
        <div class="label">Pendentes</div>
      </div>
      <div class="stat-card">
        <div class="stat-icon stat-icon-green"><i class="bi bi-check-circle"></i></div>
        <div class="num">2</div>
        <div class="label">Resolvidas</div>
      </div>
    </div>

    <!-- Tabela / cards de denúncias -->
    <div class="table-card fade-in">

      <!-- Header da tabela com busca -->
      <div style="padding:1.25rem 1.5rem; display:flex; align-items:center; justify-content:space-between; gap:1rem; flex-wrap:wrap; border-bottom:1px solid var(--gray-100);">
        <h3 style="font-size:.95rem; font-weight:700;">Suas denúncias</h3>
        <div style="position:relative;">
          <i class="bi bi-search" style="position:absolute; left:.8rem; top:50%; transform:translateY(-50%); color:var(--gray-400); font-size:.85rem;"></i>
          <input type="text" class="form-control-ca" placeholder="Buscar denúncias..." style="padding-left:2.3rem; font-size:.85rem; width:220px;">
        </div>
      </div>

      <!-- Desktop: tabela -->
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
            <tr>
              <td style="font-weight:600; max-width:200px;">Buraco profundo na Rua das Acácias</td>
              <td><span class="badge-ca badge-categoria"><i class="bi bi-cone-striped"></i> Via Pública</span></td>
              <td>Centro</td>
              <td><span class="badge-ca badge-pendente">Pendente</span></td>
              <td style="color:var(--text-muted); font-size:.85rem;">10 jun. 2026</td>
              <td>
                <a href="denuncia.php" class="btn-ca btn-outline btn-sm">
                  <i class="bi bi-eye"></i> Visualizar
                </a>
              </td>
            </tr>
            <tr>
              <td style="font-weight:600; max-width:200px;">Postes apagados na Av. Brasil</td>
              <td><span class="badge-ca badge-categoria"><i class="bi bi-lightbulb"></i> Iluminação</span></td>
              <td>Vila Nova</td>
              <td><span class="badge-ca badge-analise">Em análise</span></td>
              <td style="color:var(--text-muted); font-size:.85rem;">8 jun. 2026</td>
              <td>
                <a href="denuncia.php" class="btn-ca btn-outline btn-sm">
                  <i class="bi bi-eye"></i> Visualizar
                </a>
              </td>
            </tr>
            <tr>
              <td style="font-weight:600; max-width:200px;">Vazamento de água há duas semanas</td>
              <td><span class="badge-ca badge-categoria"><i class="bi bi-droplet"></i> Saneamento</span></td>
              <td>Jardim América</td>
              <td><span class="badge-ca badge-resolvido">Resolvido</span></td>
              <td style="color:var(--text-muted); font-size:.85rem;">2 jun. 2026</td>
              <td>
                <a href="denuncia.php" class="btn-ca btn-outline btn-sm">
                  <i class="bi bi-eye"></i> Visualizar
                </a>
              </td>
            </tr>
            <tr>
              <td style="font-weight:600; max-width:200px;">Lixo acumulado no parque municipal</td>
              <td><span class="badge-ca badge-categoria"><i class="bi bi-tree"></i> Meio Ambiente</span></td>
              <td>Parque Sul</td>
              <td><span class="badge-ca badge-pendente">Pendente</span></td>
              <td style="color:var(--text-muted); font-size:.85rem;">7 jun. 2026</td>
              <td>
                <a href="denuncia.php" class="btn-ca btn-outline btn-sm">
                  <i class="bi bi-eye"></i> Visualizar
                </a>
              </td>
            </tr>
            <tr>
              <td style="font-weight:600; max-width:200px;">Calçada irregular na Rua Tiradentes</td>
              <td><span class="badge-ca badge-categoria"><i class="bi bi-cone-striped"></i> Via Pública</span></td>
              <td>Santa Luzia</td>
              <td><span class="badge-ca badge-resolvido">Resolvido</span></td>
              <td style="color:var(--text-muted); font-size:.85rem;">5 jun. 2026</td>
              <td>
                <a href="denuncia.php" class="btn-ca btn-outline btn-sm">
                  <i class="bi bi-eye"></i> Visualizar
                </a>
              </td>
            </tr>
          </tbody>
        </table>
      </div><!-- /overflow -->

    </div><!-- /table-card -->
  </div><!-- /page-wrapper -->

  <?php include 'partials/footer.php'; ?>

</body>
</html>
