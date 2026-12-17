<?php 
require_once __DIR__ . "/Pessoa.php";

    $nome = $_POST["nomeCompleto"] ?? "";
    $email = $_POST["email"] ?? "";
    $idade = $_POST["idade"] ?? "";
    $telefone = $_POST["telefone"] ?? "" ;

    try{

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $pessoa = new Pessoa($nome, $email, $idade, $telefone);

    }
}

    catch (InvalidArgumentException $e){
        $erro = true;
        echo $e -> getMessage();
    }


?>