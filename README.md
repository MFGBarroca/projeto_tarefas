# 📋 Sistema de Gestão de Tarefas (To-Do List)

Este projeto é uma aplicação web desenvolvida com a framework **Laravel**, criada no âmbito do Trabalho de Avaliação de DWBE.

O objetivo é disponibilizar um sistema de gestão de tarefas pessoais onde cada utilizador pode registar, consultar, editar e remover as suas tarefas (CRUD Completo), garantindo a privacidade dos dados através de autenticação.

## 🚀 Funcionalidades Principais

* **Autenticação Segura:** Sistema de Login e Registo (utilizando Laravel Breeze).
* **Gestão de Tarefas (CRUD):**
    * **Criar:** Adicionar novas tarefas com Título, Descrição, Data Limite e Estado.
    * **Ler:** Listagem das tarefas exclusivas do utilizador logado.
    * **Atualizar:** Edição dos dados de uma tarefa existente.
    * **Apagar:** Remoção de tarefas.
* **Relacionamentos:** As tarefas estão vinculadas ao utilizador que as criou (relação 1:N).
* **Interface:** Utilização de Blade Templates.

## 🛠️ Tecnologias Utilizadas

* **PHP** (v8.0+)
* **Laravel** (Framework MVC)
* **MySQL** (Base de Dados)
* **Blade** (Motor de Templates)
* **Laravel Breeze** (Starter kit de autenticação)

---

## 📦 Instruções de Instalação

Para rodar este projeto localmente, siga os passos abaixo:

## 1. Clonar o Repositório
```bash
git clone <LINK_DO_SEU_REPOSITORIO_AQUI>
cd projeto_tarefas

## 2. Instalar Dependências Instale as bibliotecas do PHP e do Frontend:
composer install
npm install && npm run build

## 3. Configurar Ambiente (.env) Crie o ficheiro de configuração e gere a chave de segurança:
cp .env.example .env
php artisan key:generate

## 4.Configurar Base de Dados
## Abra o ficheiro .env e configure o acesso à base de dados (DB_DATABASE, DB_USERNAME, etc.).
## Crie uma base de dados vazia no MySQL com o nome definido (ex: projeto_tarefas).

## 5. Criar Tabelas (Migrações) Execute o comando para criar a estrutura da base de dados:
php artisan migrate

## 6. Iniciar o Servidor Coloque o projeto a correr:
php artisan serve

## Aceda no navegador: http://127.0.0.1:8000

## Desenvolvido por: Manuel Barroca