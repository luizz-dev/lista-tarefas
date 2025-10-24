<?php
// src/Controller/Principal.php

namespace Luizeduardo\ListaTarefas\Controller;

use Luizeduardo\ListaTarefas\Database\Conexao; 
use CoffeeCode\Router\Router; // O Router já é necessário para o método __construct
use Twig\Environment;
use Twig\Loader\FilesystemLoader;


class Principal {
    
    private Environment $ambiente;
    private FilesystemLoader $carregador;

    public function __construct() {
        // O carregador aponta para a pasta /src/View
        $this->carregador = new FilesystemLoader(__DIR__ . "/../View");
        $this->ambiente = new Environment($this->carregador);
        
        // CORREÇÃO DO ERRO FATAL: 
        // Não é necessário instanciar o Router aqui, pois ele já passa a si mesmo 
        // para o Controller como primeiro argumento. 
        // Além disso, se você realmente precisar do base URL, use a constante definida:
        // $router = new Router(BASE_URL); 
        // Vou remover a linha para seguir a convenção do CoffeeCode Router
        
        // REMOVIDO: $router = new Router(URL);
    }

    // ------------------------------------------
    // MÉTODOS GET (VISUALIZAÇÃO DE PÁGINAS)
    // ------------------------------------------

    public function home(array $dados): void {
        $dados["title"] = "Página Inicial";
        $dados["message"] = "lista de tarefa";
        // echo ("home"); // Removido: Mantenha apenas o render, a menos que seja para debug.
        echo $this->ambiente->render("home.html", $dados);
        
        // CORREÇÃO: Removido o header que estava aqui e que causava problemas.
        // O Twig já faz o output final.
        // REMOVIDO: header('http://localhost/lista-tarefas/home');
    }

    public function login(array $dados): void {
        $dados["title"] = "Login";
        // echo ("login"); // Removido
        echo $this->ambiente->render("login.html", $dados);
    }

    public function cadastro(array $dados): void {
        $dados["title"] = "Cadastro de Usuário";
        // echo ("cadastro"); // Removido
        echo $this->ambiente->render("cadastro.html", $dados);
    }

    // ------------------------------------------
    // MÉTODOS POST (PROCESSAMENTO DE DADOS)
    // ------------------------------------------

    public function registrarUsuario(array $dados): void {
        
        $email = filter_var($dados["email"] ?? null, FILTER_SANITIZE_EMAIL);
        $senha = $dados["senha"] ?? null;
        $nome = filter_var($dados["nome"] ?? null, FILTER_SANITIZE_FULL_SPECIAL_CHARS);

        if (empty($email) || empty($senha) || empty($nome)) {
            // CORREÇÃO: Se você estiver usando o Twig para passar erros, 
            // você deve incluir o parâmetro de erro aqui
            $this->cadastro(["title" => "Cadastro", "error" => "Todos os campos são obrigatórios."]);
            return;
        }
        
        $senhaHash = password_hash($senha, PASSWORD_DEFAULT);

        try {
            $pdo = Conexao::getConnection();

            $sql = "INSERT INTO cliente (email, senha, nome) VALUES (:email, :senha, :nome)";
            $stmt = $pdo->prepare($sql);

            $stmt->bindValue(':email', $email);
            $stmt->bindValue(':senha', $senhaHash); 
            $stmt->bindValue(':nome', $nome);

            $stmt->execute();
            
            // CORREÇÃO: Para usar o redirect do CoffeeCode Router, você precisa 
            // instanciar ele com a BASE_URL
            $redirect = new Router(BASE_URL); 
            $redirect->redirect("/login"); 
            
        } catch (\PDOException $e) {
            $erroMsg = ($e->getCode() === '23000') 
                ? "Este e-mail já está cadastrado." 
                : "Erro ao cadastrar: Tente novamente mais tarde.";
                
            $this->cadastro(["title" => "Cadastro", "error" => $erroMsg]);
        }
    }

    public function autenticar(array $dados): void {
        $email = trim(filter_var($dados["email"] ?? null, FILTER_SANITIZE_EMAIL));
        $senha = trim($dados["senha"] ?? null);

        if (empty($email) || empty($senha)) {
             $this->login(["title" => "Login", "error" => "Preencha todos os campos."]);
             return;
        }

        try {
            $pdo = Conexao::getConnection();

            $sql = "SELECT id, senha, nome FROM cliente WHERE email = :email";
            $stmt = $pdo->prepare($sql);
            $stmt->bindValue(':email', $email);
            $stmt->execute();
            
            $usuario = $stmt->fetch();

            if ($usuario && password_verify($senha, $usuario['senha'])) {
                
                // É sempre bom iniciar a sessão antes de usá-la. 
                // É bom ter um session_start no topo do index.php, mas se não tiver...
                if (session_status() === PHP_SESSION_NONE) {
                    session_start();
                }
                
                $_SESSION["idLogin"] = $usuario['id'];
                $_SESSION["nomeUsuario"] = $usuario['nome']; 
                
                // CORREÇÃO: Para usar o redirect do CoffeeCode Router
                $redirect = new Router(BASE_URL);
                $redirect->redirect("/home"); // Redireciona para a rota /home
                return;
                
            } else {
                $this->login(["title" => "Login", "error" => "Usuário ou senha inválidos."]);
                return;
            }
            
        } catch (\PDOException $e) {
            $this->login(["title" => "Login", "error" => "Erro no servidor. Tente novamente mais tarde."]);
        }
    }
}