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
