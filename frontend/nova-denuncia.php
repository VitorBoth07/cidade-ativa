<?php
// Configurações, sessão e funções auxiliares
require_once '../backend/config/config.php';
require_once '../backend/config/Database.php';
require_once '../backend/includes/funcoes.php';
require_once '../backend/models/Categoria.php';

// Usado no menu para destacar a página atual
$paginaAtual = 'nova-denuncia';

// Página restrita: só usuários logados podem acessar
exigirLogin();

// Categorias para o campo de seleção
$conexao = conectar();
$categorias = listarCategorias($conexao);

// Depois de enviar, o controller volta para cá com ?sucesso=ID
$sucesso = isset($_GET['sucesso']);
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

    <?php if (!$sucesso) { ?>

    <!-- Cabeçalho da página -->
    <div class="page-header">
      <h1><i class="bi bi-plus-circle" style="color:var(--primary);"></i> Nova Denúncia</h1>
      <p>Preencha os campos abaixo com o máximo de detalhes possível.</p>
    </div>

    <?php include 'partials/mensagem.php'; ?>

    <!-- Card do formulário -->
    <div class="card-ca fade-in" style="padding:2rem;">

      <!-- enctype="multipart/form-data" é obrigatório para enviar arquivos -->
      <form id="novaForm" method="POST" action="../backend/controllers/DenunciaController.php" enctype="multipart/form-data" novalidate>
        <input type="hidden" name="acao" value="cadastrar">

        <!-- Título -->
        <div class="form-group">
          <label class="form-label" for="titulo">
            Título <span style="color:var(--danger);">*</span>
          </label>
          <input
            type="text"
            id="titulo"
            name="titulo"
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
            <select id="categoria" name="categoria_id" class="form-control-ca" required>
              <option value="">Selecione...</option>
              <?php foreach ($categorias as $categoria) { ?>
                <option value="<?php echo $categoria['id']; ?>"><?php echo e($categoria['nome']); ?></option>
              <?php } ?>
            </select>
            <span class="form-error">Selecione uma categoria.</span>
          </div>

          <div class="form-group">
            <label class="form-label" for="bairro">
              Bairro <span style="color:var(--danger);">*</span>
            </label>
            <select id="bairro" name="bairro" class="form-control-ca" required>
              <option value="">Selecione...</option>
              <?php foreach ($bairros as $bairro) { ?>
                <option><?php echo e($bairro); ?></option>
              <?php } ?>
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
            name="endereco"
            class="form-control-ca"
            placeholder="Ex: Rua das Acácias, 145"
            maxlength="255"
          >
          <p class="form-hint">Quanto mais específico, mais rápido o atendimento.</p>
        </div>

        <!-- Localização no mapa (opcional) -->
        <div class="form-group">
          <label class="form-label">
            Localização no mapa
            <span style="font-weight:400; color:var(--text-muted);">(opcional)</span>
          </label>
          <input type="hidden" id="latitude" name="latitude" value="">
          <input type="hidden" id="longitude" name="longitude" value="">
          <div style="display:flex; align-items:center; gap:1rem; flex-wrap:wrap;">
            <button type="button" id="btnLocalizacao" class="btn-ca btn-outline btn-sm">
              <i class="bi bi-geo-alt"></i> Usar minha localização
            </button>
            <span id="localizacaoStatus" class="form-hint" style="margin:0;">Use se você estiver no local do problema.</span>
          </div>
        </div>

        <!-- Descrição -->
        <div class="form-group">
          <label class="form-label" for="descricao">
            Descrição detalhada <span style="color:var(--danger);">*</span>
          </label>
          <textarea
            id="descricao"
            name="descricao"
            class="form-control-ca"
            placeholder="Descreva o problema: há quanto tempo existe, qual o impacto, o que já foi tentado para resolver..."
            rows="5"
            required
            minlength="30"
          ></textarea>
          <span class="form-error">Descrição deve ter ao menos 30 caracteres.</span>
        </div>

        <!-- Upload de imagens -->
        <div class="form-group">
          <label class="form-label">
            Fotos do problema
            <span style="font-weight:400; color:var(--text-muted);">(opcional, até <?php echo MAX_FOTOS; ?>)</span>
          </label>

          <div class="upload-zone" id="uploadZone" onclick="document.getElementById('fotoInput').click()">
            <!-- name="fotos[]" com "multiple": permite escolher várias fotos -->
            <input type="file" id="fotoInput" name="fotos[]" accept="image/png, image/jpeg, image/webp" multiple>
            <div class="upload-icon"><i class="bi bi-cloud-upload"></i></div>
            <p class="upload-text">
              <strong>Clique para selecionar</strong> ou arraste as imagens aqui
            </p>
            <p style="font-size:.78rem; color:var(--gray-400); margin-top:.35rem;">PNG, JPG ou WEBP &bull; Máx. 5 MB cada</p>
          </div>

          <!-- Preview das imagens -->
          <div id="imgPreview" style="display:none; margin-top:.75rem; position:relative;">
            <div id="previewLista" style="display:grid; grid-template-columns:repeat(auto-fill, minmax(110px, 1fr)); gap:.5rem;"></div>
            <button type="button" id="removeImg" style="position:absolute; top:.5rem; right:.5rem; background:rgba(0,0,0,.5); color:white; border:none; border-radius:50%; width:28px; height:28px; cursor:pointer; display:flex; align-items:center; justify-content:center; font-size:.85rem;" title="Remover fotos">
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

    <?php } else { ?>

    <!-- Sucesso -->
    <div id="successMsg" class="card-ca fade-in" style="padding:2.5rem; text-align:center;">
      <div style="width:72px; height:72px; background:var(--success-light); border-radius:50%; display:flex; align-items:center; justify-content:center; margin:0 auto 1.25rem; font-size:2.5rem; color:var(--success);">
        <i class="bi bi-check2-circle"></i>
      </div>
      <h2 style="margin-bottom:.5rem;">Denúncia registrada!</h2>
      <p style="color:var(--text-muted); margin-bottom:1.75rem;">
        Sua denúncia foi enviada com sucesso. Você pode acompanhar o status em <strong>Minhas Denúncias</strong>.
      </p>
      <div style="display:flex; gap:1rem; justify-content:center; flex-wrap:wrap;">
        <a href="denuncia.php?id=<?php echo (int) $_GET['sucesso']; ?>" class="btn-ca btn-primary">
          <i class="bi bi-eye"></i> Ver denúncia
        </a>
        <a href="minhas-denuncias.php" class="btn-ca btn-outline">
          <i class="bi bi-list-check"></i> Minhas Denúncias
        </a>
        <a href="nova-denuncia.php" class="btn-ca btn-outline">
          <i class="bi bi-plus-circle"></i> Nova Denúncia
        </a>
      </div>
    </div>

    <?php } ?>

  </div><!-- /page-wrapper -->

  <?php include 'partials/footer.php'; ?>

  <?php if (!$sucesso) { ?>
  <script src="js/localizacao.js"></script>
  <script>
    /* Contador de caracteres no título */
    document.getElementById('titulo').addEventListener('input', function () {
      document.getElementById('tituloCount').textContent = this.value.length + '/120';
    });

    /* Preview das imagens escolhidas */
    const MAX_FOTOS = <?php echo MAX_FOTOS; ?>;
    const fotoInput = document.getElementById('fotoInput');

    fotoInput.addEventListener('change', function () {
      const lista = document.getElementById('previewLista');
      lista.innerHTML = '';

      if (this.files.length === 0) return;

      if (this.files.length > MAX_FOTOS) {
        alert('Escolha no máximo ' + MAX_FOTOS + ' fotos.');
        this.value = '';
        return;
      }

      /* Mostra uma miniatura para cada foto (o FileReader lê a imagem) */
      for (let i = 0; i < this.files.length; i++) {
        const leitor = new FileReader();
        leitor.onload = function (e) {
          const img = document.createElement('img');
          img.src = e.target.result;
          img.style.width = '100%';
          img.style.height = '110px';
          img.style.objectFit = 'cover';
          img.style.borderRadius = 'var(--radius)';
          lista.appendChild(img);
        };
        leitor.readAsDataURL(this.files[i]);
      }

      document.getElementById('imgPreview').style.display = 'block';
      document.getElementById('uploadZone').style.display = 'none';
    });

    document.getElementById('removeImg').addEventListener('click', function () {
      fotoInput.value = '';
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
      fotoInput.files = e.dataTransfer.files;
      fotoInput.dispatchEvent(new Event('change'));
    });

    /* Validação no navegador (o PHP valida de novo no servidor) */
    document.getElementById('novaForm').addEventListener('submit', function (e) {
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

      if (!valid) e.preventDefault();
    });
  </script>
  <?php } ?>

</body>
</html>
