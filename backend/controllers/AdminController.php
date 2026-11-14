<?php
// ============================================================
// AdminController.php — Ações do painel administrativo
// (moderação das denúncias)
// ============================================================

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../includes/funcoes.php';
require_once __DIR__ . '/../models/Denuncia.php';

// Todas as ações deste arquivo são exclusivas do administrador
exigirAdmin();

$conexao = conectar();

$acao = '';
if (isset($_POST['acao'])) {
    $acao = $_POST['acao'];
}

// ------------------------------------------------------------
// Para onde voltar depois da ação: a lista do painel ou a página
// de detalhes da denúncia (o formulário informa no campo "voltar")
// ------------------------------------------------------------
function enderecoDeVolta($denunciaId)
{
    if (isset($_POST['voltar']) && $_POST['voltar'] == 'detalhe') {
        return URL_FRONTEND . 'denuncia.php?id=' . $denunciaId;
    }
    return URL_FRONTEND . 'admin-denuncias.php';
}

// ------------------------------------------------------------
// ALTERAR STATUS DE UMA DENÚNCIA
// Toda mudança fica registrada no histórico com o administrador
// responsável e a observação (motivo).
// ------------------------------------------------------------
if ($acao == 'alterar_status') {

    $denunciaId = (int) $_POST['denuncia_id'];
    $statusId   = (int) $_POST['status_id'];
    $observacao = trim($_POST['observacao']);

    $denuncia = buscarDenunciaPorId($conexao, $denunciaId);

    if (!$denuncia) {
        definirMensagem('danger', 'Denúncia não encontrada.');
        redirecionar(URL_FRONTEND . 'admin-denuncias.php');
    }
    if ($statusId < STATUS_PENDENTE || $statusId > STATUS_REMOVIDA) {
        definirMensagem('danger', 'Status inválido.');
        redirecionar(enderecoDeVolta($denunciaId));
    }
    if ($statusId == $denuncia['status_id']) {
        definirMensagem('info', 'A denúncia já está com esse status.');
        redirecionar(enderecoDeVolta($denunciaId));
    }
    if (mb_strlen($observacao) > 255) {
        definirMensagem('danger', 'A observação deve ter no máximo 255 caracteres.');
        redirecionar(enderecoDeVolta($denunciaId));
    }

    // Observação é opcional
    if ($observacao == '') {
        $observacao = null;
    }

    atualizarStatus($conexao, $denunciaId, $statusId);
    registrarHistorico($conexao, $denunciaId, $statusId, $_SESSION['usuario_id'], $observacao);

    definirMensagem('success', 'Status da denúncia #' . $denunciaId . ' atualizado.');
    redirecionar(enderecoDeVolta($denunciaId));
}

// ------------------------------------------------------------
// REMOVER DENÚNCIA FALSA
// A denúncia NÃO é apagada: recebe o status "Removida", some das
// listas públicas e o histórico guarda quem removeu e por quê.
// ------------------------------------------------------------
if ($acao == 'remover') {

    $denunciaId = (int) $_POST['denuncia_id'];
    $denuncia = buscarDenunciaPorId($conexao, $denunciaId);

    if (!$denuncia || $denuncia['status_id'] == STATUS_REMOVIDA) {
        definirMensagem('warning', 'Esta denúncia não pode ser removida.');
        redirecionar(URL_FRONTEND . 'admin-denuncias.php');
    }

    atualizarStatus($conexao, $denunciaId, STATUS_REMOVIDA);
    registrarHistorico($conexao, $denunciaId, STATUS_REMOVIDA, $_SESSION['usuario_id'],
                       'Removida pela moderação: denúncia falsa ou inadequada');

    definirMensagem('success', 'Denúncia #' . $denunciaId . ' marcada como removida.');
    redirecionar(enderecoDeVolta($denunciaId));
}

redirecionar(URL_FRONTEND . 'admin-dashboard.php');
