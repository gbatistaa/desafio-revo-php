/*!40101 SET NAMES utf8mb4 */
;
--
-- Table structure for table `produtos`
--

CREATE TABLE `produtos` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nome` varchar(200) NOT NULL,
  `descricao` varchar(500),
  `preco` decimal(11, 2) NOT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE = InnoDB DEFAULT CHARSET = utf8;
--
-- Dumping data for table `produtos`
--

INSERT INTO `produtos` (`id`, `nome`, `descricao`, `preco`)
VALUES (
    1,
    'Kit 3 Shampoos Visu Gestão Nutrição Extraordinária',
    'O Kit de Shampoo Visu Gestão conta com 3 Shampoos que garantem limpeza nutritiva, cabelos macios e brilhosos.',
    249.99
  ),
  (
    2,
    'Kit Relaxamento e Hidratação para Cabelos Visu',
    'Cachos hidratados e tratados, o que você precisa saber mais? ',
    79.99
  ),
  (
    3,
    'Gelatina Definição 320g',
    'Feita para facilitar a rotina no cuidado dos cabelos',
    50
  ),
  (
    4,
    'Pomada Modeladora 120g',
    'Modela o cabelo e fixa o penteado e tranças, possui boa adesão e ação antifrizz.',
    15.5
  ),
  (5, 'Gel Modelador', 'Contém proteção UV', 20),
  (
    6,
    'Sabonete Líquido Antibacteriano',
    'O Sabonete Líquido Antibacteriano garante limpeza profunda e saudável',
    12.25
  );
--
-- Table structure for table `estoques`
--

CREATE TABLE `estoques` (
  `id` int NOT NULL AUTO_INCREMENT,
  `produto_id` int NOT NULL,
  `quantidade` int NOT NULL,
  `observacao` varchar(500),
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  CONSTRAINT `estoques__produto_id__fkey` FOREIGN KEY (`produto_id`) REFERENCES `produtos`(`id`)
) ENGINE = InnoDB DEFAULT CHARSET = utf8;
--
-- Dumping data for table `estoques`
--

INSERT INTO `estoques` (`produto_id`, `quantidade`, `observacao`)
VALUES (1, 20, 'Estoque inicial'),
  (1, -1, 'Venda'),
  (1, -1, 'Sorteio'),
  (2, 15, 'Estoque inicial'),
  (2, -2, 'Venda'),
  (3, 7, 'Estoque inicial'),
  (3, -3, NULL),
  (4, 9, 'Estoque inicial'),
  (4, -11, 'Venda'),
  (5, 23, 'Estoque inicial');