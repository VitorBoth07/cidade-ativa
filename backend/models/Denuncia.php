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

// Atualiza os dados de uma denúncia (usado quando o autor edita)
function atualizarDenuncia($conexao, $id, $titulo, $descricao, $endereco, $bairro, $latitude, $longitude, $categoriaId)
{
    $sql = "UPDATE denuncia
            SET titulo = ?, descricao = ?, endereco = ?, bairro = ?, latitude = ?, longitude = ?, categoria_id = ?
            WHERE id = ?";
    $stmt = mysqli_prepare($conexao, $sql);
    mysqli_stmt_bind_param($stmt, "ssssddii", $titulo, $descricao, $endereco, $bairro, $latitude, $longitude, $categoriaId, $id);

    return mysqli_stmt_execute($stmt);
}

// Exclui uma denúncia de vez.
// O banco apaga junto as imagens, comentários e histórico (ON DELETE CASCADE),
// mas os ARQUIVOS das fotos precisam ser apagados antes, pelo PHP.
function excluirDenuncia($conexao, $id)
{
    $sql = "DELETE FROM denuncia WHERE id = ?";
    $stmt = mysqli_prepare($conexao, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);

    return mysqli_stmt_execute($stmt);
}

// Muda o status de uma denúncia (usado pelo administrador)
function atualizarStatus($conexao, $id, $statusId)
{
    $sql = "UPDATE denuncia SET status_id = ? WHERE id = ?";
    $stmt = mysqli_prepare($conexao, $sql);
    mysqli_stmt_bind_param($stmt, "ii", $statusId, $id);

    return mysqli_stmt_execute($stmt);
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

// ------------------------------------------------------------
// Listagem e filtros
// ------------------------------------------------------------

// Lista os status cadastrados (Pendente, Em análise...)
function listarStatus($conexao)
{
    $resultado = mysqli_query($conexao, "SELECT * FROM status_denuncia ORDER BY id");

    $lista = array();
    while ($linha = mysqli_fetch_assoc($resultado)) {
        $lista[] = $linha;
    }
    return $lista;
}

// Monta a parte "WHERE" do SQL de acordo com os filtros escolhidos.
// $filtros é um array que pode ter:
//   'categorias' => array de IDs     'status' => array de IDs
//   'bairro'     => texto            'busca'  => texto (título/bairro)
//   'usuario_id' => ID do autor      'incluir_ocultas' => true/false
// Retorna um array com o SQL do WHERE e a lista de valores que vão
// no lugar de cada "?" (enviados com segurança pelo prepared statement).
function montarFiltros($filtros)
{
    $condicoes = array();
    $valores   = array();

    // Listas públicas não mostram as denúncias "ocultas":
    // - Pendente: ainda aguardando a aprovação do administrador
    // - Removida: marcada como falsa pela moderação
    // O painel do admin e Minhas Denúncias pedem 'incluir_ocultas' => true.
    if (empty($filtros['incluir_ocultas'])) {
        $condicoes[] = 'd.status_id NOT IN (' . STATUS_PENDENTE . ', ' . STATUS_REMOVIDA . ')';
    }

    // Categorias marcadas: (int) transforma cada valor em número inteiro,
    // então é seguro colocá-los direto no SQL
    if (!empty($filtros['categorias'])) {
        $ids = array();
        foreach ($filtros['categorias'] as $id) {
            $ids[] = (int) $id;
        }
        $condicoes[] = 'd.categoria_id IN (' . implode(',', $ids) . ')';
    }

    // Status marcados (mesma ideia das categorias)
    if (!empty($filtros['status'])) {
        $ids = array();
        foreach ($filtros['status'] as $id) {
            $ids[] = (int) $id;
        }
        $condicoes[] = 'd.status_id IN (' . implode(',', $ids) . ')';
    }

    // Textos digitados pelo usuário vão como "?" (prepared statement)
    if (!empty($filtros['bairro'])) {
        $condicoes[] = 'd.bairro = ?';
        $valores[] = $filtros['bairro'];
    }

    if (!empty($filtros['busca'])) {
        $condicoes[] = '(d.titulo LIKE ? OR d.bairro LIKE ?)';
        $valores[] = '%' . $filtros['busca'] . '%';
        $valores[] = '%' . $filtros['busca'] . '%';
    }

    if (!empty($filtros['usuario_id'])) {
        $condicoes[] = 'd.usuario_id = ?';
        $valores[] = $filtros['usuario_id'];
    }

    // Junta as condições com AND
    $where = '';
    if (count($condicoes) > 0) {
        $where = 'WHERE ' . implode(' AND ', $condicoes);
    }

    return array('where' => $where, 'valores' => $valores);
}

// Executa um SQL com os valores dos filtros e devolve o resultado
function executarComFiltros($conexao, $sql, $filtro)
{
    $stmt = mysqli_prepare($conexao, $sql);

    // Envia a lista de valores junto com a execução: cada valor
    // ocupa um "?" do SQL, na mesma ordem em que foi adicionado.
    mysqli_stmt_execute($stmt, $filtro['valores']);
    return mysqli_stmt_get_result($stmt);
}

// Lista denúncias com o nome da categoria, do status e do autor.
// $ordem: 'recentes', 'antigas' ou 'status'
function listarDenuncias($conexao, $filtros, $ordem, $limite, $inicio)
{
    $filtro = montarFiltros($filtros);

    if ($ordem == 'antigas') {
        $orderBy = 'd.data_criacao ASC';
    } elseif ($ordem == 'status') {
        $orderBy = 'd.status_id ASC, d.data_criacao DESC';
    } else {
        $orderBy = 'd.data_criacao DESC';
    }

    $sql = "SELECT d.*,
                   c.nome  AS categoria_nome,
                   c.icone AS categoria_icone,
                   s.nome  AS status_nome,
                   u.nome  AS autor_nome
            FROM denuncia d
            JOIN categoria c       ON c.id = d.categoria_id
            JOIN status_denuncia s ON s.id = d.status_id
            LEFT JOIN usuario u    ON u.id = d.usuario_id
            " . $filtro['where'] . "
            ORDER BY " . $orderBy . "
            LIMIT " . (int) $limite . " OFFSET " . (int) $inicio;

    $resultado = executarComFiltros($conexao, $sql, $filtro);

    $lista = array();
    while ($linha = mysqli_fetch_assoc($resultado)) {
        $lista[] = $linha;
    }
    return $lista;
}

// Conta quantas denúncias atendem aos filtros (usado na paginação)
function contarDenuncias($conexao, $filtros)
{
    $filtro = montarFiltros($filtros);
    $sql = "SELECT COUNT(*) AS total FROM denuncia d " . $filtro['where'];

    $resultado = executarComFiltros($conexao, $sql, $filtro);
    $linha = mysqli_fetch_assoc($resultado);
    return $linha['total'];
}

// ------------------------------------------------------------
// Detalhes de uma denúncia
// ------------------------------------------------------------

// Busca uma denúncia com o nome da categoria, do status e do autor.
// Retorna um array ou null se não existir.
function buscarDenunciaPorId($conexao, $id)
{
    $sql = "SELECT d.*,
                   c.nome  AS categoria_nome,
                   c.icone AS categoria_icone,
                   s.nome  AS status_nome,
                   u.nome  AS autor_nome
            FROM denuncia d
            JOIN categoria c       ON c.id = d.categoria_id
            JOIN status_denuncia s ON s.id = d.status_id
            LEFT JOIN usuario u    ON u.id = d.usuario_id
            WHERE d.id = ?";
    $stmt = mysqli_prepare($conexao, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $resultado = mysqli_stmt_get_result($stmt);

    return mysqli_fetch_assoc($resultado);
}

// Lista o histórico de status de uma denúncia (do mais antigo ao mais novo),
// com o nome de quem fez cada alteração
function listarHistorico($conexao, $denunciaId)
{
    $sql = "SELECT h.*, s.nome AS status_nome, u.nome AS usuario_nome, u.tipo AS usuario_tipo
            FROM historico_status h
            JOIN status_denuncia s ON s.id = h.status_id
            LEFT JOIN usuario u    ON u.id = h.usuario_id
            WHERE h.denuncia_id = ?
            ORDER BY h.data_alteracao ASC, h.id ASC";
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

// ------------------------------------------------------------
// Estatísticas do painel administrativo
// (denúncias removidas não entram nas contagens)
// ------------------------------------------------------------

// Quantidade de denúncias em cada mês de um ano.
// Se $somenteResolvidas for true, conta só as resolvidas.
// Retorna um array assim: array(6 => 4, 7 => 1)  (mês => quantidade)
function contarDenunciasPorMes($conexao, $ano, $somenteResolvidas)
{
    $sql = "SELECT MONTH(data_criacao) AS mes, COUNT(*) AS total
            FROM denuncia
            WHERE YEAR(data_criacao) = ? AND status_id <> " . STATUS_REMOVIDA;
    if ($somenteResolvidas) {
        $sql .= " AND status_id = " . STATUS_RESOLVIDA;
    }
    $sql .= " GROUP BY MONTH(data_criacao)";

    $stmt = mysqli_prepare($conexao, $sql);
    mysqli_stmt_bind_param($stmt, "i", $ano);
    mysqli_stmt_execute($stmt);
    $resultado = mysqli_stmt_get_result($stmt);

    $meses = array();
    while ($linha = mysqli_fetch_assoc($resultado)) {
        $meses[$linha['mes']] = $linha['total'];
    }
    return $meses;
}

// Quantidade de denúncias em cada categoria (da maior para a menor)
function contarDenunciasPorCategoria($conexao)
{
    $sql = "SELECT c.nome, c.icone, COUNT(d.id) AS total
            FROM categoria c
            LEFT JOIN denuncia d ON d.categoria_id = c.id AND d.status_id <> " . STATUS_REMOVIDA . "
            GROUP BY c.id, c.nome, c.icone
            ORDER BY total DESC, c.nome";
    $resultado = mysqli_query($conexao, $sql);

    $lista = array();
    while ($linha = mysqli_fetch_assoc($resultado)) {
        $lista[] = $linha;
    }
    return $lista;
}
