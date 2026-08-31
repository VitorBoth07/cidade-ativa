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

// ------------------------------------------------------------
// RECUPERAÇÃO DE SENHA — PASSO 1: conferir e-mail e telefone
// Como o projeto não envia e-mails, a identidade é confirmada
// pelo telefone informado no cadastro.
// ------------------------------------------------------------
if ($acao == 'verificar_recuperacao') {

    $email    = trim($_POST['email']);
    $telefone = trim($_POST['telefone']);

    $usuario = buscarUsuarioPorEmail($conexao, $email);

    // Usuário existe, mas não cadastrou telefone: não há como confirmar
    if ($usuario && $usuario['telefone'] == null) {
        definirMensagem('warning', 'Esta conta não possui telefone cadastrado. Entre em contato com o administrador.');
        redirecionar(URL_FRONTEND . 'recuperar-senha.php');
    }

    // Compara só os números do telefone: str_replace apaga parênteses,
    // espaços, traços e pontos. Ex.: "(51) 99999-1234" vira "51999991234"
    $simbolos = array('(', ')', ' ', '-', '.');
    $telefoneDigitado  = str_replace($simbolos, '', $telefone);
    $telefoneCadastrado = '';
    if ($usuario) {
        $telefoneCadastrado = str_replace($simbolos, '', $usuario['telefone']);
    }

    if (!$usuario || $telefoneDigitado == '' || $telefoneDigitado != $telefoneCadastrado) {
        definirMensagem('danger', 'E-mail ou telefone não conferem.');
        redirecionar(URL_FRONTEND . 'recuperar-senha.php');
    }

    // Dados conferem: guarda na sessão qual usuário pode trocar a senha
    $_SESSION['recuperar_id'] = $usuario['id'];
    redirecionar(URL_FRONTEND . 'recuperar-senha.php');
}

// ------------------------------------------------------------
// RECUPERAÇÃO DE SENHA — PASSO 2: gravar a nova senha
// ------------------------------------------------------------
if ($acao == 'redefinir_senha') {

    // Só pode chegar aqui quem passou pelo passo 1
    if (!isset($_SESSION['recuperar_id'])) {
        redirecionar(URL_FRONTEND . 'recuperar-senha.php');
    }

    $senha     = $_POST['senha'];
    $confirmar = $_POST['confirmar'];

    if (strlen($senha) < 6) {
        definirMensagem('danger', 'A senha deve ter no mínimo 6 caracteres.');
        redirecionar(URL_FRONTEND . 'recuperar-senha.php');
    }
    if ($senha != $confirmar) {
        definirMensagem('danger', 'As senhas não coincidem.');
        redirecionar(URL_FRONTEND . 'recuperar-senha.php');
    }

    $senhaHash = password_hash($senha, PASSWORD_DEFAULT);
    atualizarSenha($conexao, $_SESSION['recuperar_id'], $senhaHash);

    // Terminou: remove a autorização da sessão
    unset($_SESSION['recuperar_id']);

    definirMensagem('success', 'Senha alterada com sucesso! Faça login com a nova senha.');
    redirecionar(URL_FRONTEND . 'login.php');
}

// ------------------------------------------------------------
// PERFIL — atualizar nome, e-mail e telefone
// ------------------------------------------------------------
if ($acao == 'atualizar_perfil') {

    exigirLogin();
    $id = $_SESSION['usuario_id'];

    $nome     = trim($_POST['nome']);
    $email    = trim($_POST['email']);
    $telefone = trim($_POST['telefone']);

    // Verifica se o e-mail já pertence a OUTRA pessoa
    $donoDoEmail = buscarUsuarioPorEmail($conexao, $email);

    $erro = '';
    if ($nome == '') {
        $erro = 'O nome é obrigatório.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erro = 'Informe um e-mail válido.';
    } elseif (strlen($telefone) > 20) {
        $erro = 'Telefone inválido.';
    } elseif ($donoDoEmail && $donoDoEmail['id'] != $id) {
        $erro = 'Este e-mail já está sendo usado por outra conta.';
    }

    if ($erro != '') {
        definirMensagem('danger', $erro);
        redirecionar(URL_FRONTEND . 'perfil.php');
    }

    if ($telefone == '') {
        $telefone = null;
    }

    atualizarUsuario($conexao, $id, $nome, $email, $telefone);

    // Atualiza o nome que aparece na barra de navegação
    $_SESSION['usuario_nome'] = $nome;

    definirMensagem('success', 'Informações salvas com sucesso!');
    redirecionar(URL_FRONTEND . 'perfil.php');
}

// ------------------------------------------------------------
// PERFIL — alterar senha (exige a senha atual)
// ------------------------------------------------------------
if ($acao == 'alterar_senha') {

    exigirLogin();
    $usuario = buscarUsuarioPorId($conexao, $_SESSION['usuario_id']);

    $senhaAtual = $_POST['senha_atual'];
    $novaSenha  = $_POST['nova_senha'];
    $confirmar  = $_POST['confirmar_senha'];

    $erro = '';
    if (!password_verify($senhaAtual, $usuario['senha'])) {
        $erro = 'A senha atual está incorreta.';
    } elseif (strlen($novaSenha) < 6) {
        $erro = 'A nova senha deve ter no mínimo 6 caracteres.';
    } elseif ($novaSenha != $confirmar) {
        $erro = 'As senhas não coincidem.';
    }

    if ($erro != '') {
        definirMensagem('danger', $erro);
        redirecionar(URL_FRONTEND . 'perfil.php');
    }

    atualizarSenha($conexao, $usuario['id'], password_hash($novaSenha, PASSWORD_DEFAULT));

    definirMensagem('success', 'Senha alterada com sucesso!');
    redirecionar(URL_FRONTEND . 'perfil.php');
}

// ------------------------------------------------------------
// PERFIL — excluir a própria conta
// ------------------------------------------------------------
if ($acao == 'excluir_conta') {

    exigirLogin();

    // O administrador não pode se excluir (o sistema ficaria sem admin)
    if (ehAdmin()) {
        definirMensagem('warning', 'Administradores não podem excluir a própria conta.');
        redirecionar(URL_FRONTEND . 'perfil.php');
    }

    excluirUsuario($conexao, $_SESSION['usuario_id']);

    // Encerra a sessão, igual ao logout
    $_SESSION = array();
    session_destroy();
    session_start();
    definirMensagem('info', 'Sua conta foi excluída.');
    redirecionar(URL_FRONTEND . 'login.php');
}

// Se nenhuma ação conhecida foi enviada, volta para o início
redirecionar(URL_FRONTEND . 'index.php');
