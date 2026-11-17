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

// Busca um usuário pelo ID. Retorna um array ou null.
function buscarUsuarioPorId($conexao, $id)
{
    $sql = "SELECT * FROM usuario WHERE id = ?";
    $stmt = mysqli_prepare($conexao, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $resultado = mysqli_stmt_get_result($stmt);

    return mysqli_fetch_assoc($resultado);
}

// Atualiza nome, e-mail e telefone do usuário
function atualizarUsuario($conexao, $id, $nome, $email, $telefone)
{
    $sql = "UPDATE usuario SET nome = ?, email = ?, telefone = ? WHERE id = ?";
    $stmt = mysqli_prepare($conexao, $sql);
    mysqli_stmt_bind_param($stmt, "sssi", $nome, $email, $telefone, $id);

    return mysqli_stmt_execute($stmt);
}

// Exclui um usuário.
// As denúncias e comentários dele continuam no sistema,
// mas ficam sem autor (o banco coloca NULL no usuario_id).
function excluirUsuario($conexao, $id)
{
    $sql = "DELETE FROM usuario WHERE id = ?";
    $stmt = mysqli_prepare($conexao, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);

    return mysqli_stmt_execute($stmt);
}

// Conta quantas denúncias o usuário registrou
function contarDenunciasDoUsuario($conexao, $id)
{
    $sql = "SELECT COUNT(*) AS total FROM denuncia WHERE usuario_id = ?";
    $stmt = mysqli_prepare($conexao, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $resultado = mysqli_stmt_get_result($stmt);
    $linha = mysqli_fetch_assoc($resultado);

    return $linha['total'];
}

// Troca a senha de um usuário (a nova senha já vem criptografada)
function atualizarSenha($conexao, $id, $senhaHash)
{
    $sql = "UPDATE usuario SET senha = ? WHERE id = ?";
    $stmt = mysqli_prepare($conexao, $sql);
    mysqli_stmt_bind_param($stmt, "si", $senhaHash, $id);

    return mysqli_stmt_execute($stmt);
}

// ------------------------------------------------------------
// Administração de usuários
// ------------------------------------------------------------

// Lista os usuários com a quantidade de denúncias de cada um.
// $busca (opcional) procura no nome ou no e-mail.
function listarUsuarios($conexao, $busca)
{
    $sql = "SELECT u.id, u.nome, u.email, u.telefone, u.tipo, u.data_cadastro,
                   COUNT(d.id) AS total_denuncias
            FROM usuario u
            LEFT JOIN denuncia d ON d.usuario_id = u.id
            WHERE u.nome LIKE ? OR u.email LIKE ?
            GROUP BY u.id, u.nome, u.email, u.telefone, u.tipo, u.data_cadastro
            ORDER BY u.nome";
    $termo = '%' . $busca . '%';
    $stmt = mysqli_prepare($conexao, $sql);
    mysqli_stmt_bind_param($stmt, "ss", $termo, $termo);
    mysqli_stmt_execute($stmt);
    $resultado = mysqli_stmt_get_result($stmt);

    $lista = array();
    while ($linha = mysqli_fetch_assoc($resultado)) {
        $lista[] = $linha;
    }
    return $lista;
}

// Muda o tipo do usuário ('usuario' ou 'administrador')
function alterarTipoUsuario($conexao, $id, $tipo)
{
    $sql = "UPDATE usuario SET tipo = ? WHERE id = ?";
    $stmt = mysqli_prepare($conexao, $sql);
    mysqli_stmt_bind_param($stmt, "si", $tipo, $id);

    return mysqli_stmt_execute($stmt);
}
