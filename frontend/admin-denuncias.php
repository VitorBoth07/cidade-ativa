<?php
// Configurações, sessão e funções auxiliares
require_once '../backend/config/config.php';
require_once '../backend/includes/funcoes.php';

// Usado no menu para destacar a página atual
$paginaAtual = 'admin-denuncias';

// Página restrita: só o administrador pode acessar
exigirAdmin();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Gerenciar Denúncias — Cidade Ativa</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="css/style.css">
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
          <p style="color:var(--text-muted); font-size:.875rem;">1.248 denúncias registradas no sistema</p>
        </div>
      </div>

      <?php include 'partials/mensagem.php'; ?>

      <!-- Filtros rápidos + busca -->
      <div style="background:var(--white); border-radius:var(--radius-lg); padding:1.25rem 1.5rem; border:1px solid var(--gray-200); box-shadow:var(--shadow-sm); margin-bottom:1.5rem; display:flex; flex-wrap:wrap; gap:1rem; align-items:center;">

        <div style="position:relative; flex:1; min-width:200px;">
          <i class="bi bi-search" style="position:absolute; left:.85rem; top:50%; transform:translateY(-50%); color:var(--gray-400); font-size:.85rem;"></i>
          <input type="text" class="form-control-ca" placeholder="Buscar por título, bairro, ID..." style="padding-left:2.3rem; font-size:.875rem;">
        </div>

        <select class="form-control-ca" style="width:auto; font-size:.875rem;">
          <option value="">Todas as categorias</option>
          <option>Via Pública</option>
          <option>Iluminação</option>
          <option>Saneamento</option>
          <option>Meio Ambiente</option>
        </select>

        <select class="form-control-ca" style="width:auto; font-size:.875rem;">
          <option value="">Todos os status</option>
          <option>Pendente</option>
          <option>Em análise</option>
          <option>Resolvido</option>
        </select>

        <button class="btn-ca btn-ghost btn-sm">
          <i class="bi bi-x-circle"></i> Limpar
        </button>
      </div>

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

              <!-- Linha 1 -->
              <tr>
                <td style="color:var(--text-muted); font-size:.8rem; font-weight:600;">#0042</td>
                <td style="font-weight:600; max-width:180px;">Buraco na Rua das Acácias</td>
                <td><span class="badge-ca badge-categoria" style="font-size:.75rem;">Via Pública</span></td>
                <td style="font-size:.875rem;">Centro</td>
                <td>
                  <select class="status-select" onchange="updateBadge(this)">
                    <option value="pendente" selected>⏳ Pendente</option>
                    <option value="analise">🔵 Em análise</option>
                    <option value="resolvido">✅ Resolvido</option>
                  </select>
                </td>
                <td style="color:var(--text-muted); font-size:.82rem;">10 jun. 2026</td>
                <td>
                  <div class="table-actions">
                    <a href="denuncia.php" class="btn-ca btn-outline btn-sm" title="Visualizar">
                      <i class="bi bi-eye"></i>
                    </a>
                    <button class="btn-ca btn-danger btn-sm" title="Excluir" onclick="if(confirm('Excluir esta denúncia?')) this.closest('tr').remove()">
                      <i class="bi bi-trash"></i>
                    </button>
                  </div>
                </td>
              </tr>

              <!-- Linha 2 -->
              <tr>
                <td style="color:var(--text-muted); font-size:.8rem; font-weight:600;">#0041</td>
                <td style="font-weight:600; max-width:180px;">Postes apagados na Av. Brasil</td>
                <td><span class="badge-ca badge-categoria" style="font-size:.75rem;">Iluminação</span></td>
                <td style="font-size:.875rem;">Vila Nova</td>
                <td>
                  <select class="status-select">
                    <option value="pendente">⏳ Pendente</option>
                    <option value="analise" selected>🔵 Em análise</option>
                    <option value="resolvido">✅ Resolvido</option>
                  </select>
                </td>
                <td style="color:var(--text-muted); font-size:.82rem;">8 jun. 2026</td>
                <td>
                  <div class="table-actions">
                    <a href="denuncia.php" class="btn-ca btn-outline btn-sm"><i class="bi bi-eye"></i></a>
                    <button class="btn-ca btn-danger btn-sm" onclick="if(confirm('Excluir?')) this.closest('tr').remove()"><i class="bi bi-trash"></i></button>
                  </div>
                </td>
              </tr>

              <!-- Linha 3 -->
              <tr>
                <td style="color:var(--text-muted); font-size:.8rem; font-weight:600;">#0040</td>
                <td style="font-weight:600; max-width:180px;">Vazamento de água há duas semanas</td>
                <td><span class="badge-ca badge-categoria" style="font-size:.75rem;">Saneamento</span></td>
                <td style="font-size:.875rem;">Jardim América</td>
                <td>
                  <select class="status-select">
                    <option value="pendente">⏳ Pendente</option>
                    <option value="analise">🔵 Em análise</option>
                    <option value="resolvido" selected>✅ Resolvido</option>
                  </select>
                </td>
                <td style="color:var(--text-muted); font-size:.82rem;">2 jun. 2026</td>
                <td>
                  <div class="table-actions">
                    <a href="denuncia.php" class="btn-ca btn-outline btn-sm"><i class="bi bi-eye"></i></a>
                    <button class="btn-ca btn-danger btn-sm" onclick="if(confirm('Excluir?')) this.closest('tr').remove()"><i class="bi bi-trash"></i></button>
                  </div>
                </td>
              </tr>

              <!-- Linha 4 -->
              <tr>
                <td style="color:var(--text-muted); font-size:.8rem; font-weight:600;">#0039</td>
                <td style="font-weight:600; max-width:180px;">Lixo acumulado no parque municipal</td>
                <td><span class="badge-ca badge-categoria" style="font-size:.75rem;">Meio Ambiente</span></td>
                <td style="font-size:.875rem;">Parque Sul</td>
                <td>
                  <select class="status-select">
                    <option value="pendente" selected>⏳ Pendente</option>
                    <option value="analise">🔵 Em análise</option>
                    <option value="resolvido">✅ Resolvido</option>
                  </select>
                </td>
                <td style="color:var(--text-muted); font-size:.82rem;">7 jun. 2026</td>
                <td>
                  <div class="table-actions">
                    <a href="denuncia.php" class="btn-ca btn-outline btn-sm"><i class="bi bi-eye"></i></a>
                    <button class="btn-ca btn-danger btn-sm" onclick="if(confirm('Excluir?')) this.closest('tr').remove()"><i class="bi bi-trash"></i></button>
                  </div>
                </td>
              </tr>

              <!-- Linha 5 -->
              <tr>
                <td style="color:var(--text-muted); font-size:.8rem; font-weight:600;">#0038</td>
                <td style="font-weight:600; max-width:180px;">Calçada irregular na Rua Tiradentes</td>
                <td><span class="badge-ca badge-categoria" style="font-size:.75rem;">Via Pública</span></td>
                <td style="font-size:.875rem;">Santa Luzia</td>
                <td>
                  <select class="status-select">
                    <option value="pendente">⏳ Pendente</option>
                    <option value="analise" selected>🔵 Em análise</option>
                    <option value="resolvido">✅ Resolvido</option>
                  </select>
                </td>
                <td style="color:var(--text-muted); font-size:.82rem;">5 jun. 2026</td>
                <td>
                  <div class="table-actions">
                    <a href="denuncia.php" class="btn-ca btn-outline btn-sm"><i class="bi bi-eye"></i></a>
                    <button class="btn-ca btn-danger btn-sm" onclick="if(confirm('Excluir?')) this.closest('tr').remove()"><i class="bi bi-trash"></i></button>
                  </div>
                </td>
              </tr>

            </tbody>
          </table>
        </div><!-- /overflow -->

        <!-- Paginação -->
        <div style="padding:1rem 1.5rem; display:flex; align-items:center; justify-content:space-between; border-top:1px solid var(--gray-100); flex-wrap:wrap; gap:.5rem;">
          <span style="font-size:.82rem; color:var(--text-muted);">Mostrando 5 de 1.248 denúncias</span>
          <div style="display:flex; gap:.35rem;">
            <button class="btn-ca btn-outline btn-sm" disabled><i class="bi bi-chevron-left"></i></button>
            <button class="btn-ca btn-primary btn-sm">1</button>
            <button class="btn-ca btn-ghost btn-sm">2</button>
            <button class="btn-ca btn-ghost btn-sm">3</button>
            <span style="padding:.35rem .5rem; color:var(--text-muted);">…</span>
            <button class="btn-ca btn-ghost btn-sm">250</button>
            <button class="btn-ca btn-outline btn-sm"><i class="bi bi-chevron-right"></i></button>
          </div>
        </div>

      </div><!-- /table-card -->

    </main>
  </div>

</body>
</html>
