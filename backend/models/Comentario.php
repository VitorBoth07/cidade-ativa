<?php
// ============================================================
// Comentario.php — Funções que acessam a tabela "comentario"
// ============================================================

// Lista os comentários de uma denúncia (do mais antigo ao mais novo),
// junto com o nome e o tipo de quem escreveu
function listarComentarios($conexao, $denunciaId)
{
    $sql = "SELECT c.*, u.nome AS usuario_nome, u.tipo AS usuario_tipo
            FROM comentario c
            LEFT JOIN usuario u ON u.id = c.usuario_id
            WHERE c.denuncia_id = ?
            ORDER BY c.data_comentario ASC, c.id ASC";
    $stmt = mysqli_prepare($conexao, $sql);
    mysqli_stmt_bind_param($stmt, "i", $denunciaId);
    mysqli_stmt_execute($stmt);
    $resultado = mysqli_stmt_get_result($stmt);

    $lista = array();
    while ($linha = mysqli_fetch_assoc($resultado)) {
        $lista[] = $linha;
    }
    return $lista;
}

// Grava um novo comentário
function cadastrarComentario($conexao, $texto, $usuarioId, $denunciaId)
{
    $sql = "INSERT INTO comentario (texto, usuario_id, denuncia_id) VALUES (?, ?, ?)";
    $stmt = mysqli_prepare($conexao, $sql);
    mysqli_stmt_bind_param($stmt, "sii", $texto, $usuarioId, $denunciaId);

    return mysqli_stmt_execute($stmt);
}
