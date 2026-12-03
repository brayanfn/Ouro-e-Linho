-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 28/11/2026 às 17:02
-- Versão do servidor: 10.4.32-MariaDB
-- Versão do PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `ouro-linho`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `image` varchar(500) NOT NULL,
  `stock` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `size` enum('PP','P','M','G','GG','XG') NOT NULL,
  `category` enum('shirt','pant','jacket','coat','sweatshirt') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `products`
--

INSERT INTO `products` (`id`, `name`, `description`, `price`, `image`, `stock`, `created_at`, `size`, `category`) VALUES
(7, 'Camiseta Slim Social', 'Camiseta de material leve e confortável que permite a pele respirar', 64.48, '/ouro-e-linho/assets/uploads/4e5b6d99ee78f63dfa36ff25f9289ce2.jpg', 12, '2026-11-28 22:38:42', 'M', 'shirt');
(8, 'Jaqueta Bomber Masculina Marrom Texturizada Estilo Aviador', 'Aposte num visual clássico e versátil com esta Jaqueta Bomber Masculina Marrom. Com acabamento texturizado discreto e corte estruturado, ela une a elegância da gola dobrável tradicional ao conforto da modelagem bomber. É a peça ideal para elevar combinações casuais nos dias mais frescos, funcionando bem tanto sobre camisetas básicas quanto com malhas leves.\r\n\r\nDestaques da Peça:\r\n\r\nMaterial: Acabamento em couro (ou sintético) texturizado com leve brilho acetinado na cor marrom café.\r\n\r\nModelagem: Bomber clássica com ajuste confortável no corpo.\r\n\r\nDetalhes: Gola tradicional dobrável e recortes estruturados nos ombros.\r\n\r\nFechamento: Zíper frontal metálico resistente.\r\n\r\nAcabamento: Punhos e barra em ribana canelada para melhor caimento.\r\n\r\nBolsos: Dois bolsos frontais laterais com lapela e fechamento por botão de pressão.', 949.79, '/ouro-e-linho/assets/uploads/803d4e9ebf0ec4a159d462bf1729a53e.jpg', 7, '2026-12-03 11:54:21', 'G', 'jacket'),
(9, 'Blusa Feminina Manga Longa Canelada com Botões Dourados', 'Eleve suas produções de meia-estação e inverno com esta Blusa Tricot Canelada Preta. Com modelagem ajustada que valoriza a silhueta, a peça destaca-se pela gola alta com vista frontal de botões dourados e pelo discreto volume nos ombros. É uma opção sofisticada e versátil, fácil de combinar com calças de alfaiataria, jeans ou saias.\r\n\r\nDestaques da Peça:\r\n\r\nMaterial: Tricô modal (ou malha canelada encorpada) de toque macio e boa elasticidade.\r\n\r\nModelagem: Ajustada ao corpo (slim) com mangas longas.\r\n\r\nDetalhes: Gola alta com fileira frontal de 6 botões dourados texturizados e leve franzido nos ombros (manga princesa discreta).\r\n\r\nCor: Preto clássico.', 49.90, '/ouro-e-linho/assets/uploads/edfbc5b9b1075db555695ba72e28c133.jpg', 21, '2026-12-03 12:04:56', 'M', 'shirt'),
(10, 'Jaqueta Bomber Masculina de Algodão Marrom Café Casual', 'Garanta um visual alinhado e confortável com esta Jaqueta Bomber Masculina em Sarja Marrom. Confeccionada em tecido encorpado de toque macio, ela traz o equilíbrio perfeito entre o estilo casual da modelagem bomber e a sofisticação da gola tradicional dobrável. É uma terceira peça versátil para usar aberta sobre camisetas básicas ou fechada nos dias mais frios.\r\n\r\nDestaques da Peça:\r\n\r\nMaterial: Sarja encorpada (algodão ou algodão com elastano) de acabamento fosco na cor marrom café.\r\n\r\nModelagem: Bomber clássica com caimento estruturado.\r\n\r\nDetalhes: Gola colarinho tradicional e pespontos reforçados.\r\n\r\nFechamento: Zíper frontal metálico.\r\n\r\nAcabamento: Punhos e barra em ribana canelada no mesmo tom da peça.\r\n\r\nBolsos: Dois bolsos frontais laterais com lapela e fechamento por botão de pressão.', 889.90, '/ouro-e-linho/assets/uploads/9372edee6db72befb9d80a7e131e94c0.jpg', 10, '2026-12-03 12:12:44', 'G', 'jacket'),
(11, 'Camiseta Básica Masculina Branca Lisa Casual Dia a Dia', 'Peça essencial no guarda-roupa masculino, esta Camiseta Básica Branca une conforto e versatilidade para o dia a dia. Com modelagem regular de caimento alinhado e gola redonda tradicional, ela funciona perfeitamente tanto sozinha com calças chino e jeans quanto como base por baixo de jaquetas e camisas abertas.\r\n\r\nDestaques da Peça:\r\n\r\nMaterial: Malha de algodão (ou algodão com elastano) macia, leve e respirável.\r\n\r\nModelagem: Regular fit com mangas curtas e caimento tradicional.\r\n\r\nDetalhes: Gola careca (redonda) com acabamento em ribana canelada e costura reforçada nos ombros.\r\n\r\nCor: Branco liso sem estampas.', 39.79, '/ouro-e-linho/assets/uploads/d17e999ff6f5495580e563a805febb3c.jpg', 32, '2026-12-03 12:15:26', 'G', 'shirt'),
(12, 'Blusa de Tricô Feminina Xadrez Losango Marrom Café Manga Longa', 'Aposte no charme clássico do inverno com este Suéter Tricot Feminino Xadrez. Com estampa geométrica em losangos nos tons de marrom café e preto, a peça oferece um visual elegante e aconchegante para os dias mais frios. O acabamento canelado na gola redonda e nos punhos garante um caimento ajustado e confortável, combinando facilmente com calças de alfaiataria, jeans ou saias.\r\n\r\nDestaques da Peça:\r\n\r\nMaterial: Tricô encorpado de toque macio e confortável (acrílico ou modal).\r\n\r\nModelagem: Reta/levemente ajustada com mangas longas.\r\n\r\nDetalhes: Padrão xadrez diagonal (argyle/losangos) em marrom e preto, com gola careca e punhos longos em ribana canelada.\r\n\r\nEstilo: Casual chique, ideal para meia-estação e inverno.', 78.90, '/ouro-e-linho/assets/uploads/ef7d815745bf300700324b4fbce6666c.jpg', 23, '2026-12-03 12:20:11', 'G', 'coat'),
(13, 'Camiseta Social Feminina Preta Manga Curta com Barra Dobrada', 'Clássica e sofisticada, esta Camiseta Feminina Preta transforma o básico do dia a dia com um toque de alfaiataria. Ela tem modelagem ajustada com recortes princesa no busto e mangas curtas bufantes finalizadas com barra dobrada. É uma peça versátil que transita facilmente do ambiente de trabalho a produções noturnas com calças de alfaiataria, saias ou jeans.\r\n\r\nDestaques da Peça:\r\n\r\nMaterial: Malha encorpada (viscolycra, malha montaria leve ou crepe com elastano) de toque macio e sem transparência.\r\n\r\nModelagem: Ajustada ao corpo (acinturada) com recortes verticais frontais que valorizam o caimento.\r\n\r\nDetalhes: Gola redonda careca e mangas curtas com franzido nos ombros e barra dobrada (italiana).\r\n\r\nCor: Preto liso.', 45.90, '/ouro-e-linho/assets/uploads/f82b1f9064ea3cb2716b8fd2d68ef8ff.jpg', 17, '2026-12-03 13:02:36', 'P', 'shirt');
--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
