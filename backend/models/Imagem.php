<?php
// ============================================================
// Imagem.php — Funções que acessam a tabela "imagem"
// O arquivo da foto fica em backend/uploads; no banco
// guardamos só o nome do arquivo (coluna "caminho").
// ============================================================

// Registra no banco uma foto já salva na pasta uploads
function inserirImagem($conexao, $caminho, $denunciaId)
{
    $sql = "INSERT INTO imagem (caminho, denuncia_id) VALUES (?, ?)";
    $stmt = mysqli_prepare($conexao, $sql);
    mysqli_stmt_bind_param($stmt, "si", $caminho, $denunciaId);

    return mysqli_stmt_execute($stmt);
}
