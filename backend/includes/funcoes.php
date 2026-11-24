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

// Diz se o usuário atual pode ver uma denúncia.
// Denúncia Pendente ainda aguarda a aprovação do administrador:
// só o autor e o administrador podem vê-la.
function podeVerDenuncia($denuncia)
{
    if ($denuncia['status_id'] != STATUS_PENDENTE) {
        return true;
    }
    if (ehAdmin()) {
        return true;
    }
    return usuarioLogado() && $denuncia['usuario_id'] == $_SESSION['usuario_id'];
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

// Retorna a cor do status (usada na bolinha da linha do tempo)
function corStatus($statusId)
{
    if ($statusId == STATUS_PENDENTE) {
        return 'var(--warning)';
    } elseif ($statusId == STATUS_EM_ANALISE) {
        return 'var(--primary)';
    } elseif ($statusId == STATUS_EM_ANDAMENTO) {
        return '#0369A1';
    } elseif ($statusId == STATUS_RESOLVIDA) {
        return 'var(--success)';
    } else {
        return 'var(--danger)';
    }
}

// ------------------------------------------------------------
// Upload de fotos
// O campo do formulário se chama "fotos[]" (várias fotos).
// O PHP organiza os arquivos em $_FILES['fotos'] assim:
//   $_FILES['fotos']['name'][0], $_FILES['fotos']['tmp_name'][0] ...
// Quando nenhuma foto é escolhida, o "error" vem como
// UPLOAD_ERR_NO_FILE (4).
// ------------------------------------------------------------

// Conta quantas fotos foram realmente enviadas
function contarFotosEnviadas($arquivos)
{
    $total = 0;
    for ($i = 0; $i < count($arquivos['name']); $i++) {
        if ($arquivos['error'][$i] != UPLOAD_ERR_NO_FILE) {
            $total++;
        }
    }
    return $total;
}

// Confere se as fotos enviadas são válidas.
// $quantidadeAtual = fotos que a denúncia já tem (na edição).
// Retorna uma mensagem de erro ou '' (vazio) se estiver tudo certo.
function validarFotos($arquivos, $quantidadeAtual)
{
    $tiposPermitidos = array('image/jpeg', 'image/png', 'image/webp');

    if (contarFotosEnviadas($arquivos) + $quantidadeAtual > MAX_FOTOS) {
        return 'Cada denúncia pode ter no máximo ' . MAX_FOTOS . ' fotos.';
    }

    for ($i = 0; $i < count($arquivos['name']); $i++) {

        // Pula os campos sem arquivo
        if ($arquivos['error'][$i] == UPLOAD_ERR_NO_FILE) {
            continue;
        }

        $nome = $arquivos['name'][$i];

        if ($arquivos['error'][$i] != UPLOAD_ERR_OK || $arquivos['size'][$i] > TAMANHO_MAX_FOTO) {
            return 'A foto "' . $nome . '" não pôde ser enviada. Cada foto deve ter no máximo 5 MB.';
        }

        // getimagesize lê o conteúdo do arquivo: se não for uma imagem
        // de verdade, retorna false (não basta o nome terminar em .jpg)
        $info = getimagesize($arquivos['tmp_name'][$i]);
        if ($info === false || !in_array($info['mime'], $tiposPermitidos)) {
            return 'O arquivo "' . $nome . '" não é uma imagem válida (use PNG, JPG ou WEBP).';
        }
    }

    return '';
}

// Move as fotos (já validadas) para a pasta uploads e registra no banco
function salvarFotos($conexao, $arquivos, $denunciaId)
{
    for ($i = 0; $i < count($arquivos['name']); $i++) {

        if ($arquivos['error'][$i] != UPLOAD_ERR_OK) {
            continue;
        }

        // Define a extensão pelo tipo real da imagem
        $info = getimagesize($arquivos['tmp_name'][$i]);
        if ($info['mime'] == 'image/png') {
            $extensao = 'png';
        } elseif ($info['mime'] == 'image/webp') {
            $extensao = 'webp';
        } else {
            $extensao = 'jpg';
        }

        // Nome único para não sobrescrever fotos com o mesmo nome
        $novoNome = 'denuncia' . $denunciaId . '_' . uniqid() . '_' . $i . '.' . $extensao;

        if (move_uploaded_file($arquivos['tmp_name'][$i], PASTA_UPLOADS . $novoNome)) {
            inserirImagem($conexao, $novoNome, $denunciaId);
        }
    }
}
