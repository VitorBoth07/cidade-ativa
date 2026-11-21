<?php
// Configurações, sessão e funções auxiliares
require_once '../backend/config/config.php';
require_once '../backend/config/Database.php';
require_once '../backend/includes/funcoes.php';
require_once '../backend/models/Denuncia.php';
require_once '../backend/models/Categoria.php';
require_once '../backend/models/Imagem.php';

// Usado no menu para destacar a página atual
$paginaAtual = 'minhas-denuncias';

// Página restrita: só usuários logados podem acessar
exigirLogin();

$conexao = conectar();

$id = 0;
if (isset($_GET['id'])) {
    $id = (int) $_GET['id'];
}
$denuncia = buscarDenunciaPorId($conexao, $id);

// Regras: a denúncia precisa existir, ser do usuário logado e estar Pendente
if (!$denuncia || $denuncia['usuario_id'] != $_SESSION['usuario_id']) {
    definirMensagem('danger', 'Você não tem permissão para editar esta denúncia.');
    redirecionar('minhas-denuncias.php');
}
if ($denuncia['status_id'] != STATUS_PENDENTE) {
    definirMensagem('warning', 'Só é possível editar denúncias com status Pendente.');
    redirecionar('denuncia.php?id=' . $id);
}

$categorias = listarCategorias($conexao);
$imagens    = listarImagens($conexao, $id);

// Quantas fotos ainda podem ser adicionadas
$fotosRestantes = MAX_FOTOS - count($imagens);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Editar Denúncia — Cidade Ativa</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="css/style.css?v=2">
</head>
<body>

  <?php include 'partials/navbar.php'; ?>

  <div class="page-wrapper" style="max-width:720px; margin-top:2.5rem;">

    <!-- Cabeçalho da página -->
    <div class="page-header">
      <h1><i class="bi bi-pencil-square" style="color:var(--primary);"></i> Editar Denúncia</h1>
      <p>Você pode alterar a denúncia enquanto ela estiver com status <strong>Pendente</strong>.</p>
    </div>

    <?php include 'partials/mensagem.php'; ?>

    <!-- Card do formulário -->
    <div class="card-ca fade-in" style="padding:2rem;">

      <form id="editarForm" method="POST" action="../backend/controllers/DenunciaController.php" enctype="multipart/form-data" novalidate>
        <input type="hidden" name="acao" value="editar">
        <input type="hidden" name="id" value="<?php echo $denuncia['id']; ?>">

        <!-- Título -->
        <div class="form-group">
          <label class="form-label" for="titulo">
            Título <span style="color:var(--danger);">*</span>
          </label>
          <input type="text" id="titulo" name="titulo" class="form-control-ca" maxlength="120" value="<?php echo e($denuncia['titulo']); ?>" required>
          <span class="form-error">O título é obrigatório.</span>
        </div>

        <!-- Linha: categoria + bairro -->
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:1rem;">
          <div class="form-group">
            <label class="form-label" for="categoria">
              Categoria <span style="color:var(--danger);">*</span>
            </label>
            <select id="categoria" name="categoria_id" class="form-control-ca" required>
              <?php foreach ($categorias as $categoria) { ?>
                <option value="<?php echo $categoria['id']; ?>" <?php if ($categoria['id'] == $denuncia['categoria_id']) echo 'selected'; ?>>
                  <?php echo e($categoria['nome']); ?>
                </option>
              <?php } ?>
            </select>
          </div>

          <div class="form-group">
            <label class="form-label" for="bairro">
              Bairro <span style="color:var(--danger);">*</span>
            </label>
            <select id="bairro" name="bairro" class="form-control-ca" required>
              <?php foreach ($bairros as $bairro) { ?>
                <option <?php if ($bairro == $denuncia['bairro']) echo 'selected'; ?>><?php echo e($bairro); ?></option>
              <?php } ?>
            </select>
          </div>
        </div>

        <!-- Endereço (opcional) -->
        <div class="form-group">
          <label class="form-label" for="endereco">
            Endereço aproximado
            <span style="font-weight:400; color:var(--text-muted);">(opcional)</span>
          </label>
          <input type="text" id="endereco" name="endereco" class="form-control-ca" maxlength="255" value="<?php echo e($denuncia['endereco']); ?>">
        </div>

        <!-- Localização no mapa (opcional) -->
        <div class="form-group">
          <label class="form-label">
            Localização no mapa
            <span style="font-weight:400; color:var(--text-muted);">(opcional)</span>
          </label>
          <input type="hidden" id="latitude" name="latitude" value="<?php echo e($denuncia['latitude']); ?>">
          <input type="hidden" id="longitude" name="longitude" value="<?php echo e($denuncia['longitude']); ?>">
          <div style="display:flex; align-items:center; gap:1rem; flex-wrap:wrap;">
            <button type="button" id="btnLocalizacao" class="btn-ca btn-outline btn-sm">
              <i class="bi bi-geo-alt"></i> Usar minha localização
            </button>
            <span id="localizacaoStatus" class="form-hint" style="margin:0;">
              <?php if ($denuncia['latitude'] !== null) { ?>
                <i class="bi bi-check-circle-fill" style="color:var(--success);"></i> Localização já registrada
              <?php } else { ?>
                Nenhuma localização registrada.
              <?php } ?>
            </span>
          </div>
        </div>

        <!-- Descrição -->
        <div class="form-group">
          <label class="form-label" for="descricao">
            Descrição detalhada <span style="color:var(--danger);">*</span>
          </label>
          <textarea id="descricao" name="descricao" class="form-control-ca" rows="5" required minlength="30"><?php echo e($denuncia['descricao']); ?></textarea>
          <span class="form-error">Descrição deve ter ao menos 30 caracteres.</span>
        </div>

        <!-- Adicionar novas fotos -->
        <?php if ($fotosRestantes > 0) { ?>
        <div class="form-group">
          <label class="form-label">
            Adicionar fotos
            <span style="font-weight:400; color:var(--text-muted);">(até mais <?php echo $fotosRestantes; ?>)</span>
          </label>

          <div class="upload-zone" id="uploadZone" onclick="document.getElementById('fotoInput').click()">
            <input type="file" id="fotoInput" name="fotos[]" accept="image/png, image/jpeg, image/webp" multiple data-max="<?php echo $fotosRestantes; ?>">
            <div class="upload-icon"><i class="bi bi-cloud-upload"></i></div>
            <p class="upload-text">
              <strong>Clique para selecionar</strong> ou arraste as imagens aqui
            </p>
            <p style="font-size:.78rem; color:var(--gray-400); margin-top:.35rem;">PNG, JPG ou WEBP &bull; Máx. 5 MB cada</p>
          </div>

          <div id="imgPreview" style="display:none; margin-top:.75rem; position:relative;">
            <div id="previewLista" style="display:grid; grid-template-columns:repeat(auto-fill, minmax(110px, 1fr)); gap:.5rem;"></div>
            <button type="button" id="removeImg" style="position:absolute; top:.5rem; right:.5rem; background:rgba(0,0,0,.5); color:white; border:none; border-radius:50%; width:28px; height:28px; cursor:pointer; display:flex; align-items:center; justify-content:center; font-size:.85rem;" title="Remover fotos">
              <i class="bi bi-x-lg"></i>
            </button>
          </div>
        </div>
        <?php } ?>

        <!-- Botões -->
        <div style="display:flex; gap:1rem; flex-wrap:wrap;">
          <a href="denuncia.php?id=<?php echo $denuncia['id']; ?>" class="btn-ca btn-outline">
            <i class="bi bi-x-circle"></i> Cancelar
          </a>
          <button type="submit" class="btn-ca btn-primary" style="margin-left:auto;">
            <i class="bi bi-floppy"></i> Salvar alterações
          </button>
        </div>

      </form>
    </div><!-- /card -->

    <!-- Fotos atuais: cada foto tem o seu próprio formulário para ser removida -->
    <div class="card-ca" style="padding:2rem; margin-top:1.5rem;">
      <h3 style="font-size:1rem; margin-bottom:1.25rem; display:flex; align-items:center; gap:.5rem;">
        <i class="bi bi-images" style="color:var(--primary);"></i> Fotos atuais (<?php echo count($imagens); ?> de <?php echo MAX_FOTOS; ?>)
      </h3>

      <?php if (count($imagens) == 0) { ?>
        <p class="form-hint">Nenhuma foto enviada.</p>
      <?php } ?>

      <div style="display:grid; grid-template-columns:repeat(auto-fill, minmax(110px, 1fr)); gap:.5rem;">
        <?php foreach ($imagens as $imagem) { ?>
          <div style="position:relative;">
            <img src="<?php echo URL_UPLOADS . e($imagem['caminho']); ?>" alt="Foto" style="width:100%; height:110px; object-fit:cover; border-radius:var(--radius);">
            <form method="POST" action="../backend/controllers/DenunciaController.php" onsubmit="return confirm('Remover esta foto?');">
              <input type="hidden" name="acao" value="remover_foto">
              <input type="hidden" name="imagem_id" value="<?php echo $imagem['id']; ?>">
              <button type="submit" title="Remover foto"
                      style="position:absolute; top:.35rem; right:.35rem; background:rgba(0,0,0,.55); color:white; border:none; border-radius:50%; width:26px; height:26px; cursor:pointer; display:flex; align-items:center; justify-content:center; font-size:.8rem;">
                <i class="bi bi-trash"></i>
              </button>
            </form>
          </div>
        <?php } ?>
      </div>
    </div>

    <!-- Excluir denúncia (formulário separado) -->
    <div class="card-ca" style="padding:2rem; margin-top:1.5rem; border-color:#FECACA;">
      <h3 style="font-size:1rem; margin-bottom:.5rem; display:flex; align-items:center; gap:.5rem; color:var(--danger);">
        <i class="bi bi-exclamation-triangle-fill"></i> Excluir denúncia
      </h3>
      <p style="font-size:.875rem; color:var(--text-muted); margin-bottom:1.25rem;">
        A exclusão é permanente: a denúncia, as fotos e os comentários serão apagados.
      </p>
      <form method="POST" action="../backend/controllers/DenunciaController.php" onsubmit="return confirm('Excluir esta denúncia? Esta ação não pode ser desfeita.');">
        <input type="hidden" name="acao" value="excluir">
        <input type="hidden" name="id" value="<?php echo $denuncia['id']; ?>">
        <button type="submit" class="btn-ca btn-danger btn-sm">
          <i class="bi bi-trash"></i> Excluir denúncia
        </button>
      </form>
    </div>

  </div><!-- /page-wrapper -->

  <?php include 'partials/footer.php'; ?>

  <script src="js/localizacao.js"></script>
  <script src="js/fotos.js"></script>
  <script>
    /* Validação no navegador (o PHP valida de novo no servidor) */
    document.getElementById('editarForm').addEventListener('submit', function (e) {
      const titulo    = document.getElementById('titulo');
      const descricao = document.getElementById('descricao');
      let valid = true;

      [titulo, descricao].forEach(el => el.classList.remove('is-invalid'));

      if (!titulo.value.trim()) { titulo.classList.add('is-invalid'); valid = false; }
      if (descricao.value.trim().length < 30) { descricao.classList.add('is-invalid'); valid = false; }

      if (!valid) e.preventDefault();
    });
  </script>

</body>
</html>
