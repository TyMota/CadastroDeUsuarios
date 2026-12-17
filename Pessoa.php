<?php 

class Pessoa {
// Declarar variaveis

protected $nomeCompleto;
protected $email;
protected $idade;
protected $telefone;


public function __construct()
{
    
}

public function setNomeCompleto($nomeCompleto){
    $this -> nomeCompleto = $nomeCompleto; 
}

public function getNomeCompelto(){
    return $this -> nomeCompleto;
}

public function setEmail($email){
    $this -> email = $email; 
}

public function getEmail(){
    return $this -> email;
}

public function setIdade($idade){
    $this -> idade = $idade;
}

public function getIdade(){
    return $this -> idade;
}

public function setTelefone($telefone){
    $this -> telefone = $telefone;
}



}
?>