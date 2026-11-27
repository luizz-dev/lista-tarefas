# Lista de Tarefas

Projeto de estudo full stack com PHP, MySQL, Twig e JavaScript.

> **Status: em desenvolvimento.** Há telas de cadastro e login. O gerenciamento de tarefas ainda não está integrado de ponta a ponta(Atualizações em Breve).

## Tecnologias

PHP, MySQL (PDO), Twig, CoffeeCode Router, HTML, CSS e JavaScript

## Estrutura

```
index.php          rotas
src/
  Controller/      lógica das páginas
  Database/        conexão e script SQL
  View/            templates, CSS e imagens
  model/           módulos JavaScript da interface
```

## Ambiente previsto

- XAMPP (Apache e MySQL) e Composer
- Pasta do projeto em `htdocs/lista_tarefa`
- Banco chamado `listadetarefas`

```bash
git clone https://github.com/luizz-dev/lista-de-tarefa.git lista_tarefa
cd lista_tarefa
composer install
```

O script `src/Database/lista_tarefa.sql` ainda precisa de correção antes de ser importado.

## Autor

[Luiz Eduardo Leite Alves](https://github.com/luizz-dev)
