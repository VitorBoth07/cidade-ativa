<?php
// ============================================================
// CategoriaController.php — Cadastro, edição e exclusão de
// categorias (somente administrador)
// ============================================================

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../includes/funcoes.php';
require_once __DIR__ . '/../models/Categoria.php';

exigirAdmin();

$conexao = conectar();

$acao = '';
if (isset($_POST['acao'])) {
    $acao = $_POST['acao'];
}

$voltar = URL_FRONTEND . 'admin-categorias.php';

// ------------------------------------------------------------
// SALVAR CATEGORIA (nova ou edição)
// Se o campo "id" vier preenchido, é edição; se vier vazio, é nova.
// ------------------------------------------------------------
if ($acao == 'salvar') {

    $id        = (int) $_POST['id'];
    $nome      = trim($_POST['nome']);
    $descricao = trim($_POST['descricao']);

    // O ícone vem do botão de opção que o administrador clicou.
    // Se não escolheu nenhum (ou veio um valor estranho), usa a etiqueta.
    $icone = 'bi-tag';
    if (isset($_POST['icone']) && isset($iconesCategoria[$_POST['icone']])) {
        $icone = $_POST['icone'];
    }

    // Verifica se já existe OUTRA categoria com o mesmo nome
    $mesmoNome = buscarCategoriaPorNome($conexao, $nome);

    $erro = '';
    if ($nome == '' || mb_strlen($nome) > 100) {
        $erro = 'Informe o nome da categoria (até 100 caracteres).';
    } elseif (mb_strlen($descricao) > 255) {
        $erro = 'A descrição deve ter no máximo 255 caracteres.';
    } elseif ($mesmoNome && $mesmoNome['id'] != $id) {
        $erro = 'Já existe uma categoria com esse nome.';
    }

    if ($erro != '') {
        definirMensagem('danger', $erro);
        if ($id > 0) {
            redirecionar($voltar . '?editar=' . $id);
        }
        redirecionar($voltar);
    }

    if ($descricao == '') {
        $descricao = null;
    }

    if ($id > 0) {
        atualizarCategoria($conexao, $id, $nome, $descricao, $icone);
        definirMensagem('success', 'Categoria atualizada!');
    } else {
        cadastrarCategoria($conexao, $nome, $descricao, $icone);
        definirMensagem('success', 'Categoria adicionada!');
    }
    redirecionar($voltar);
}

// ------------------------------------------------------------
// EXCLUIR CATEGORIA
// ------------------------------------------------------------
if ($acao == 'excluir') {

    $id = (int) $_POST['id'];

    if (excluirCategoria($conexao, $id)) {
        definirMensagem('success', 'Categoria excluída.');
    } else {
        // O banco recusa porque existem denúncias usando a categoria
        definirMensagem('danger', 'Não é possível excluir: existem denúncias nesta categoria.');
    }
    redirecionar($voltar);
}

redirecionar($voltar);
