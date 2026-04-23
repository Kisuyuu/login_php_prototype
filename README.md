# login_php_prototype
Sistema web de autenticação de usuários desenvolvido com PHP, MySQL, HTML e CSS. Possui cadastro, login, logout e estrutura preparada para dashboard privada. Projeto criado para praticar integração entre frontend, backend, banco de dados e organização de aplicações web.

# Sistema de Login e Cadastro com PHP + MySQL

Projeto web desenvolvido para praticar conceitos de **frontend e backend**, utilizando **PHP, HTML, CSS e MySQL**.  

O sistema possui funcionalidades de **cadastro de usuários**, **login autenticado**, **logout** e estrutura preparada para uma futura **dashboard privada**.

---

## Preview do Projeto

Interface inspirada em layouts corporativos modernos, com foco em organização visual e experiência do usuário.

![Preview do Projeto](assets/background.jpg)

---

## Tecnologias Utilizadas

- HTML5  
- CSS3  
- PHP  
- MySQL  
- XAMPP / Apache (ambiente local)

---

## Estrutura do Projeto

```bash
Projeto/
│── assets/
│   ├── background.jpg
│   └── style.css
│
│── config/
│   └── conexao.php
│
│── SiteInicio/
│   ├── index.php
│   ├── login.php
│   └── cadastro.php
│
│── SiteMeio/
│   ├── dashboard.php
│   └── logout.php


Funcionalidades Atuais:
Cadastro de Usuário
*Registro de novos usuários no banco de dados.

Login
*Autenticação via e-mail/login e senha.

Logout
*Encerramento de sessão já preparado para a dashboard.

Estrutura Escalável
*Organização separando:
*arquivos públicos
*configuração
*área interna autenticada

Funcionalidades Futuras:
*Dashboard do usuário
*Área logada personalizada
*Finalização de sessão completa
*Melhorias visuais
*Validação avançada de formulários
*Proteção contra SQL Injection
*Hash de senhas (password_hash)
*Responsividade mobile

Objetivo do Projeto

Este projeto foi criado com foco em aprendizado prático de desenvolvimento web, especialmente:

*integração entre frontend e backend
*conexão com banco de dados
*manipulação de formulários
*autenticação de usuários
*organização de arquivos PHP

Banco de Dados:

O sistema foi estruturado para funcionar com MySQL.
No momento, o banco não foi exportado/importado, mas toda a lógica de conexão e código principal já está implementada.

Exemplo esperado:

CREATE DATABASE sistema_login;

"CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100),
    email VARCHAR(100) UNIQUE,
    senha VARCHAR(255)
);"

Como Executar Localmente:

1.Instale o XAMPP ou similar
2.Coloque a pasta do projeto dentro de:
"htdocs/"

3.Inicie:
*Apache
*MySQL
4.Crie o banco de dados no phpMyAdmin
5.Configure config/conexao.php
6.Acesse no navegador:
"http://localhost/nomedapasta/"

Aprendizados Desenvolvidos

Durante este projeto pratiquei:

*PHP procedural
*Sessões ($_SESSION)
*Conexão MySQL
*Estrutura MVC simplificada
*CSS moderno
*Organização de sistema real

Autor

*Desenvolvido por Kisuyu Asuy como projeto de estudos e portfólio.*

Observação

Este projeto continuará sendo atualizado futuramente com dashboard completa e novas funcionalidades.
