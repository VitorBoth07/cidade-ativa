<?php
// ============================================================
// DenunciaController.php — Cadastro e alteração de denúncias
// feitos pelo próprio cidadão.
// ============================================================

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../includes/funcoes.php';
require_once __DIR__ . '/../models/Denuncia.php';
require_once __DIR__ . '/../models/Categoria.php';
require_once __DIR__ . '/../models/Imagem.php';

// Todas as ações deste arquivo exigem usuário logado
exigirLogin();

$conexao = conectar();

$acao = '';
if (isset($_POST['acao'])) {
    $acao = $_POST['acao'];
}

// Fotos enviadas no campo "fotos[]". Se o campo não veio,
// usa uma lista vazia para os laços "for" não darem erro.
$fotos = array('name' => array());
if (isset($_FILES['fotos'])) {
    $fotos = $_FILES['fotos'];
}

// ------------------------------------------------------------
// Converte a latitude/longitude recebida do formulário.
// Retorna o número, ou null se estiver vazia ou fora do limite
// (latitude vai de -90 a 90 e longitude de -180 a 180).
// ------------------------------------------------------------
function lerCoordenada($valor, $limite)
{
    if ($valor == '' || !is_numeric($valor)) {
        return null;
    }
    $numero = (float) $valor;
    if ($numero < -$limite || $numero > $limite) {
        return null;
    }
    return $numero;
}

// ------------------------------------------------------------
// Valida os campos de texto da denúncia (usado no cadastro e na
// edição). Retorna a mensagem de erro ou '' se estiver tudo certo.
// ------------------------------------------------------------
// $bairros é a lista de bairros do config.php, recebida como parâmetro.
function validarDenuncia($conexao, $titulo, $categoriaId, $bairro, $endereco, $descricao, $bairros)
{
    if ($titulo == '' || mb_strlen($titulo) > 150) {
        return 'Informe um título (até 150 caracteres).';
    }
    if (!buscarCategoriaPorId($conexao, $categoriaId)) {
        return 'Selecione uma categoria válida.';
    }
    if (!in_array($bairro, $bairros)) {
        return 'Selecione um bairro válido.';
    }
    if (mb_strlen($endereco) > 255) {
        return 'O endereço deve ter no máximo 255 caracteres.';
    }
    if (mb_strlen($descricao) < 30) {
        return 'A descrição deve ter ao menos 30 caracteres.';
    }
    return '';
}

// ------------------------------------------------------------
// Busca a denúncia que o usuário quer alterar e confere as regras:
// ela precisa existir, ser DELE e ainda estar "Pendente".
// Se alguma regra falhar, mostra o aviso e volta para Minhas Denúncias.
// ------------------------------------------------------------
function buscarDenunciaEditavel($conexao, $id)
{
    $denuncia = buscarDenunciaPorId($conexao, $id);

    if (!$denuncia || $denuncia['usuario_id'] != $_SESSION['usuario_id']) {
        definirMensagem('danger', 'Você não tem permissão para alterar esta denúncia.');
        redirecionar(URL_FRONTEND . 'minhas-denuncias.php');
    }
    if ($denuncia['status_id'] != STATUS_PENDENTE) {
        definirMensagem('warning', 'Só é possível alterar denúncias com status Pendente.');
        redirecionar(URL_FRONTEND . 'denuncia.php?id=' . $id);
    }
    return $denuncia;
}

// ------------------------------------------------------------
// CADASTRAR NOVA DENÚNCIA
// ------------------------------------------------------------
if ($acao == 'cadastrar') {

    $titulo      = trim($_POST['titulo']);
    $categoriaId = (int) $_POST['categoria_id'];
    $bairro      = $_POST['bairro'];
    $endereco    = trim($_POST['endereco']);
    $descricao   = trim($_POST['descricao']);
    $latitude    = lerCoordenada($_POST['latitude'], 90);
    $longitude   = lerCoordenada($_POST['longitude'], 180);

    // Valida os textos e depois as fotos
    $erro = validarDenuncia($conexao, $titulo, $categoriaId, $bairro, $endereco, $descricao, $bairros);
    if ($erro == '') {
        $erro = validarFotos($fotos, 0);
    }

    if ($erro != '') {
        definirMensagem('danger', $erro);
        redirecionar(URL_FRONTEND . 'nova-denuncia.php');
    }

    // Endereço é opcional
    if ($endereco == '') {
        $endereco = null;
    }

    // Só guarda a localização se vieram as duas coordenadas
    if ($latitude === null || $longitude === null) {
        $latitude  = null;
        $longitude = null;
    }

    $usuarioId = $_SESSION['usuario_id'];

    // Toda denúncia nova começa como "Pendente"
    $denunciaId = cadastrarDenuncia($conexao, $titulo, $descricao, $endereco, $bairro,
                                    $latitude, $longitude, $usuarioId, $categoriaId, STATUS_PENDENTE);

    if ($denunciaId == 0) {
        definirMensagem('danger', 'Erro ao registrar a denúncia. Tente novamente.');
        redirecionar(URL_FRONTEND . 'nova-denuncia.php');
    }

    // Primeiro item do histórico: quem registrou e quando
    registrarHistorico($conexao, $denunciaId, STATUS_PENDENTE, $usuarioId, 'Denúncia registrada');

    // Salva as fotos na pasta uploads
    salvarFotos($conexao, $fotos, $denunciaId);

    // Volta para a página mostrando o cartão de sucesso
    redirecionar(URL_FRONTEND . 'nova-denuncia.php?sucesso=' . $denunciaId);
}

// ------------------------------------------------------------
// EDITAR DENÚNCIA (só o autor e só enquanto estiver Pendente)
// ------------------------------------------------------------
if ($acao == 'editar') {

    $id = (int) $_POST['id'];
    $denuncia = buscarDenunciaEditavel($conexao, $id);

    $titulo      = trim($_POST['titulo']);
    $categoriaId = (int) $_POST['categoria_id'];
    $bairro      = $_POST['bairro'];
    $endereco    = trim($_POST['endereco']);
    $descricao   = trim($_POST['descricao']);
    $latitude    = lerCoordenada($_POST['latitude'], 90);
    $longitude   = lerCoordenada($_POST['longitude'], 180);

    // Quantas fotos a denúncia já tem (para respeitar o limite)
    $fotosAtuais = count(listarImagens($conexao, $id));

    $erro = validarDenuncia($conexao, $titulo, $categoriaId, $bairro, $endereco, $descricao, $bairros);
    if ($erro == '') {
        $erro = validarFotos($fotos, $fotosAtuais);
    }

    if ($erro != '') {
        definirMensagem('danger', $erro);
        redirecionar(URL_FRONTEND . 'editar-denuncia.php?id=' . $id);
    }

    if ($endereco == '') {
        $endereco = null;
    }
    if ($latitude === null || $longitude === null) {
        $latitude  = null;
        $longitude = null;
    }

    atualizarDenuncia($conexao, $id, $titulo, $descricao, $endereco, $bairro, $latitude, $longitude, $categoriaId);
    salvarFotos($conexao, $fotos, $id);

    definirMensagem('success', 'Denúncia atualizada com sucesso!');
    redirecionar(URL_FRONTEND . 'denuncia.php?id=' . $id);
}

// ------------------------------------------------------------
// REMOVER UMA FOTO (na tela de edição)
// ------------------------------------------------------------
if ($acao == 'remover_foto') {

    $imagem = buscarImagemPorId($conexao, (int) $_POST['imagem_id']);

    if (!$imagem) {
        redirecionar(URL_FRONTEND . 'minhas-denuncias.php');
    }

    // Confere se a foto pertence a uma denúncia que o usuário pode alterar
    buscarDenunciaEditavel($conexao, $imagem['denuncia_id']);

    excluirImagem($conexao, $imagem);

    definirMensagem('success', 'Foto removida.');
    redirecionar(URL_FRONTEND . 'editar-denuncia.php?id=' . $imagem['denuncia_id']);
}

// ------------------------------------------------------------
// EXCLUIR DENÚNCIA (só o autor e só enquanto estiver Pendente)
// ------------------------------------------------------------
if ($acao == 'excluir') {

    $id = (int) $_POST['id'];
    buscarDenunciaEditavel($conexao, $id);

    // Apaga os arquivos das fotos antes de apagar a denúncia
    $imagens = listarImagens($conexao, $id);
    foreach ($imagens as $imagem) {
        excluirImagem($conexao, $imagem);
    }

    excluirDenuncia($conexao, $id);

    definirMensagem('success', 'Denúncia excluída.');
    redirecionar(URL_FRONTEND . 'minhas-denuncias.php');
}

redirecionar(URL_FRONTEND . 'index.php');
