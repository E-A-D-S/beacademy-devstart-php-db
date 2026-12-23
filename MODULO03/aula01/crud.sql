USE db_escola;

--INSERIR 1 REGISTRO--
INSERT INTO tb_professor(nome,email, cpf)
VALUES ('Professor Exemplo 1', 'professor1@exemplo.com', '501244');


INSERT INTO tb_professor(nome, email, cfp)
VALUES 
('Professor Exemplo 1', 'professor1@exemplo.com', '00000000001'),
('Professor Exemplo 2', 'professor2@exemplo.com', '51004422'),
('Professor Exemplo 3', 'professor3@exemplo.com', '603347');

--EXCLUIR 1 REGISTRO--

DELETE FROM tb_professor WHERE id='1';

--excluir todos--

DELETE FROM tb_professor;

--editar dados de 1 registro--

UPDATE tb_professor SET nome='Professor Exemplo 4' WHERE cpf='932240';

--selecionar dados de todos os professores--

SELECT * FROM tb_professor

--selecionar todos os dados do professor de id =5
SELECT * FROM tb_professor  WHERE id='5';

--selecionar alguns dados de todos os professores--
SELECT nome, cpf FROM tb_professor;



