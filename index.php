<?php

require_once 'vendor/autoload.php';

const URL = "http://localhost/lista-tarefas";

//criar o roteador para paginas
$roteador = new CoffeeCode\Router\Router(URL);

$roteador->namespace("Luizeduardo\\ListaTarefas");

//rotas

$roteador->get("/", "Controller\Principal:home");
$roteador->get("/criacaoPhp", "Controller\Principal:criacaoPhp");
$roteador->get("/login", "Controller\Principal:login");
$roteador->post("/login", "Controller\Principal:autenticar");

$roteador->dispatch();