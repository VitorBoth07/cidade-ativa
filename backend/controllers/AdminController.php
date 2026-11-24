<?php
// ============================================================
// AdminController.php — Ações do painel administrativo
// (moderação das denúncias)
// ============================================================

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../includes/funcoes.php';
require_once __DIR__ . '/../models/Denuncia.php';
require_once __DIR__ . '/../models/Usuario.php';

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

    // Sair de "Pendente" é a aprovação: a denúncia passa a ser pública
    if ($denuncia['status_id'] == STATUS_PENDENTE && $statusId != STATUS_REMOVIDA) {
        definirMensagem('success', 'Denúncia #' . $denunciaId . ' aprovada: agora ela está pública.');
    } else {
        definirMensagem('success', 'Status da denúncia #' . $denunciaId . ' atualizado.');
    }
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

// ------------------------------------------------------------
// ALTERAR TIPO DE UM USUÁRIO (usuário comum <-> administrador)
// ------------------------------------------------------------
if ($acao == 'alterar_tipo') {

    $usuarioId = (int) $_POST['usuario_id'];
    $tipo      = $_POST['tipo'];

    // O administrador não pode tirar o próprio acesso
    if ($usuarioId == $_SESSION['usuario_id']) {
        definirMensagem('warning', 'Você não pode alterar o seu próprio tipo de conta.');
        redirecionar(URL_FRONTEND . 'admin-usuarios.php');
    }
    if ($tipo != 'usuario' && $tipo != 'administrador') {
        definirMensagem('danger', 'Tipo de usuário inválido.');
        redirecionar(URL_FRONTEND . 'admin-usuarios.php');
    }

    $usuario = buscarUsuarioPorId($conexao, $usuarioId);
    if (!$usuario) {
        definirMensagem('danger', 'Usuário não encontrado.');
        redirecionar(URL_FRONTEND . 'admin-usuarios.php');
    }

    alterarTipoUsuario($conexao, $usuarioId, $tipo);

    if ($tipo == 'administrador') {
        definirMensagem('success', $usuario['nome'] . ' agora é administrador.');
    } else {
        definirMensagem('success', $usuario['nome'] . ' agora é usuário comum.');
    }
    redirecionar(URL_FRONTEND . 'admin-usuarios.php');
}

// ------------------------------------------------------------
// EXCLUIR USUÁRIO
// As denúncias e comentários dele continuam no sistema, sem autor.
// ------------------------------------------------------------
if ($acao == 'excluir_usuario') {

    $usuarioId = (int) $_POST['usuario_id'];

    if ($usuarioId == $_SESSION['usuario_id']) {
        definirMensagem('warning', 'Você não pode excluir a sua própria conta.');
        redirecionar(URL_FRONTEND . 'admin-usuarios.php');
    }

    $usuario = buscarUsuarioPorId($conexao, $usuarioId);
    if (!$usuario) {
        definirMensagem('danger', 'Usuário não encontrado.');
        redirecionar(URL_FRONTEND . 'admin-usuarios.php');
    }

    excluirUsuario($conexao, $usuarioId);

    definirMensagem('success', 'Usuário ' . $usuario['nome'] . ' excluído.');
    redirecionar(URL_FRONTEND . 'admin-usuarios.php');
}

redirecionar(URL_FRONTEND . 'admin-dashboard.php');
