<?php
// ============================================================
// ComentarioController.php — Recebe os comentários enviados
// na página de detalhes da denúncia.
// ============================================================

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../includes/funcoes.php';
require_once __DIR__ . '/../models/Denuncia.php';
require_once __DIR__ . '/../models/Comentario.php';

// Só usuários logados podem comentar
exigirLogin();

$conexao = conectar();

$acao = '';
if (isset($_POST['acao'])) {
    $acao = $_POST['acao'];
}

// ------------------------------------------------------------
// NOVO COMENTÁRIO
// ------------------------------------------------------------
if ($acao == 'comentar') {

    $denunciaId = (int) $_POST['denuncia_id'];
    $texto      = trim($_POST['texto']);

    $denuncia = buscarDenunciaPorId($conexao, $denunciaId);

    // A denúncia precisa existir, não pode ter sido removida e, se ainda
    // estiver aguardando aprovação, só o autor e o admin podem comentar
    if (!$denuncia || $denuncia['status_id'] == STATUS_REMOVIDA || !podeVerDenuncia($denuncia)) {
        definirMensagem('danger', 'Não é possível comentar nesta denúncia.');
        redirecionar(URL_FRONTEND . 'index.php');
    }

    // Endereço da página da denúncia, já posicionado nos comentários
    $voltar = URL_FRONTEND . 'denuncia.php?id=' . $denunciaId . '#comentarios';

    if ($texto == '' || mb_strlen($texto) > 1000) {
        definirMensagem('danger', 'Escreva um comentário de até 1000 caracteres.');
        redirecionar($voltar);
    }

    cadastrarComentario($conexao, $texto, $_SESSION['usuario_id'], $denunciaId);

    definirMensagem('success', 'Comentário publicado!');
    redirecionar($voltar);
}

redirecionar(URL_FRONTEND . 'index.php');
