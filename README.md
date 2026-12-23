# Lojinha virtual: PHP com banco de dados

Painel de uma loja em PHP orientado a objetos, com produtos, categorias, MySQL via PDO e relatório de estoque em PDF. É o projeto final do módulo de banco de dados.

![Listagem de produtos](docs/telas/produtos.webp)

## O que faz

- Cadastra, lista, edita e exclui produtos e categorias.
- Mostra uma vitrine com os produtos na página inicial.
- Gera o relatório de estoque em PDF, com a categoria de cada produto (`INNER JOIN`).
- Usa consultas preparadas nas gravações e rotas declaradas em `config/routes.php`.

| Vitrine | Categorias |
|---|---|
| ![Página inicial com os produtos](docs/telas/inicio.webp) | ![Listagem de categorias](docs/telas/categorias.webp) |
| **Novo produto** | **Relatório em PDF** |
| ![Cadastro de produto](docs/telas/novo-produto.webp) | ![Relatório de estoque](docs/telas/relatorio-pdf.webp) |

## O que pratiquei

Modelagem de tabelas, SQL, PDO com parâmetros, organização em controllers e views, autoload PSR-4 e uso de uma biblioteca externa para PDF.

## Tecnologias

PHP 8 (testado no PHP 8.3), PDO, MySQL, Composer, dompdf 3.1.6 e Bootstrap 5.2.0-beta1.

## Como rodar

1. No MySQL, execute os blocos `CREATE DATABASE`, `CREATE TABLE tb_category` e `CREATE TABLE tb_product` de `MODULO03/projeto-final/db/db_store.sql` (o arquivo é o roteiro da aula e não roda inteiro de uma vez).
2. Informe usuário e senha em `src/Connection/Connection.php`.
3. Suba o servidor:

```bash
cd MODULO03/projeto-final/public
php -S localhost:8000
```

As dependências já vêm na pasta `vendor`. O projeto foi escrito no Windows; no Linux ou macOS, alguns nomes precisam existir também com outra grafia:

```bash
cd MODULO03/projeto-final/src
cp Controller/abstractController.php Controller/AbstractController.php
cp Controller/ProductController.php Controller/productController.php
cp -r View/Category View/category
```

## Estrutura

```
MODULO03/aula01/            SQL das primeiras aulas
MODULO03/projeto-final/
  config/routes.php         rotas
  public/index.php          ponto de entrada
  src/Connection/           conexão PDO
  src/Controller/           produtos, categorias e início
  src/View/                 telas
  db/db_store.sql           roteiro do banco
```

## Sobre o projeto

Feito em junho de 2022, no curso Devstart (Paylivre e BeAcademy). Projeto de estudo mantido como registro; as versões são as da época.

Em 2026 reorganizei o repositório, revisando os dados de exemplo e a documentação, com IA como ferramenta de apoio nessa revisão.
