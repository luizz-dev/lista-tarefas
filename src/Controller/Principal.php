<?php

namespace Luizeduardo\ListaTarefas\Controller;

class Principal{
  /** a classe Environment serve como gerenciadora
     * dos dados que vem do template e do controlador 
     * O papel dela é combinar os dados e gerar o html final
     * * @var \Twig\Environment
    */
    private \Twig\Environment $ambiente;

     /** O carregador tem a função de ler o template
      * de alguma origem. Neste cas carregaremos o
      * template do sistema de arquivos(ou seja,
      * disco ou armazenamento local)
      *
      * @var \Twig\Loader\FilesystemLoader
    */
     
    private \Twig\Loader\FilesystemLoader $carregador;

     public function __construct(){
        // O carregador aponta para a pasta /src/View
     $this->carregador = new \Twig\Loader\FilesystemLoader(__DIR__ . "/../View");
        $this->ambiente = new \Twig\Environment($this->carregador);
    }

      public function home(array $dados){
        $dados["title"] = "Pagina inical";
        $dados["message"] = "Seja bem vindo!";

        // CORREÇÃO FINAL: Passar apenas o nome do arquivo.
        echo $this->ambiente->render("home.html",$dados);
      }
     
      // public function login(array $dados){
      //   $dados["title"]= "login";
      //   echo $this->ambiente->render("login.html",$dados);
      // }
      // public function autenticar(array $dados){
      //   $login = trim($dados["login"]);
      //   $senha = trim($dados["senha"]);

      //   if($login === "mouse" && $senha ==='gamer'){
      //     $dados["mensagem"]= "login ta certo";

      //     session_start();
      
      //     $_SESSION["idLogin"] = 80;
      //     $dados["nome"]="Cliente logado";
      //   }
      //   if($login === "" || $senha === ""){
      //     echo $this->ambiente->render("login.html");
         
      //   }
      //   echo $this->ambiente->render("autentica.html",$dados);
      // }
}
// Chave extra no final removida.