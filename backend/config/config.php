<?php
// ============================================================
// config.php — Configurações gerais do sistema
// Este arquivo é incluído no início de todas as páginas.
// ============================================================

// Inicia a sessão (usada para guardar o usuário logado e as mensagens)
session_start();

// Fuso horário de Brasília
date_default_timezone_set('America/Sao_Paulo');

// ------------------------------------------------------------
// Dados de acesso ao banco
// Os valores vêm das variáveis de ambiente definidas no arquivo .env
// (o Docker repassa essas variáveis para o container do PHP).
// ------------------------------------------------------------
define('DB_HOST', getenv('DB_HOST'));
define('DB_NAME', getenv('DB_NAME'));
define('DB_USER', getenv('DB_USER'));
define('DB_PASS', getenv('DB_PASS'));

// ------------------------------------------------------------
// Endereços usados nos links e redirecionamentos
// ------------------------------------------------------------
define('URL_FRONTEND', '/frontend/');
define('URL_UPLOADS', '/backend/uploads/');

// Pasta onde as imagens enviadas são salvas no servidor
define('PASTA_UPLOADS', __DIR__ . '/../uploads/');

// ------------------------------------------------------------
// Regras de upload de imagens
// ------------------------------------------------------------
define('MAX_FOTOS', 5);                      // fotos por denúncia
define('TAMANHO_MAX_FOTO', 5 * 1024 * 1024); // 5 MB por foto

// ------------------------------------------------------------
// IDs dos status (iguais aos cadastrados no 02-seed.sql)
// ------------------------------------------------------------
define('STATUS_PENDENTE', 1);
define('STATUS_EM_ANALISE', 2);
define('STATUS_EM_ANDAMENTO', 3);
define('STATUS_RESOLVIDA', 4);
define('STATUS_REMOVIDA', 5);

// ------------------------------------------------------------
// Bairros disponíveis nos formulários e filtros
// ------------------------------------------------------------
$bairros = array('Centro', 'Vila Nova', 'Jardim América', 'Parque Sul', 'Santa Luzia', 'Outro');

// ------------------------------------------------------------
// Ícones que o administrador pode escolher para uma categoria.
// Na tela ele só clica no ícone desejado: o sistema guarda o
// nome técnico (à esquerda) e mostra o nome amigável (à direita).
// ------------------------------------------------------------
$iconesCategoria = array(
    'bi-cone-striped'        => 'Cone (obras e vias)',
    'bi-lightbulb'           => 'Lâmpada',
    'bi-trash'               => 'Lixeira',
    'bi-droplet'             => "Gota d'água",
    'bi-tree'                => 'Árvore',
    'bi-car-front'           => 'Carro',
    'bi-bus-front'           => 'Ônibus',
    'bi-signpost'            => 'Placa',
    'bi-house'               => 'Casa',
    'bi-tools'               => 'Ferramentas',
    'bi-shield-exclamation'  => 'Segurança',
    'bi-tag'                 => 'Etiqueta (padrão)'
);
