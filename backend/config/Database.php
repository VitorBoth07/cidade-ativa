<?php
// ============================================================
// Database.php — Conexão com o banco de dados MySQL
// ============================================================

// Desliga as exceções automáticas do mysqli.
// Assim, cada consulta retorna true/false e o próprio código
// verifica com "if" se deu certo (mais fácil de entender).
mysqli_report(MYSQLI_REPORT_OFF);

// Abre a conexão com o banco e devolve o "link" da conexão.
// Uso: $conexao = conectar();
function conectar()
{
    $conexao = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

    // Se não conseguiu conectar, para tudo e mostra o erro
    if (!$conexao) {
        die('Erro ao conectar com o banco de dados: ' . mysqli_connect_error());
    }

    // Garante que os acentos sejam lidos e gravados corretamente
    mysqli_set_charset($conexao, 'utf8mb4');

    return $conexao;
}
