<?php
// Configurações, sessão e funções auxiliares
require_once '../backend/config/config.php';
require_once '../backend/config/Database.php';
require_once '../backend/includes/funcoes.php';
require_once '../backend/models/Denuncia.php';
require_once '../backend/models/Imagem.php';
require_once '../backend/models/Comentario.php';

// Usado no menu para destacar a página atual
$paginaAtual = 'denuncia';

$conexao = conectar();

// O ID da denúncia vem pela URL: denuncia.php?id=5
$id = 0;
if (isset($_GET['id'])) {
    $id = (int) $_GET['id'];
}

$denuncia = buscarDenunciaPorId($conexao, $id);

// Não existe, ou está aguardando aprovação e a pessoa não é o autor
// nem o administrador: responde como se a denúncia não existisse
if (!$denuncia || !podeVerDenuncia($denuncia)) {
    definirMensagem('warning', 'Denúncia não encontrada.');
    redirecionar('index.php');
}

$imagens   = listarImagens($conexao, $id);
$historico = listarHistorico($conexao, $id);
$comentarios = listarComentarios($conexao, $id);

// Nome do autor (se a conta foi excluída, o autor fica NULL)
$autor = 'Usuário removido';
if ($denuncia['autor_nome']) {
    $autor = $denuncia['autor_nome'];
}

// Número de protocolo exibido: #0007
$protocolo = '#' . str_pad($denuncia['id'], 4, '0', STR_PAD_LEFT);

// Tem localização no mapa?
$temMapa = ($denuncia['latitude'] !== null && $denuncia['longitude'] !== null);

// O autor pode editar enquanto a denúncia estiver Pendente
$podeEditar = usuarioLogado()
    && $denuncia['usuario_id'] == $_SESSION['usuario_id']
    && $denuncia['status_id'] == STATUS_PENDENTE;
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo e($denuncia['titulo']); ?> — Cidade Ativa</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="css/style.css?v=2">
</head>
<body>

  <!-- Navbar -->
  <?php include 'partials/navbar.php'; ?>

  <!-- Breadcrumb -->
  <div style="max-width:800px; margin:1.5rem auto; padding:0 1.5rem;">
    <nav style="font-size:.85rem; color:var(--text-muted);">
      <a href="index.php">Início</a>
      <span style="margin:0 .5rem;">›</span>
      <a href="index.php#denuncias">Denúncias</a>
      <span style="margin:0 .5rem;">›</span>
      <span style="color:var(--text);"><?php echo e($denuncia['titulo']); ?></span>
    </nav>
  </div>

  <div class="denuncia-wrapper fade-in">

    <?php include 'partials/mensagem.php'; ?>

    <?php if ($denuncia['status_id'] == STATUS_PENDENTE) { ?>
      <!-- Aviso de denúncia aguardando aprovação (só o autor e o admin chegam aqui) -->
      <div class="alert-ca alert-warning">
        <i class="bi bi-hourglass-split"></i>
        <span><strong>Aguardando aprovação.</strong> Esta denúncia só fica visível para o público depois que a administração aprovar.</span>
      </div>
    <?php } ?>

    <?php if ($denuncia['status_id'] == STATUS_REMOVIDA) { ?>
      <!-- Aviso de denúncia removida pela moderação -->
      <div class="alert-ca alert-danger">
        <i class="bi bi-slash-circle-fill"></i>
        <span><strong>Denúncia removida pela moderação.</strong> Ela foi identificada como falsa ou inadequada e não aparece mais na lista pública.</span>
      </div>
    <?php } ?>

    <!-- Imagem principal -->
    <?php if (count($imagens) > 0) { ?>
      <img src="<?php echo URL_UPLOADS . e($imagens[0]['caminho']); ?>" alt="Foto da denúncia" class="denuncia-img">

      <?php if (count($imagens) > 1) { ?>
        <!-- Miniaturas das outras fotos (clique para ampliar) -->
        <div style="display:grid; grid-template-columns:repeat(auto-fill, minmax(110px, 1fr)); gap:.5rem; margin-top:.75rem;">
          <?php foreach ($imagens as $imagem) { ?>
            <a href="<?php echo URL_UPLOADS . e($imagem['caminho']); ?>" target="_blank">
              <img src="<?php echo URL_UPLOADS . e($imagem['caminho']); ?>" alt="Foto" style="width:100%; height:80px; object-fit:cover; border-radius:var(--radius);">
            </a>
          <?php } ?>
        </div>
      <?php } ?>
    <?php } else { ?>
      <div class="denuncia-img">
        <i class="bi <?php echo e($denuncia['categoria_icone']); ?>"></i>
      </div>
    <?php } ?>

    <!-- Cabeçalho da denúncia -->
    <div class="denuncia-header">
      <div>
        <span class="badge-ca badge-categoria" style="margin-bottom:.75rem; display:inline-flex;">
          <i class="bi <?php echo e($denuncia['categoria_icone']); ?>"></i> <?php echo e($denuncia['categoria_nome']); ?>
        </span>
        <h1 style="font-size:1.6rem;"><?php echo e($denuncia['titulo']); ?></h1>
      </div>
      <span class="badge-ca <?php echo classeStatus($denuncia['status_id']); ?>" style="flex-shrink:0; font-size:.85rem; padding:.4rem 1rem;">
        <?php echo e($denuncia['status_nome']); ?>
      </span>
    </div>

    <!-- Metadados -->
    <div class="denuncia-meta">
      <div class="meta-item">
        <i class="bi bi-geo-alt-fill" style="color:var(--primary);"></i>
        <strong>Bairro:</strong>&nbsp;<?php echo e($denuncia['bairro']); ?>
      </div>
      <?php if ($denuncia['endereco']) { ?>
      <div class="meta-item">
        <i class="bi bi-signpost" style="color:var(--primary);"></i>
        <strong>Endereço:</strong>&nbsp;<?php echo e($denuncia['endereco']); ?>
      </div>
      <?php } ?>
      <div class="meta-item">
        <i class="bi bi-calendar3" style="color:var(--primary);"></i>
        <strong>Registrada em:</strong>&nbsp;<?php echo formatarData($denuncia['data_criacao']); ?>
      </div>
      <div class="meta-item">
        <i class="bi bi-person" style="color:var(--primary);"></i>
        <strong>Cidadão:</strong>&nbsp;<?php echo e($autor); ?>
      </div>
      <div class="meta-item">
        <i class="bi bi-hash" style="color:var(--primary);"></i>
        <strong>Protocolo:</strong>&nbsp;<?php echo $protocolo; ?>
      </div>
    </div>

    <div class="divider"></div>

    <!-- Descrição -->
    <div style="background:var(--white); border-radius:var(--radius-lg); padding:1.75rem; border:1px solid var(--gray-200); box-shadow:var(--shadow-sm); margin-bottom:1.5rem;">
      <h2 style="font-size:1rem; margin-bottom:1rem; display:flex; align-items:center; gap:.5rem;">
        <i class="bi bi-file-text" style="color:var(--primary);"></i> Descrição completa
      </h2>
      <!-- nl2br mantém as quebras de linha digitadas pelo cidadão -->
      <p style="color:var(--text); line-height:1.8;">
        <?php echo nl2br(e($denuncia['descricao'])); ?>
      </p>
    </div>

    <?php if ($temMapa) {
        // Área do mapa ao redor do ponto (um pouco para cada lado)
        $lat = (float) $denuncia['latitude'];
        $lng = (float) $denuncia['longitude'];
        $area = ($lng - 0.004) . ',' . ($lat - 0.0025) . ',' . ($lng + 0.004) . ',' . ($lat + 0.0025);
    ?>
    <!-- Localização no mapa (OpenStreetMap) -->
    <div style="background:var(--white); border-radius:var(--radius-lg); padding:1.75rem; border:1px solid var(--gray-200); box-shadow:var(--shadow-sm); margin-bottom:1.5rem;">
      <h2 style="font-size:1rem; margin-bottom:1rem; display:flex; align-items:center; gap:.5rem;">
        <i class="bi bi-map" style="color:var(--primary);"></i> Localização
      </h2>
      <iframe
        src="https://www.openstreetmap.org/export/embed.html?bbox=<?php echo $area; ?>&amp;layer=mapnik&amp;marker=<?php echo $lat . ',' . $lng; ?>"
        style="width:100%; height:280px; border:1px solid var(--gray-200); border-radius:var(--radius);"
        loading="lazy" title="Mapa da denúncia"></iframe>
      <a href="https://www.openstreetmap.org/?mlat=<?php echo $lat; ?>&amp;mlon=<?php echo $lng; ?>#map=18/<?php echo $lat; ?>/<?php echo $lng; ?>" target="_blank" style="font-size:.85rem; display:inline-block; margin-top:.5rem;">
        <i class="bi bi-box-arrow-up-right"></i> Ver mapa ampliado
      </a>
    </div>
    <?php } ?>

    <!-- Linha do tempo de status -->
    <div style="background:var(--white); border-radius:var(--radius-lg); padding:1.75rem; border:1px solid var(--gray-200); box-shadow:var(--shadow-sm); margin-bottom:1.5rem;">
      <h2 style="font-size:1rem; margin-bottom:1.25rem; display:flex; align-items:center; gap:.5rem;">
        <i class="bi bi-clock-history" style="color:var(--primary);"></i> Histórico de status
      </h2>

      <div style="position:relative; padding-left:1.75rem;">
        <!-- Linha vertical -->
        <div style="position:absolute; left:.45rem; top:.5rem; bottom:.5rem; width:2px; background:var(--gray-200);"></div>

        <?php foreach ($historico as $item) {
            // Quem fez a alteração
            $responsavel = 'Usuário removido';
            if ($item['usuario_nome']) {
                $responsavel = $item['usuario_nome'];
                if ($item['usuario_tipo'] == 'administrador') {
                    $responsavel .= ' (moderação)';
                }
            }
            $cor = corStatus($item['status_id']);
        ?>
        <div style="position:relative; margin-bottom:1.25rem;">
          <div style="position:absolute; left:-1.3rem; top:.25rem; width:12px; height:12px; border-radius:50%; background:<?php echo $cor; ?>; border:2px solid var(--white); box-shadow:0 0 0 2px <?php echo $cor; ?>;"></div>
          <div style="display:flex; justify-content:space-between; align-items:flex-start; flex-wrap:wrap; gap:.5rem;">
            <div>
              <p style="font-weight:600; font-size:.9rem;"><?php echo e($item['status_nome']); ?></p>
              <p style="font-size:.8rem; color:var(--text-muted);">
                <?php if ($item['observacao']) { echo e($item['observacao']) . ' &bull; '; } ?>
                por <?php echo e($responsavel); ?>
              </p>
            </div>
            <span style="font-size:.78rem; color:var(--text-muted);"><?php echo formatarDataHora($item['data_alteracao']); ?></span>
          </div>
        </div>
        <?php } ?>

      </div>
    </div>

    <?php if (ehAdmin()) { ?>
    <!-- Moderação (só o administrador vê) -->
    <div style="background:var(--white); border-radius:var(--radius-lg); padding:1.75rem; border:1px solid var(--gray-200); box-shadow:var(--shadow-sm); margin-bottom:1.5rem;">
      <h2 style="font-size:1rem; margin-bottom:1.25rem; display:flex; align-items:center; gap:.5rem;">
        <i class="bi bi-shield-check" style="color:var(--primary);"></i> Moderação
      </h2>

      <form method="POST" action="../backend/controllers/AdminController.php">
        <input type="hidden" name="acao" value="alterar_status">
        <input type="hidden" name="denuncia_id" value="<?php echo $denuncia['id']; ?>">
        <input type="hidden" name="voltar" value="detalhe">

        <div style="display:grid; grid-template-columns:200px 1fr; gap:1rem;">
          <div class="form-group">
            <label class="form-label" for="statusModeracao">Novo status</label>
            <select id="statusModeracao" name="status_id" class="form-control-ca">
              <?php foreach (listarStatus($conexao) as $status) { ?>
                <option value="<?php echo $status['id']; ?>" <?php if ($status['id'] == $denuncia['status_id']) echo 'selected'; ?>><?php echo e($status['nome']); ?></option>
              <?php } ?>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label" for="observacao">Observação <span style="font-weight:400; color:var(--text-muted);">(aparece no histórico)</span></label>
            <input type="text" id="observacao" name="observacao" class="form-control-ca" maxlength="255" placeholder="Ex: Equipe enviada ao local">
          </div>
        </div>

        <button type="submit" class="btn-ca btn-primary btn-sm">
          <i class="bi bi-check-lg"></i> Atualizar status
        </button>
      </form>
    </div>
    <?php } ?>

    <!-- Comentários -->
    <div id="comentarios" style="background:var(--white); border-radius:var(--radius-lg); padding:1.75rem; border:1px solid var(--gray-200); box-shadow:var(--shadow-sm); margin-bottom:1.5rem;">
      <h2 style="font-size:1rem; margin-bottom:1.25rem; display:flex; align-items:center; gap:.5rem;">
        <i class="bi bi-chat-dots" style="color:var(--primary);"></i> Comentários (<?php echo count($comentarios); ?>)
      </h2>

      <?php if (count($comentarios) == 0) { ?>
        <p style="font-size:.875rem; color:var(--text-muted); margin-bottom:1rem;">Ainda não há comentários. Seja o primeiro!</p>
      <?php } ?>

      <?php foreach ($comentarios as $comentario) {
          // Nome de quem comentou (conta excluída fica sem nome)
          $nomeComentario = 'Usuário removido';
          if ($comentario['usuario_nome']) {
              $nomeComentario = $comentario['usuario_nome'];
          }
          $ehModeracao = ($comentario['usuario_tipo'] == 'administrador');
      ?>
        <div style="display:flex; gap:.75rem; padding:.85rem 0; border-bottom:1px solid var(--gray-100);">
          <!-- Círculo com a primeira letra do nome -->
          <div style="width:34px; height:34px; flex-shrink:0; border-radius:50%; background:<?php echo $ehModeracao ? 'var(--primary)' : 'var(--gray-200)'; ?>; color:<?php echo $ehModeracao ? 'white' : 'var(--gray-600)'; ?>; display:flex; align-items:center; justify-content:center; font-weight:700; font-size:.85rem;">
            <?php echo e(mb_strtoupper(mb_substr($nomeComentario, 0, 1))); ?>
          </div>
          <div style="flex:1;">
            <div style="display:flex; justify-content:space-between; flex-wrap:wrap; gap:.5rem; margin-bottom:.25rem;">
              <span style="font-weight:600; font-size:.875rem;">
                <?php echo e($nomeComentario); ?>
                <?php if ($ehModeracao) { ?>
                  <span class="badge-ca badge-analise" style="font-size:.65rem; margin-left:.35rem;">Moderação</span>
                <?php } ?>
              </span>
              <span style="font-size:.78rem; color:var(--text-muted);"><?php echo formatarDataHora($comentario['data_comentario']); ?></span>
            </div>
            <p style="font-size:.875rem; line-height:1.6;"><?php echo nl2br(e($comentario['texto'])); ?></p>
          </div>
        </div>
      <?php } ?>

      <?php if ($denuncia['status_id'] == STATUS_REMOVIDA) { ?>
        <p style="font-size:.85rem; color:var(--text-muted); margin-top:1rem;">Comentários encerrados para denúncias removidas.</p>
      <?php } elseif (usuarioLogado()) { ?>
        <!-- Formulário de novo comentário -->
        <form method="POST" action="../backend/controllers/ComentarioController.php" style="margin-top:1rem;">
          <input type="hidden" name="acao" value="comentar">
          <input type="hidden" name="denuncia_id" value="<?php echo $denuncia['id']; ?>">
          <textarea name="texto" class="form-control-ca" rows="3" maxlength="1000" placeholder="Escreva um comentário..." required></textarea>
          <div style="display:flex; justify-content:flex-end; margin-top:.75rem;">
            <button type="submit" class="btn-ca btn-primary btn-sm">
              <i class="bi bi-send-fill"></i> Enviar
            </button>
          </div>
        </form>
      <?php } else { ?>
        <p style="font-size:.85rem; color:var(--text-muted); margin-top:1rem;">
          <a href="login.php" style="font-weight:600;">Entre na sua conta</a> para comentar.
        </p>
      <?php } ?>
    </div>

    <!-- Ações -->
    <div style="display:flex; gap:1rem; flex-wrap:wrap;">
      <a href="index.php" class="btn-ca btn-outline">
        <i class="bi bi-arrow-left"></i> Voltar
      </a>
      <button class="btn-ca btn-ghost" onclick="navigator.share ? navigator.share({title:'Cidade Ativa', url:window.location.href}) : alert('Copie o link: ' + window.location.href)">
        <i class="bi bi-share"></i> Compartilhar
      </button>
      <?php if ($podeEditar) { ?>
        <a href="editar-denuncia.php?id=<?php echo $denuncia['id']; ?>" class="btn-ca btn-outline">
          <i class="bi bi-pencil"></i> Editar
        </a>
      <?php } ?>
      <a href="nova-denuncia.php" class="btn-ca btn-primary" style="margin-left:auto;">
        <i class="bi bi-plus-circle"></i> Registrar denúncia similar
      </a>
    </div>

  </div><!-- /wrapper -->

  <?php include 'partials/footer.php'; ?>

</body>
</html>
