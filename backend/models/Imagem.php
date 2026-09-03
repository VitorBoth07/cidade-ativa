<?php
// ============================================================
// Imagem.php — Funções que acessam a tabela "imagem"
// O arquivo da foto fica em backend/uploads; no banco
// guardamos só o nome do arquivo (coluna "caminho").
// ============================================================

// Busca o nome do arquivo da primeira foto de uma denúncia
// (usada nos cards da página inicial). Retorna '' se não houver foto.
function buscarPrimeiraFoto($conexao, $denunciaId)
{
    $sql = "SELECT caminho FROM imagem WHERE denuncia_id = ? ORDER BY id LIMIT 1";
    $stmt = mysqli_prepare($conexao, $sql);
    mysqli_stmt_bind_param($stmt, "i", $denunciaId);
    mysqli_stmt_execute($stmt);
    $resultado = mysqli_stmt_get_result($stmt);
    $linha = mysqli_fetch_assoc($resultado);

    if ($linha) {
        return $linha['caminho'];
    }
    return '';
}

// Registra no banco uma foto já salva na pasta uploads
function inserirImagem($conexao, $caminho, $denunciaId)
{
    $sql = "INSERT INTO imagem (caminho, denuncia_id) VALUES (?, ?)";
    $stmt = mysqli_prepare($conexao, $sql);
    mysqli_stmt_bind_param($stmt, "si", $caminho, $denunciaId);

    return mysqli_stmt_execute($stmt);
}

// Lista as fotos de uma denúncia
function listarImagens($conexao, $denunciaId)
{
    $sql = "SELECT * FROM imagem WHERE denuncia_id = ? ORDER BY id";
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
