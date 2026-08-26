-- ============================================================
-- Cidade Ativa — Dados iniciais
-- Executado logo depois do 01-schema.sql.
-- ============================================================

USE cidade_ativa;

-- Garante que os acentos sejam gravados corretamente (UTF-8)
SET NAMES utf8mb4;

-- ------------------------------------------------------------
-- Status das denúncias
-- Os IDs são fixos porque o sistema usa esses números
-- (ex.: 1 = Pendente, 5 = Removida).
-- ------------------------------------------------------------
INSERT INTO status_denuncia (id, nome) VALUES
  (1, 'Pendente'),
  (2, 'Em análise'),
  (3, 'Em andamento'),
  (4, 'Resolvida'),
  (5, 'Removida');

-- ------------------------------------------------------------
-- Categorias iniciais
-- ------------------------------------------------------------
INSERT INTO categoria (id, nome, descricao, icone) VALUES
  (1, 'Infraestrutura',     'Buracos, calçadas, semáforos e problemas nas vias públicas', 'bi-cone-striped'),
  (2, 'Iluminação Pública', 'Postes apagados, lâmpadas queimadas e fiação exposta',       'bi-lightbulb'),
  (3, 'Limpeza Urbana',     'Lixo acumulado, entulho e terrenos abandonados',             'bi-trash'),
  (4, 'Saneamento',         'Vazamentos, esgoto a céu aberto e falta de água',            'bi-droplet');

-- ------------------------------------------------------------
-- Usuários de teste
-- Senhas (criptografadas com password_hash):
--   admin@cidade.gov.br -> admin123
--   joao@email.com      -> 123456
--   maria@email.com     -> 123456
-- ------------------------------------------------------------
INSERT INTO usuario (id, nome, email, senha, telefone, tipo, data_cadastro) VALUES
  (1, 'Administrador', 'admin@cidade.gov.br',
      '$2y$10$scezxiQvm9D1mVkIB19SgOeWLDxbhFErG.6u940G2S/Ghje3k0lpS',
      NULL, 'administrador', '2026-01-05 09:00:00'),
  (2, 'João Ferreira', 'joao@email.com',
      '$2y$10$ZOsHlqeQ.G8aiyaipucpuepJqEImMs8k3Cz7.Ff0RVc3USGi4rYp2',
      '(51) 99999-1234', 'usuario', '2026-01-12 18:20:00'),
  (3, 'Maria Souza', 'maria@email.com',
      '$2y$10$ZOsHlqeQ.G8aiyaipucpuepJqEImMs8k3Cz7.Ff0RVc3USGi4rYp2',
      '(51) 98888-5678', 'usuario', '2026-02-03 10:45:00');

-- ------------------------------------------------------------
-- Denúncias de exemplo (as mesmas que apareciam no protótipo)
-- ------------------------------------------------------------
INSERT INTO denuncia (id, titulo, descricao, endereco, bairro, latitude, longitude, data_criacao, usuario_id, categoria_id, status_id) VALUES
  (1, 'Buraco profundo na Rua das Acácias prejudica motoristas',
      'Existe um buraco de aproximadamente 40 cm de diâmetro e 20 cm de profundidade na Rua das Acácias, próximo ao número 145, em frente ao mercado. O problema existe há pelo menos duas semanas e já causou danos a veículos que trafegam pelo local, além de representar risco de queda para pedestres.',
      'Rua das Acácias, 145', 'Centro', -29.6842310, -51.1281940, '2026-06-10 14:32:00', 2, 1, 1),
  (2, 'Postes apagados na Av. Brasil deixam rua perigosa à noite',
      'Quatro postes seguidos da Av. Brasil estão com as lâmpadas queimadas há mais de dez dias. O trecho fica completamente escuro à noite e os moradores estão com medo de passar pelo local.',
      'Av. Brasil, entre os números 300 e 420', 'Vila Nova', NULL, NULL, '2026-06-08 20:15:00', 3, 2, 2),
  (3, 'Vazamento de água há duas semanas sem reparo',
      'Há um vazamento de água limpa na calçada da Rua dos Ipês que já dura duas semanas. A água escorre pela rua o dia inteiro, desperdiçando água e formando lodo na calçada.',
      'Rua dos Ipês, 78', 'Jardim América', NULL, NULL, '2026-06-02 08:40:00', 2, 4, 4),
  (4, 'Lixo acumulado no parque municipal há mais de uma semana',
      'As lixeiras do parque municipal estão transbordando e há sacos de lixo espalhados pelo gramado. O mau cheiro está forte e já apareceram ratos perto do parquinho das crianças.',
      'Parque Municipal, entrada principal', 'Parque Sul', NULL, NULL, '2026-06-07 17:05:00', 3, 3, 1),
  (5, 'Calçada irregular causa quedas na Rua Tiradentes',
      'A calçada da Rua Tiradentes está toda quebrada, com pedras soltas e desníveis. Já vi duas pessoas idosas tropeçarem no local nesta semana. É preciso refazer o calçamento.',
      'Rua Tiradentes, 510', 'Santa Luzia', NULL, NULL, '2026-06-05 11:20:00', 2, 1, 3),
  (6, 'Semáforo quebrado causa confusão no cruzamento central',
      'O semáforo do cruzamento da Rua Principal com a Av. Central está piscando no amarelo desde segunda-feira. Nos horários de pico o trânsito fica muito confuso e perigoso para os pedestres.',
      'Cruzamento da Rua Principal com a Av. Central', 'Centro', NULL, NULL, '2026-06-01 07:50:00', 3, 1, 4);

-- ------------------------------------------------------------
-- Histórico de status
-- Toda denúncia começa como "Pendente" (registrada pelo autor).
-- As mudanças seguintes foram feitas pelo administrador (id 1).
-- ------------------------------------------------------------
INSERT INTO historico_status (denuncia_id, status_id, usuario_id, observacao, data_alteracao) VALUES
  (1, 1, 2, 'Denúncia registrada',                         '2026-06-10 14:32:00'),

  (2, 1, 3, 'Denúncia registrada',                         '2026-06-08 20:15:00'),
  (2, 2, 1, 'Encaminhada para a equipe de iluminação',      '2026-06-09 10:02:00'),

  (3, 1, 2, 'Denúncia registrada',                         '2026-06-02 08:40:00'),
  (3, 2, 1, 'Equipe de saneamento notificada',             '2026-06-03 09:15:00'),
  (3, 3, 1, 'Equipe no local realizando o reparo',          '2026-06-05 14:30:00'),
  (3, 4, 1, 'Vazamento consertado',                        '2026-06-06 16:45:00'),

  (4, 1, 3, 'Denúncia registrada',                         '2026-06-07 17:05:00'),

  (5, 1, 2, 'Denúncia registrada',                         '2026-06-05 11:20:00'),
  (5, 2, 1, 'Vistoria agendada',                           '2026-06-06 08:30:00'),
  (5, 3, 1, 'Obra de recuperação da calçada iniciada',      '2026-06-11 13:10:00'),

  (6, 1, 3, 'Denúncia registrada',                         '2026-06-01 07:50:00'),
  (6, 2, 1, 'Encaminhada para o setor de trânsito',         '2026-06-01 11:00:00'),
  (6, 4, 1, 'Semáforo reparado',                           '2026-06-03 15:20:00');

-- ------------------------------------------------------------
-- Comentários de exemplo
-- ------------------------------------------------------------
INSERT INTO comentario (texto, data_comentario, usuario_id, denuncia_id) VALUES
  ('Passei por lá ontem e o buraco está ainda maior.',                 '2026-06-11 09:12:00', 3, 1),
  ('Também moro na Av. Brasil, à noite está realmente perigoso.',       '2026-06-09 21:40:00', 2, 2),
  ('Recebemos sua denúncia e a equipe já foi acionada.',                '2026-06-09 10:05:00', 1, 2),
  ('Obrigado pelo conserto rápido!',                                   '2026-06-06 18:30:00', 2, 3);
