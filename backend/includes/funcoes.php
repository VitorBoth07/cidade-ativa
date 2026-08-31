<?php
// ============================================================
// funcoes.php — Funções auxiliares usadas em várias páginas
// ============================================================

// ------------------------------------------------------------
// Segurança: escapa o texto antes de exibir no HTML.
// Impede que alguém cadastre um código HTML/JavaScript
// (ex.: <script>) e ele seja executado na página (ataque XSS).
// ENT_SUBSTITUTE: se o texto tiver algum caractere inválido,
// ele é trocado por "�" em vez de o texto inteiro sumir.
// ------------------------------------------------------------
function e($texto)
{
    return htmlspecialchars((string) $texto, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

// ------------------------------------------------------------
// Redireciona o navegador para outra página e encerra o script
// ------------------------------------------------------------
function redirecionar($url)
{
    header('Location: ' . $url);
    exit;
}

// ------------------------------------------------------------
// Mensagens de aviso (sucesso, erro...)
// A mensagem fica guardada na sessão e é exibida uma única vez
// na próxima página (pelo arquivo frontend/partials/mensagem.php).
// $tipo pode ser: success, danger, warning ou info
// ------------------------------------------------------------
function definirMensagem($tipo, $texto)
{
    $_SESSION['mensagem'] = array(
        'tipo'  => $tipo,
        'texto' => $texto
    );
}

// ------------------------------------------------------------
// Controle de acesso
// ------------------------------------------------------------

// Retorna true se existe um usuário logado
function usuarioLogado()
{
    return isset($_SESSION['usuario_id']);
}

// Retorna true se o usuário logado é administrador
function ehAdmin()
{
    return usuarioLogado() && $_SESSION['usuario_tipo'] == 'administrador';
}

// Usado no topo das páginas que exigem login
function exigirLogin()
{
    if (!usuarioLogado()) {
        definirMensagem('warning', 'Faça login para acessar esta página.');
        redirecionar(URL_FRONTEND . 'login.php');
    }
}

// Usado no topo das páginas do painel administrativo
function exigirAdmin()
{
    if (!ehAdmin()) {
        definirMensagem('danger', 'Acesso restrito ao administrador.');
        redirecionar(URL_FRONTEND . 'index.php');
    }
}

// ------------------------------------------------------------
// Formatação de datas
// Transforma "2026-06-10 14:32:00" em "10 jun. 2026"
// ------------------------------------------------------------
function formatarData($data)
{
    $meses = array('', 'jan.', 'fev.', 'mar.', 'abr.', 'mai.', 'jun.',
                   'jul.', 'ago.', 'set.', 'out.', 'nov.', 'dez.');

    $timestamp = strtotime($data);
    $dia = date('j', $timestamp);
    $mes = $meses[(int) date('n', $timestamp)];
    $ano = date('Y', $timestamp);

    return $dia . ' ' . $mes . ' ' . $ano;
}

// Transforma "2026-06-10 14:32:00" em "10 jun. 2026 • 14:32"
function formatarDataHora($data)
{
    return formatarData($data) . ' &bull; ' . date('H:i', strtotime($data));
}

// ------------------------------------------------------------
// Retorna a classe CSS do badge de acordo com o status
// (as classes estão definidas no style.css)
// ------------------------------------------------------------
function classeStatus($statusId)
{
    if ($statusId == STATUS_PENDENTE) {
        return 'badge-pendente';
    } elseif ($statusId == STATUS_EM_ANALISE) {
        return 'badge-analise';
    } elseif ($statusId == STATUS_EM_ANDAMENTO) {
        return 'badge-andamento';
    } elseif ($statusId == STATUS_RESOLVIDA) {
        return 'badge-resolvido';
    } else {
        return 'badge-removida';
    }
}
