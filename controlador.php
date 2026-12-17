<?php 
require_once __DIR__ . "/Pessoa.php";

$erro = false;

    $nome = htmlspecialchars($_POST["nomeCompleto"] ?? "");
    $email = htmlspecialchars($_POST["email"] ?? "");
    $idade = htmlspecialchars($_POST["idade"] ?? "");
    $telefone = htmlspecialchars($_POST["telefone"] ?? "");

    try{

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $pessoa = new Pessoa($nome, $email, $idade, $telefone);

    }
}

    catch (InvalidArgumentException $e){
        $erro = true;
        $mensagemErro = $e -> getMessage();
    }


?>