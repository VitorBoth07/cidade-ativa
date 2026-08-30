<?php
// Configurações, sessão e funções auxiliares
require_once '../backend/config/config.php';
require_once '../backend/includes/funcoes.php';

// Usado no menu para destacar a página atual
$paginaAtual = 'nova-denuncia';

// Página restrita: só usuários logados podem acessar
exigirLogin();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Nova Denúncia — Cidade Ativa</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

  <!-- Navbar (usuário autenticado) -->
  <?php include 'partials/navbar.php'; ?>

  <div class="page-wrapper" style="max-width:720px; margin-top:2.5rem;">

    <!-- Cabeçalho da página -->
    <div class="page-header">
      <h1><i class="bi bi-plus-circle" style="color:var(--primary);"></i> Nova Denúncia</h1>
      <p>Preencha os campos abaixo com o máximo de detalhes possível.</p>
    </div>

    <?php include 'partials/mensagem.php'; ?>

    <!-- Card do formulário -->
    <div class="card-ca fade-in" style="padding:2rem;">

      <form id="novaForm" novalidate>

        <!-- Título -->
        <div class="form-group">
          <label class="form-label" for="titulo">
            Título <span style="color:var(--danger);">*</span>
          </label>
          <input
            type="text"
            id="titulo"
            class="form-control-ca"
            placeholder="Ex: Buraco na Rua X em frente ao número Y"
            maxlength="120"
            required
          >
          <div style="display:flex; justify-content:space-between;">
            <span class="form-error">O título é obrigatório.</span>
            <span id="tituloCount" style="font-size:.75rem; color:var(--text-muted); margin-top:.3rem;">0/120</span>
          </div>
        </div>

        <!-- Linha: categoria + bairro -->
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:1rem;">
          <div class="form-group">
            <label class="form-label" for="categoria">
              Categoria <span style="color:var(--danger);">*</span>
            </label>
            <select id="categoria" class="form-control-ca" required>
              <option value="">Selecione...</option>
              <option value="via">Via Pública</option>
              <option value="iluminacao">Iluminação</option>
              <option value="saneamento">Saneamento</option>
              <option value="meio-ambiente">Meio Ambiente</option>
            </select>
            <span class="form-error">Selecione uma categoria.</span>
          </div>

          <div class="form-group">
            <label class="form-label" for="bairro">
              Bairro <span style="color:var(--danger);">*</span>
            </label>
            <select id="bairro" class="form-control-ca" required>
              <option value="">Selecione...</option>
              <option>Centro</option>
              <option>Vila Nova</option>
              <option>Jardim América</option>
              <option>Parque Sul</option>
              <option>Santa Luzia</option>
              <option>Outro</option>
            </select>
            <span class="form-error">Selecione um bairro.</span>
          </div>
        </div>

        <!-- Endereço (opcional) -->
        <div class="form-group">
          <label class="form-label" for="endereco">
            Endereço aproximado
            <span style="font-weight:400; color:var(--text-muted);">(opcional)</span>
          </label>
          <input
            type="text"
            id="endereco"
            class="form-control-ca"
            placeholder="Ex: Rua das Acácias, 145"
          >
          <p class="form-hint">Quanto mais específico, mais rápido o atendimento.</p>
        </div>

        <!-- Descrição -->
        <div class="form-group">
          <label class="form-label" for="descricao">
            Descrição detalhada <span style="color:var(--danger);">*</span>
          </label>
          <textarea
            id="descricao"
            class="form-control-ca"
            placeholder="Descreva o problema: há quanto tempo existe, qual o impacto, o que já foi tentado para resolver..."
            rows="5"
            required
            minlength="30"
          ></textarea>
          <span class="form-error">Descrição deve ter ao menos 30 caracteres.</span>
        </div>

        <!-- Upload de imagem -->
        <div class="form-group">
          <label class="form-label">
            Foto do problema
            <span style="font-weight:400; color:var(--text-muted);">(opcional)</span>
          </label>

          <div class="upload-zone" id="uploadZone" onclick="document.getElementById('fotoInput').click()">
            <input type="file" id="fotoInput" accept="image/*">
            <div class="upload-icon"><i class="bi bi-cloud-upload"></i></div>
            <p class="upload-text">
              <strong>Clique para selecionar</strong> ou arraste uma imagem aqui
            </p>
            <p style="font-size:.78rem; color:var(--gray-400); margin-top:.35rem;">PNG, JPG ou WEBP &bull; Máx. 5 MB</p>
          </div>

          <!-- Preview da imagem -->
          <div id="imgPreview" style="display:none; margin-top:.75rem; position:relative;">
            <img id="previewImg" src="" alt="Preview" style="width:100%; max-height:240px; object-fit:cover; border-radius:var(--radius-lg);">
            <button type="button" id="removeImg" style="position:absolute; top:.5rem; right:.5rem; background:rgba(0,0,0,.5); color:white; border:none; border-radius:50%; width:28px; height:28px; cursor:pointer; display:flex; align-items:center; justify-content:center; font-size:.85rem;">
              <i class="bi bi-x-lg"></i>
            </button>
          </div>
        </div>

        <!-- Aviso sobre uso dos dados -->
        <div class="alert-ca alert-info" style="margin-bottom:1.5rem;">
          <i class="bi bi-shield-check-fill"></i>
          <span style="font-size:.82rem;">
            Seus dados e a denúncia serão utilizados apenas para resolução do problema junto ao poder público municipal.
          </span>
        </div>

        <!-- Botões -->
        <div style="display:flex; gap:1rem; flex-wrap:wrap;">
          <a href="index.php" class="btn-ca btn-outline">
            <i class="bi bi-x-circle"></i> Cancelar
          </a>
          <button type="submit" class="btn-ca btn-primary" style="margin-left:auto;">
            <i class="bi bi-send-fill"></i> Enviar denúncia
          </button>
        </div>

      </form>
    </div><!-- /card -->

    <!-- Sucesso (oculto) -->
    <div id="successMsg" class="card-ca fade-in" style="display:none; padding:2.5rem; text-align:center;">
      <div style="width:72px; height:72px; background:var(--success-light); border-radius:50%; display:flex; align-items:center; justify-content:center; margin:0 auto 1.25rem; font-size:2.5rem; color:var(--success);">
        <i class="bi bi-check2-circle"></i>
      </div>
      <h2 style="margin-bottom:.5rem;">Denúncia registrada!</h2>
      <p style="color:var(--text-muted); margin-bottom:1.75rem;">
        Sua denúncia foi enviada com sucesso. Você pode acompanhar o status em <strong>Minhas Denúncias</strong>.
      </p>
      <div style="display:flex; gap:1rem; justify-content:center; flex-wrap:wrap;">
        <a href="minhas-denuncias.php" class="btn-ca btn-primary">
          <i class="bi bi-list-check"></i> Minhas Denúncias
        </a>
        <a href="nova-denuncia.php" class="btn-ca btn-outline">
          <i class="bi bi-plus-circle"></i> Nova Denúncia
        </a>
      </div>
    </div>

  </div><!-- /page-wrapper -->

  <?php include 'partials/footer.php'; ?>

  <script>
    /* Contador de caracteres no título */
    document.getElementById('titulo').addEventListener('input', function () {
      document.getElementById('tituloCount').textContent = this.value.length + '/120';
    });

    /* Preview de imagem */
    document.getElementById('fotoInput').addEventListener('change', function () {
      const file = this.files[0];
      if (!file) return;
      const reader = new FileReader();
      reader.onload = function (e) {
        document.getElementById('previewImg').src = e.target.result;
        document.getElementById('imgPreview').style.display = 'block';
        document.getElementById('uploadZone').style.display = 'none';
      };
      reader.readAsDataURL(file);
    });

    document.getElementById('removeImg').addEventListener('click', function () {
      document.getElementById('fotoInput').value = '';
      document.getElementById('imgPreview').style.display = 'none';
      document.getElementById('uploadZone').style.display = 'block';
    });

    /* Drag & drop */
    const zone = document.getElementById('uploadZone');
    zone.addEventListener('dragover', e => { e.preventDefault(); zone.style.borderColor = 'var(--primary)'; });
    zone.addEventListener('dragleave', () => { zone.style.borderColor = ''; });
    zone.addEventListener('drop', e => {
      e.preventDefault();
      zone.style.borderColor = '';
      const file = e.dataTransfer.files[0];
      if (file && file.type.startsWith('image/')) {
        document.getElementById('fotoInput').files = e.dataTransfer.files;
        document.getElementById('fotoInput').dispatchEvent(new Event('change'));
      }
    });

    /* Validação e envio */
    document.getElementById('novaForm').addEventListener('submit', function (e) {
      e.preventDefault();
      let valid = true;

      const titulo    = document.getElementById('titulo');
      const categoria = document.getElementById('categoria');
      const bairro    = document.getElementById('bairro');
      const descricao = document.getElementById('descricao');

      [titulo, categoria, bairro, descricao].forEach(el => el.classList.remove('is-invalid'));

      if (!titulo.value.trim()) { titulo.classList.add('is-invalid'); valid = false; }
      if (!categoria.value)     { categoria.classList.add('is-invalid'); valid = false; }
      if (!bairro.value)        { bairro.classList.add('is-invalid'); valid = false; }
      if (descricao.value.trim().length < 30) { descricao.classList.add('is-invalid'); valid = false; }

      if (valid) {
        document.querySelector('.card-ca').style.display = 'none';
        document.getElementById('successMsg').style.display = 'block';
        window.scrollTo({ top: 0, behavior: 'smooth' });
      }
    });
  </script>

</body>
</html>
