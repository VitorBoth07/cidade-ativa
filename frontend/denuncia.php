<?php
// Configurações, sessão e funções auxiliares
require_once '../backend/config/config.php';
require_once '../backend/includes/funcoes.php';

// Usado no menu para destacar a página atual
$paginaAtual = 'denuncia';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Buraco na Rua das Acácias — Cidade Ativa</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

  <!-- Navbar -->
  <?php include 'partials/navbar.php'; ?>

  <!-- Breadcrumb -->
  <div style="max-width:800px; margin:1.5rem auto; padding:0 1.5rem;">
    <nav style="font-size:.85rem; color:var(--text-muted);">
      <a href="index.php">Início</a>
      <span style="margin:0 .5rem;">›</span>
      <a href="index.php">Denúncias</a>
      <span style="margin:0 .5rem;">›</span>
      <span style="color:var(--text);">Buraco na Rua das Acácias</span>
    </nav>
  </div>

  <div class="denuncia-wrapper fade-in">

    <?php include 'partials/mensagem.php'; ?>

    <!-- Imagem principal -->
    <div class="denuncia-img">
      <i class="bi bi-cone-striped"></i>
    </div>

    <!-- Cabeçalho da denúncia -->
    <div class="denuncia-header">
      <div>
        <span class="badge-ca badge-categoria" style="margin-bottom:.75rem; display:inline-flex;">
          <i class="bi bi-cone-striped"></i> Via Pública
        </span>
        <h1 style="font-size:1.6rem;">Buraco profundo na Rua das Acácias prejudica motoristas e pedestres</h1>
      </div>
      <span class="badge-ca badge-pendente" style="flex-shrink:0; font-size:.85rem; padding:.4rem 1rem;">
        Pendente
      </span>
    </div>

    <!-- Metadados -->
    <div class="denuncia-meta">
      <div class="meta-item">
        <i class="bi bi-geo-alt-fill" style="color:var(--primary);"></i>
        <strong>Bairro:</strong>&nbsp;Centro
      </div>
      <div class="meta-item">
        <i class="bi bi-calendar3" style="color:var(--primary);"></i>
        <strong>Registrada em:</strong>&nbsp;10 de jun. de 2026
      </div>
      <div class="meta-item">
        <i class="bi bi-person" style="color:var(--primary);"></i>
        <strong>Cidadão:</strong>&nbsp;J. Ferreira
      </div>
      <div class="meta-item">
        <i class="bi bi-hash" style="color:var(--primary);"></i>
        <strong>ID:</strong>&nbsp;#2026-0042
      </div>
    </div>

    <div class="divider"></div>

    <!-- Descrição -->
    <div style="background:var(--white); border-radius:var(--radius-lg); padding:1.75rem; border:1px solid var(--gray-200); box-shadow:var(--shadow-sm); margin-bottom:1.5rem;">
      <h2 style="font-size:1rem; margin-bottom:1rem; display:flex; align-items:center; gap:.5rem;">
        <i class="bi bi-file-text" style="color:var(--primary);"></i> Descrição completa
      </h2>
      <p style="color:var(--text); line-height:1.8;">
        Existe um buraco de aproximadamente 40 cm de diâmetro e 20 cm de profundidade na Rua das Acácias, próximo ao número 145, em frente ao mercado. O problema existe há pelo menos duas semanas e já causou danos a veículos que trafegam pelo local, além de representar risco de queda para pedestres, especialmente crianças e idosos.
      </p>
      <p style="color:var(--text); line-height:1.8; margin-top:1rem;">
        O buraco fica em um trecho movimentado, utilizado como rota alternativa para a Avenida Principal. Já presenciei pelo menos três motoristas frearem bruscamente ao notar o buraco. Solicito reparo urgente.
      </p>
    </div>

    <!-- Linha do tempo de status -->
    <div style="background:var(--white); border-radius:var(--radius-lg); padding:1.75rem; border:1px solid var(--gray-200); box-shadow:var(--shadow-sm); margin-bottom:1.5rem;">
      <h2 style="font-size:1rem; margin-bottom:1.25rem; display:flex; align-items:center; gap:.5rem;">
        <i class="bi bi-clock-history" style="color:var(--primary);"></i> Histórico de status
      </h2>

      <div style="position:relative; padding-left:1.75rem;">
        <!-- Linha vertical -->
        <div style="position:absolute; left:.45rem; top:.5rem; bottom:.5rem; width:2px; background:var(--gray-200);"></div>

        <!-- Item ativo -->
        <div style="position:relative; margin-bottom:1.25rem;">
          <div style="position:absolute; left:-1.3rem; top:.25rem; width:12px; height:12px; border-radius:50%; background:var(--warning); border:2px solid var(--white); box-shadow:0 0 0 2px var(--warning);"></div>
          <div style="display:flex; justify-content:space-between; align-items:flex-start; flex-wrap:wrap; gap:.5rem;">
            <div>
              <p style="font-weight:600; font-size:.9rem;">Denúncia registrada</p>
              <p style="font-size:.8rem; color:var(--text-muted);">Aguardando análise da prefeitura</p>
            </div>
            <span style="font-size:.78rem; color:var(--text-muted);">10 jun. 2026 &bull; 14:32</span>
          </div>
        </div>

      </div>
    </div>

    <!-- Ações -->
    <div style="display:flex; gap:1rem; flex-wrap:wrap;">
      <a href="index.php" class="btn-ca btn-outline">
        <i class="bi bi-arrow-left"></i> Voltar
      </a>
      <button class="btn-ca btn-ghost" onclick="navigator.share ? navigator.share({title:'Cidade Ativa', url:window.location.href}) : alert('Copie o link: ' + window.location.href)">
        <i class="bi bi-share"></i> Compartilhar
      </button>
      <a href="nova-denuncia.php" class="btn-ca btn-primary" style="margin-left:auto;">
        <i class="bi bi-plus-circle"></i> Registrar denúncia similar
      </a>
    </div>

  </div><!-- /wrapper -->

  <?php include 'partials/footer.php'; ?>

</body>
</html>
