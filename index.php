<?php 
// Variaveis
// Migrar para POO

$erros = [];
$dados = [
"nomeCompleto" =>"",
"email" => "",
"idade" => 0,
"telefone" => "",
];


if ($_SERVER("METHOD_REQUEST") === "POST"){
    //Tratar erros

    //Captura e trata XSS com htmlspecialchats
    foreach ($dados as $campo => $_) {
        $dados[$campo] = htmlspecialchars(trim($_POST[$campo] ?? ""));
    }





}





?>