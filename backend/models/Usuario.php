<?php
// ============================================================
// Usuario.php — Funções que acessam a tabela "usuario"
// Todas as consultas usam "prepared statements" (mysqli_prepare):
// os valores são enviados separados do SQL, o que impede
// ataques de SQL Injection.
// ============================================================

// Busca um usuário pelo e-mail.
// Retorna um array com os dados ou null se não encontrar.
function buscarUsuarioPorEmail($conexao, $email)
{
    $sql = "SELECT * FROM usuario WHERE email = ?";
    $stmt = mysqli_prepare($conexao, $sql);
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $resultado = mysqli_stmt_get_result($stmt);

    return mysqli_fetch_assoc($resultado);
}

// Cadastra um novo usuário comum.
// A senha já deve chegar criptografada (password_hash).
// Retorna true se deu certo.
function cadastrarUsuario($conexao, $nome, $email, $senhaHash, $telefone)
{
    $sql = "INSERT INTO usuario (nome, email, senha, telefone, tipo) VALUES (?, ?, ?, ?, 'usuario')";
    $stmt = mysqli_prepare($conexao, $sql);
    mysqli_stmt_bind_param($stmt, "ssss", $nome, $email, $senhaHash, $telefone);

    return mysqli_stmt_execute($stmt);
}

// Troca a senha de um usuário (a nova senha já vem criptografada)
function atualizarSenha($conexao, $id, $senhaHash)
{
    $sql = "UPDATE usuario SET senha = ? WHERE id = ?";
    $stmt = mysqli_prepare($conexao, $sql);
    mysqli_stmt_bind_param($stmt, "si", $senhaHash, $id);

    return mysqli_stmt_execute($stmt);
}
