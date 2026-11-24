# Cidade Ativa

Plataforma web de **denúncias comunitárias**: cidadãos registram problemas urbanos (buracos, iluminação quebrada, lixo acumulado, vazamentos...) e acompanham a resolução, enquanto a administração modera as denúncias e atualiza o andamento.

Projeto acadêmico desenvolvido com **PHP procedural**, sem frameworks.

## Tecnologias

| Tecnologia | Uso |
|---|---|
| HTML e CSS | Estrutura e estilo das páginas |
| JavaScript | Interações simples (validação, preview de fotos, localização) |
| PHP 8.2 | Backend (procedural, sem orientação a objetos) |
| MySQL 8 | Banco de dados |
| Apache | Servidor web |
| Docker | Ambiente pronto, sem instalar PHP e MySQL na máquina |

Os ícones vêm do Bootstrap Icons (via CDN).

## Como executar

Pré-requisito: [Docker Desktop](https://www.docker.com/products/docker-desktop/) instalado e aberto.

```bash
# 1. Crie o arquivo de configuração a partir do exemplo
cp .env.example .env

# 2. Suba os containers (PHP/Apache + MySQL)
docker compose up -d --build
```

Acesse **http://localhost:8080**.

Na primeira execução, o MySQL leva alguns segundos para criar o banco com os arquivos de `database/init`. Se a página mostrar erro de conexão, aguarde um pouco e recarregue.

Para encerrar:

```bash
docker compose down
```

Os dados continuam salvos. Para **apagar o banco e recriá-lo do zero** com os dados iniciais:

```bash
docker compose down -v
docker compose up -d
```

### Contas de teste

| Perfil | E-mail | Senha |
|---|---|---|
| Administrador | admin@cidade.gov.br | admin123 |
| Usuário | joao@email.com | 123456 |
| Usuário | maria@email.com | 123456 |

## Funcionalidades

**Aprovação das denúncias:** toda denúncia nova nasce com o status "Pendente", que significa *aguardando aprovação*. Enquanto estiver Pendente, ela não aparece para o público (nem na lista, nem nos números, nem nos filtros) e os detalhes só abrem para o autor e para o administrador. Ela fica pública quando o administrador aprova, mudando o status para "Em análise".

**Visitante (sem login)**
- Ver as denúncias já aprovadas, filtrar por categoria, status e bairro, e ordenar
- Ver os detalhes: fotos, histórico de status, mapa e comentários

**Usuário autenticado**
- Cadastro, login, logout e recuperação de senha (e-mail + telefone cadastrado)
- Registrar denúncias com até 5 fotos e localização opcional (botão "Usar minha localização"); a denúncia fica aguardando aprovação
- Comentar em denúncias
- Acompanhar as próprias denúncias, com aviso das que aguardam aprovação, e editar ou excluir enquanto estiverem "Pendente"
- Editar perfil, trocar a senha e excluir a conta

**Administrador**
- Dashboard com totais, gráfico por mês e por categoria, e destaque das denúncias aguardando aprovação
- Aprovar denúncias novas (botão "Aprovar", campo de status ou detalhes), com registro no histórico
- Alterar o status das denúncias, com observação registrada no histórico
- Remover denúncias falsas: elas recebem o status "Removida", saem da lista pública e o histórico mostra qual administrador removeu
- Cadastrar, editar e excluir categorias, escolhendo o ícone numa lista pronta
- Listar usuários, promover a administrador e excluir contas

## Estrutura de pastas

```
cidade-ativa/
├── backend/
│   ├── config/        config.php (configurações e sessão) e Database.php (conexão)
│   ├── includes/      funcoes.php (funções auxiliares: login, mensagens, datas, upload)
│   ├── controllers/   recebem os formulários (POST) e decidem o que fazer
│   ├── models/        funções com as consultas SQL de cada tabela
│   ├── uploads/       fotos enviadas pelos usuários
│   └── .htaccess      bloqueia o acesso direto às pastas internas
├── frontend/
│   ├── *.php          páginas do site
│   ├── partials/      partes repetidas (menu, rodapé, mensagens)
│   ├── css/  js/  img/
├── database/init/     01-schema.sql (tabelas) e 02-seed.sql (dados iniciais)
├── docker/apache/     configuração do Apache
├── Dockerfile
└── docker-compose.yml
```

### Como uma ação funciona

Exemplo: cadastrar uma denúncia.

1. A página `frontend/nova-denuncia.php` mostra o formulário.
2. O formulário envia os dados (POST) para `backend/controllers/DenunciaController.php` com o campo `acao = cadastrar`.
3. O controller valida os campos e chama funções do model `backend/models/Denuncia.php`, que executam o SQL.
4. O controller guarda uma mensagem na sessão e redireciona de volta para uma página, que exibe o aviso.

## Banco de dados

Tabelas: `usuario`, `categoria`, `status_denuncia`, `denuncia`, `imagem`, `comentario` e `historico_status`.

- `historico_status` registra cada mudança de status, com quem fez (cidadão ou administrador), quando e uma observação.
- `denuncia` guarda latitude e longitude opcionais para exibir o mapa.
- Se um usuário é excluído, as denúncias e comentários dele continuam no sistema, sem autor.

## Segurança

- Senhas guardadas com `password_hash()` e conferidas com `password_verify()`
- Todas as consultas usam *prepared statements* (`mysqli_prepare`), contra SQL Injection
- Todo texto exibido passa por `htmlspecialchars()`, contra XSS
- Validação dos formulários no navegador e novamente no servidor
- Upload aceita só imagens reais (PNG, JPG, WEBP), com até 5 MB, e a pasta de uploads não executa PHP
- Páginas restritas conferem o login e o tipo de usuário
