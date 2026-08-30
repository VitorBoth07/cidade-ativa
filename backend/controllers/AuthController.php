<?php
// ============================================================
// AuthController.php — Cadastro, login, logout e senha
// Recebe os formulários das páginas de autenticação.
// O campo "acao" informa qual operação deve ser feita.
// ============================================================

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../includes/funcoes.php';
require_once __DIR__ . '/../models/Usuario.php';

$conexao = conectar();

// A ação pode vir por POST (formulários) ou GET (links)
$acao = '';
if (isset($_POST['acao'])) {
    $acao = $_POST['acao'];
} elseif (isset($_GET['acao'])) {
    $acao = $_GET['acao'];
}

// ------------------------------------------------------------
// CADASTRO DE USUÁRIO
// ------------------------------------------------------------
if ($acao == 'cadastrar') {

    // Lê os campos do formulário (trim remove espaços das pontas)
    $nome      = trim($_POST['nome']);
    $email     = trim($_POST['email']);
    $telefone  = trim($_POST['telefone']);
    $senha     = $_POST['senha'];
    $confirmar = $_POST['confirmar'];

    // Validação: verifica um campo de cada vez
    $erro = '';
    if ($nome == '') {
        $erro = 'Informe seu nome.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erro = 'Informe um e-mail válido.';
    } elseif (strlen($telefone) > 20) {
        $erro = 'Telefone inválido.';
    } elseif (strlen($senha) < 6) {
        $erro = 'A senha deve ter no mínimo 6 caracteres.';
    } elseif ($senha != $confirmar) {
        $erro = 'As senhas não coincidem.';
    } elseif (!isset($_POST['termos'])) {
        $erro = 'Você precisa concordar com os Termos de Uso.';
    } elseif (buscarUsuarioPorEmail($conexao, $email)) {
        $erro = 'Este e-mail já está cadastrado.';
    }

    if ($erro != '') {
        definirMensagem('danger', $erro);
        redirecionar(URL_FRONTEND . 'cadastro.php');
    }

    // Telefone é opcional: se ficou vazio, grava NULL no banco
    if ($telefone == '') {
        $telefone = null;
    }

    // Criptografa a senha antes de salvar (nunca salvar a senha pura!)
    $senhaHash = password_hash($senha, PASSWORD_DEFAULT);

    if (cadastrarUsuario($conexao, $nome, $email, $senhaHash, $telefone)) {
        definirMensagem('success', 'Cadastro realizado com sucesso! Faça login para continuar.');
        redirecionar(URL_FRONTEND . 'login.php');
    } else {
        definirMensagem('danger', 'Erro ao cadastrar. Tente novamente.');
        redirecionar(URL_FRONTEND . 'cadastro.php');
    }
}

// ------------------------------------------------------------
// LOGIN
// ------------------------------------------------------------
if ($acao == 'login') {

    $email = trim($_POST['email']);
    $senha = $_POST['senha'];

    $usuario = buscarUsuarioPorEmail($conexao, $email);

    // password_verify compara a senha digitada com o hash salvo no banco.
    // A mensagem de erro é a mesma nos dois casos para não revelar
    // se o e-mail existe ou não no sistema.
    if (!$usuario || !password_verify($senha, $usuario['senha'])) {
        definirMensagem('danger', 'E-mail ou senha incorretos.');
        redirecionar(URL_FRONTEND . 'login.php');
    }

    // Gera um novo ID de sessão (proteção contra roubo de sessão)
    session_regenerate_id(true);

    // Guarda na sessão os dados do usuário logado
    $_SESSION['usuario_id']   = $usuario['id'];
    $_SESSION['usuario_nome'] = $usuario['nome'];
    $_SESSION['usuario_tipo'] = $usuario['tipo'];

    definirMensagem('success', 'Bem-vindo(a), ' . $usuario['nome'] . '!');

    // Administrador vai para o painel; usuário comum vai para o início
    if ($usuario['tipo'] == 'administrador') {
        redirecionar(URL_FRONTEND . 'admin-dashboard.php');
    } else {
        redirecionar(URL_FRONTEND . 'index.php');
    }
}

// ------------------------------------------------------------
// LOGOUT
// ------------------------------------------------------------
if ($acao == 'logout') {

    // Apaga todos os dados da sessão e encerra
    $_SESSION = array();
    session_destroy();

    // Inicia uma sessão nova e vazia só para mostrar o aviso
    session_start();
    definirMensagem('info', 'Você saiu da sua conta.');
    redirecionar(URL_FRONTEND . 'login.php');
}

// Se nenhuma ação conhecida foi enviada, volta para o início
redirecionar(URL_FRONTEND . 'index.php');
