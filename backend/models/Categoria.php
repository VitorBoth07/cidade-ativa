<?php
// ============================================================
// Categoria.php — Funções que acessam a tabela "categoria"
// ============================================================

// Lista todas as categorias em ordem alfabética.
// Retorna um array de categorias (cada uma é um array).
function listarCategorias($conexao)
{
    $sql = "SELECT * FROM categoria ORDER BY nome";
    $resultado = mysqli_query($conexao, $sql);

    $categorias = array();
    while ($linha = mysqli_fetch_assoc($resultado)) {
        $categorias[] = $linha;
    }
    return $categorias;
}

// Busca uma categoria pelo ID. Retorna um array ou null.
function buscarCategoriaPorId($conexao, $id)
{
    $sql = "SELECT * FROM categoria WHERE id = ?";
    $stmt = mysqli_prepare($conexao, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $resultado = mysqli_stmt_get_result($stmt);

    return mysqli_fetch_assoc($resultado);
}

// Lista as categorias com a quantidade de denúncias de cada uma
function listarCategoriasComTotal($conexao)
{
    $sql = "SELECT c.*, COUNT(d.id) AS total_denuncias
            FROM categoria c
            LEFT JOIN denuncia d ON d.categoria_id = c.id
            GROUP BY c.id, c.nome, c.descricao, c.icone
            ORDER BY c.nome";
    $resultado = mysqli_query($conexao, $sql);

    $lista = array();
    while ($linha = mysqli_fetch_assoc($resultado)) {
        $lista[] = $linha;
    }
    return $lista;
}

// Busca uma categoria pelo nome (para não cadastrar nomes repetidos)
function buscarCategoriaPorNome($conexao, $nome)
{
    $sql = "SELECT * FROM categoria WHERE nome = ?";
    $stmt = mysqli_prepare($conexao, $sql);
    mysqli_stmt_bind_param($stmt, "s", $nome);
    mysqli_stmt_execute($stmt);
    $resultado = mysqli_stmt_get_result($stmt);

    return mysqli_fetch_assoc($resultado);
}

// Cadastra uma nova categoria
function cadastrarCategoria($conexao, $nome, $descricao, $icone)
{
    $sql = "INSERT INTO categoria (nome, descricao, icone) VALUES (?, ?, ?)";
    $stmt = mysqli_prepare($conexao, $sql);
    mysqli_stmt_bind_param($stmt, "sss", $nome, $descricao, $icone);

    return mysqli_stmt_execute($stmt);
}

// Atualiza uma categoria existente
function atualizarCategoria($conexao, $id, $nome, $descricao, $icone)
{
    $sql = "UPDATE categoria SET nome = ?, descricao = ?, icone = ? WHERE id = ?";
    $stmt = mysqli_prepare($conexao, $sql);
    mysqli_stmt_bind_param($stmt, "sssi", $nome, $descricao, $icone, $id);

    return mysqli_stmt_execute($stmt);
}

// Exclui uma categoria.
// Retorna false se ela estiver sendo usada por alguma denúncia
// (o banco não deixa apagar por causa da chave estrangeira).
function excluirCategoria($conexao, $id)
{
    $sql = "DELETE FROM categoria WHERE id = ?";
    $stmt = mysqli_prepare($conexao, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);

    return mysqli_stmt_execute($stmt);
}
