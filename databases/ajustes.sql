-- Ajustes necessários para o CRUD de consultas funcionar.
-- O model_consulta.php grava id_tutor, mas a tabela `consultas` do petshop.sql não tem essa coluna.
-- Rode apenas se a sua tabela ainda NÃO tiver id_tutor.
ALTER TABLE `consultas` ADD COLUMN `id_tutor` int(11) NOT NULL AFTER `id`;

-- Opcional: os selects de Tipo, Categoria e Veterinário ficam vazios se essas tabelas não tiverem registros.
-- INSERT INTO `tipos_pet` (`nome`) VALUES ('Cachorro'), ('Gato');
-- INSERT INTO `categorias_produtos` (`nome`) VALUES ('Ração'), ('Brinquedos'), ('Higiene');
-- INSERT INTO `veterinarios` (`nome`, `crv`) VALUES ('Dr. Exemplo', 'CRV-0001');

-- Agendamentos: nenhum ajuste necessário. A data/hora fica dentro do campo obs.
