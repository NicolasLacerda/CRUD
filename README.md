# CRUD de contatos com PHP e MySQL

Aplicação de estudo para **cadastrar, listar, editar e excluir contatos**, com nome, telefone e e-mail. O projeto utiliza PHP, PDO e MySQL, com interface em HTML, CSS e Bootstrap.

## Funcionalidades

- Cadastro de contatos com validação de e-mail.
- Listagem dos registros armazenados no MySQL.
- Edição dos dados de um contato.
- Exclusão de contatos.
- Consultas parametrizadas nas operações de escrita com PDO.

## Tecnologias e organização

| Caminho | Responsabilidade |
| --- | --- |
| `public/index.php` | Listagem e ações de edição e exclusão. |
| `public/assets/` | Estilos da interface. |
| `src/Core/Conexao.php` | Conexão PDO com o MySQL. |
| `src/Controllers/` | Tratamento dos dados de cadastro. |
| `src/Handlers/` | Operações de cadastro, consulta, edição e exclusão. |
| `views/pages/` | Formulários de cadastro e edição. |
| `views/includes/` | Recursos compartilhados e Bootstrap. |
| `composer.json` | Autoload PSR-4 do namespace `App`. |

## Executar localmente

### Requisitos

- PHP 8.x com as extensões **pdo_mysql** e **mbstring** habilitadas.
- MySQL ou MariaDB.
- Composer para gerar o autoload.
- Conexão com a internet para carregar o Bootstrap pelo CDN.

### 1. Obter o projeto

```bash
git clone https://github.com/NicolasLacerda/CRUD.git
cd CRUD
composer dump-autoload
```

### 2. Preparar o banco de desenvolvimento

O repositório não inclui um dump do banco. Esta é uma estrutura mínima compatível com os campos utilizados no código:

```sql
CREATE DATABASE IF NOT EXISTS crud
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE crud;

CREATE TABLE IF NOT EXISTS contatos (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL,
  phone VARCHAR(30) NOT NULL,
  email VARCHAR(254) NOT NULL
);
```

Configure host, banco, usuário e senha locais em [`src/Core/Conexao.php`](src/Core/Conexao.php). Use um banco de desenvolvimento e mantenha credenciais reais fora de commits.

### 3. Iniciar o servidor

Na **raiz do repositório**, execute:

```bash
php -S 127.0.0.1:8080 -t .
```

Abra [http://127.0.0.1:8080/public/index.php](http://127.0.0.1:8080/public/index.php).

Os links existentes usam `/public/` e `/views/` a partir da raiz do servidor; por isso, o comando acima serve a raiz do projeto.

## Conferência manual

1. Cadastre um contato com dados fictícios e e-mail válido.
2. Confira se o registro aparece na listagem.
3. Edite o telefone e confirme a atualização.
4. Exclua o contato e confira sua remoção.

## Escopo do projeto

Este repositório registra um projeto de aprendizado. A aplicação ainda não possui autenticação, proteção CSRF ou uma suíte de testes automatizados. Antes de uso em produção, também precisa de revisão do escape de saída, das validações de edição e do tratamento de sessões e redirecionamentos.

## Autor

[Nicolas Lacerda](https://github.com/NicolasLacerda) · [LinkedIn](https://www.linkedin.com/in/nicolas-lacerda-1b05b82b1/)
