<?php
// ============================================================
// Denuncia.php — Funções que acessam as tabelas "denuncia"
// e "historico_status"
// ============================================================

// Cadastra uma nova denúncia e retorna o ID gerado
// (ou 0 se der erro).
function cadastrarDenuncia($conexao, $titulo, $descricao, $endereco, $bairro, $latitude, $longitude, $usuarioId, $categoriaId, $statusId)
{
    $sql = "INSERT INTO denuncia (titulo, descricao, endereco, bairro, latitude, longitude, usuario_id, categoria_id, status_id)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($conexao, $sql);
    // s = texto, d = número decimal, i = número inteiro
    mysqli_stmt_bind_param($stmt, "ssssddiii", $titulo, $descricao, $endereco, $bairro, $latitude, $longitude, $usuarioId, $categoriaId, $statusId);

    if (mysqli_stmt_execute($stmt)) {
        // Retorna o ID que o banco gerou para a nova denúncia
        return mysqli_insert_id($conexao);
    }
    return 0;
}

// ------------------------------------------------------------
// Histórico de status
// ------------------------------------------------------------

// Registra uma mudança de status: qual status, quem fez e observação
function registrarHistorico($conexao, $denunciaId, $statusId, $usuarioId, $observacao)
{
    $sql = "INSERT INTO historico_status (denuncia_id, status_id, usuario_id, observacao) VALUES (?, ?, ?, ?)";
    $stmt = mysqli_prepare($conexao, $sql);
    mysqli_stmt_bind_param($stmt, "iiis", $denunciaId, $statusId, $usuarioId, $observacao);

    return mysqli_stmt_execute($stmt);
}
