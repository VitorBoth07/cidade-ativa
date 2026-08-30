<?php
// Configurações, sessão e funções auxiliares
require_once '../backend/config/config.php';
require_once '../backend/includes/funcoes.php';

// Usado no menu para destacar a página atual
$paginaAtual = 'admin-categorias';

// Página restrita: só o administrador pode acessar
exigirAdmin();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Gerenciar Categorias — Cidade Ativa</title>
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
          <h1>Gerenciar Categorias</h1>
          <p style="color:var(--text-muted); font-size:.875rem;">Categorias usadas para classificar as denúncias</p>
        </div>
      </div>

      <?php include 'partials/mensagem.php'; ?>

      <!-- Layout: formulário + tabela lado a lado -->
      <div style="display:grid; grid-template-columns:320px 1fr; gap:1.5rem; align-items:start;">

        <!-- Formulário de nova categoria -->
        <div class="card-ca" style="padding:1.75rem;">
          <h3 style="font-size:1rem; font-weight:700; margin-bottom:1.25rem; display:flex; align-items:center; gap:.5rem;">
            <i class="bi bi-plus-circle" style="color:var(--primary);"></i>
            <span id="formTitle">Nova categoria</span>
          </h3>

          <form id="categoriaForm" novalidate>
            <input type="hidden" id="editId" value="">

            <div class="form-group">
              <label class="form-label" for="nomeCategoria">Nome da categoria <span style="color:var(--danger);">*</span></label>
              <input type="text" id="nomeCategoria" class="form-control-ca" placeholder="Ex: Trânsito" required>
              <span class="form-error">Informe o nome da categoria.</span>
            </div>

            <div class="form-group">
              <label class="form-label" for="iconeCategoria">Ícone (Bootstrap Icons)</label>
              <input type="text" id="iconeCategoria" class="form-control-ca" placeholder="Ex: bi-car-front">
              <p class="form-hint">Consulte <a href="https://icons.getbootstrap.com" target="_blank">icons.getbootstrap.com</a></p>
            </div>

            <div style="display:flex; gap:.75rem; flex-wrap:wrap;">
              <button type="submit" class="btn-ca btn-primary" id="submitBtn">
                <i class="bi bi-plus-lg"></i> <span id="submitLabel">Adicionar</span>
              </button>
              <button type="button" class="btn-ca btn-ghost btn-sm" id="cancelEdit" style="display:none;" onclick="resetForm()">
                Cancelar
              </button>
            </div>

            <!-- Feedback -->
            <div id="catSuccess" class="alert-ca alert-success" style="display:none; margin-top:1rem;">
              <i class="bi bi-check-circle-fill"></i>
              <span id="catSuccessMsg">Categoria adicionada!</span>
            </div>
          </form>
        </div>

        <!-- Tabela de categorias -->
        <div class="table-card fade-in">
          <div style="padding:1.25rem 1.5rem; border-bottom:1px solid var(--gray-100);">
            <h3 style="font-size:.95rem; font-weight:700;">Categorias cadastradas</h3>
          </div>

          <table class="table-ca" id="tabelaCategorias">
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
              <tr data-id="1" data-nome="Via Pública" data-icone="bi-cone-striped">
                <td style="color:var(--text-muted); font-size:.82rem; font-weight:600;">01</td>
                <td style="font-weight:600;">Via Pública</td>
                <td><code style="font-size:.78rem; background:var(--gray-100); padding:.15rem .4rem; border-radius:4px;">bi-cone-striped</code></td>
                <td><span class="badge-ca badge-categoria">512</span></td>
                <td>
                  <div class="table-actions">
                    <button class="btn-ca btn-outline btn-sm" onclick="editarCategoria(this)" title="Editar">
                      <i class="bi bi-pencil"></i>
                    </button>
                    <button class="btn-ca btn-danger btn-sm" onclick="excluirCategoria(this)" title="Excluir">
                      <i class="bi bi-trash"></i>
                    </button>
                  </div>
                </td>
              </tr>
              <tr data-id="2" data-nome="Iluminação" data-icone="bi-lightbulb">
                <td style="color:var(--text-muted); font-size:.82rem; font-weight:600;">02</td>
                <td style="font-weight:600;">Iluminação</td>
                <td><code style="font-size:.78rem; background:var(--gray-100); padding:.15rem .4rem; border-radius:4px;">bi-lightbulb</code></td>
                <td><span class="badge-ca badge-categoria">324</span></td>
                <td>
                  <div class="table-actions">
                    <button class="btn-ca btn-outline btn-sm" onclick="editarCategoria(this)" title="Editar">
                      <i class="bi bi-pencil"></i>
                    </button>
                    <button class="btn-ca btn-danger btn-sm" onclick="excluirCategoria(this)" title="Excluir">
                      <i class="bi bi-trash"></i>
                    </button>
                  </div>
                </td>
              </tr>
              <tr data-id="3" data-nome="Saneamento" data-icone="bi-droplet">
                <td style="color:var(--text-muted); font-size:.82rem; font-weight:600;">03</td>
                <td style="font-weight:600;">Saneamento</td>
                <td><code style="font-size:.78rem; background:var(--gray-100); padding:.15rem .4rem; border-radius:4px;">bi-droplet</code></td>
                <td><span class="badge-ca badge-categoria">262</span></td>
                <td>
                  <div class="table-actions">
                    <button class="btn-ca btn-outline btn-sm" onclick="editarCategoria(this)" title="Editar">
                      <i class="bi bi-pencil"></i>
                    </button>
                    <button class="btn-ca btn-danger btn-sm" onclick="excluirCategoria(this)" title="Excluir">
                      <i class="bi bi-trash"></i>
                    </button>
                  </div>
                </td>
              </tr>
              <tr data-id="4" data-nome="Meio Ambiente" data-icone="bi-tree">
                <td style="color:var(--text-muted); font-size:.82rem; font-weight:600;">04</td>
                <td style="font-weight:600;">Meio Ambiente</td>
                <td><code style="font-size:.78rem; background:var(--gray-100); padding:.15rem .4rem; border-radius:4px;">bi-tree</code></td>
                <td><span class="badge-ca badge-categoria">150</span></td>
                <td>
                  <div class="table-actions">
                    <button class="btn-ca btn-outline btn-sm" onclick="editarCategoria(this)" title="Editar">
                      <i class="bi bi-pencil"></i>
                    </button>
                    <button class="btn-ca btn-danger btn-sm" onclick="excluirCategoria(this)" title="Excluir">
                      <i class="bi bi-trash"></i>
                    </button>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>

          <div style="padding:1rem 1.5rem; border-top:1px solid var(--gray-100);">
            <span style="font-size:.82rem; color:var(--text-muted);" id="totalCategorias">4 categorias cadastradas</span>
          </div>
        </div>

      </div><!-- /grid -->

    </main>
  </div>

  <script>
    let nextId = 5;

    /* Preenche form para edição */
    function editarCategoria(btn) {
      const tr = btn.closest('tr');
      document.getElementById('editId').value        = tr.dataset.id;
      document.getElementById('nomeCategoria').value = tr.dataset.nome;
      document.getElementById('iconeCategoria').value = tr.dataset.icone;
      document.getElementById('formTitle').textContent    = 'Editar categoria';
      document.getElementById('submitLabel').textContent  = 'Salvar';
      document.getElementById('cancelEdit').style.display = 'inline-flex';
      document.getElementById('nomeCategoria').focus();
    }

    /* Exclui linha da tabela */
    function excluirCategoria(btn) {
      if (!confirm('Excluir esta categoria?')) return;
      btn.closest('tr').remove();
      atualizarTotal();
    }

    /* Reseta o formulário */
    function resetForm() {
      document.getElementById('categoriaForm').reset();
      document.getElementById('editId').value = '';
      document.getElementById('formTitle').textContent    = 'Nova categoria';
      document.getElementById('submitLabel').textContent  = 'Adicionar';
      document.getElementById('cancelEdit').style.display = 'none';
    }

    /* Atualiza contador */
    function atualizarTotal() {
      const rows = document.querySelectorAll('#tabelaCategorias tbody tr').length;
      document.getElementById('totalCategorias').textContent = rows + ' categori' + (rows === 1 ? 'a' : 'as') + ' cadastrada' + (rows === 1 ? '' : 's');
    }

    /* Submit */
    document.getElementById('categoriaForm').addEventListener('submit', function (e) {
      e.preventDefault();
      const nome  = document.getElementById('nomeCategoria');
      const icone = document.getElementById('iconeCategoria');

      nome.classList.remove('is-invalid');
      if (!nome.value.trim()) { nome.classList.add('is-invalid'); return; }

      const editId = document.getElementById('editId').value;

      if (editId) {
        /* Atualiza linha existente */
        const tr = document.querySelector(`#tabelaCategorias tr[data-id="${editId}"]`);
        if (tr) {
          tr.dataset.nome  = nome.value.trim();
          tr.dataset.icone = icone.value.trim();
          tr.cells[1].innerHTML = `<strong>${nome.value.trim()}</strong>`;
          tr.cells[2].innerHTML = `<code style="font-size:.78rem; background:var(--gray-100); padding:.15rem .4rem; border-radius:4px;">${icone.value.trim() || '—'}</code>`;
        }
        showSuccess('Categoria atualizada!');
      } else {
        /* Adiciona nova linha */
        const tbody = document.querySelector('#tabelaCategorias tbody');
        const tr = document.createElement('tr');
        const id = String(nextId).padStart(2, '0');
        tr.dataset.id    = nextId;
        tr.dataset.nome  = nome.value.trim();
        tr.dataset.icone = icone.value.trim();
        tr.innerHTML = `
          <td style="color:var(--text-muted); font-size:.82rem; font-weight:600;">${id}</td>
          <td style="font-weight:600;">${nome.value.trim()}</td>
          <td><code style="font-size:.78rem; background:var(--gray-100); padding:.15rem .4rem; border-radius:4px;">${icone.value.trim() || '—'}</code></td>
          <td><span class="badge-ca badge-categoria">0</span></td>
          <td>
            <div class="table-actions">
              <button class="btn-ca btn-outline btn-sm" onclick="editarCategoria(this)"><i class="bi bi-pencil"></i></button>
              <button class="btn-ca btn-danger btn-sm" onclick="excluirCategoria(this)"><i class="bi bi-trash"></i></button>
            </div>
          </td>`;
        tbody.appendChild(tr);
        nextId++;
        showSuccess('Categoria adicionada!');
        atualizarTotal();
      }

      resetForm();
    });

    function showSuccess(msg) {
      const el = document.getElementById('catSuccess');
      document.getElementById('catSuccessMsg').textContent = msg;
      el.style.display = 'flex';
      setTimeout(() => el.style.display = 'none', 2500);
    }
  </script>

</body>
</html>
