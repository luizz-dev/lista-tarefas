<?php
// Linha 2
require_once __DIR__ . '/vendor/autoload.php';

// Definimos a constante para o BASE_URL.
// O nome BASE_URL é a melhor prática para o que você está fazendo.
if (!defined('BASE_URL')) {
    define('BASE_URL', 'http://localhost/lista-tarefas');
}
// O Router usará BASE_URL, e o Controller também usará essa constante.
define('URL', 'http://localhost/lista-tarefas'); // Opcional: define URL como alias, caso você queira usar URL em outros lugares

use CoffeeCode\Router\Router;

// Linha 12: Usamos BASE_URL
$router = new Router(BASE_URL); 
$router->namespace("Luizeduardo\\ListaTarefas\\Controller");

// ROTAS
$router->get("/", "Principal:cadastro");
$router->post("/", "Principal:registrarUsuario");

$router->get("/login", "Principal:login");
$router->post("/login", "Principal:autenticar");

$router->get("/home", "Principal:home");

// DISPATCH
$router->dispatch();

if ($router->error()) {
    echo "Erro de rota: " . $router->error();
}