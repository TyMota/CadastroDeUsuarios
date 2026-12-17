<?php 

class Pessoa {
// Declarar variaveis

protected $nomeCompleto;
protected $email;
protected $idade;
protected $telefone;


public function __construct($nomeCompleto, $email, $idade, $telefone)
{
    $this -> setNomeCompleto($nomeCompleto);
    $this -> setEmail($email);
    $this -> setIdade($idade);
    $this -> setTelefone($telefone);
}

public function setNomeCompleto($nomeCompleto){
    $nomeCompleto = trim($nomeCompleto);

    if(empty($nomeCompleto)) {
        throw new InvalidArgumentException("O nome completo deve ser preenchido");
    }

    if(strlen($nomeCompleto) < 3){
        throw new InvalidArgumentException("Deve ser um nome valido");
    }                                                                                   


    $this -> nomeCompleto = $nomeCompleto; 
}

public function getNomeCompleto(){
    return $this -> nomeCompleto;
}

public function setEmail($email){
    $email = trim($email);
    $validaEmail = filter_var($email, FILTER_VALIDATE_EMAIL);

    if(empty($email)){
        throw new InvalidArgumentException("O e-mail deve ser preenchiodo");
    }

    if($validaEmail === false) {
        throw new InvalidArgumentException("O e-mail precisa ser valido!");
    }


    $this -> email = $email; 
}

public function getEmail(){
    return $this -> email;
}

public function setIdade($idade){
    $idade = trim($idade);
    $validaIdade = filter_var($idade, FILTER_VALIDATE_INT);

    if(empty($idade)){
        throw new InvalidArgumentException("A idade precisa ser preenchida");
    }

    if($validaIdade === false){
        throw new InvalidArgumentException("A idade precisa ser valida");
    }

    if($idade < 3 || $idade > 150){
        throw new InvalidArgumentException("A idade precisa ser maior que 3 e menor que 150");
    }

    $this -> idade = $idade;
}

public function getIdade(){
    return $this -> idade;
}

public function setTelefone($telefone){
    if ($telefone === ""){
        $this->telefone = "";
        return;
    }

    $telefone = trim($telefone);
    $telefoneLimpo = preg_replace('/\D/', '', $telefone);

    if (!preg_match('/^[1-9]{2}(?:9\d{8}|[2-5]\d{7})$/', $telefoneLimpo)) {
        throw new InvalidArgumentException("O número de telefone precisa ser válido!");
    }

    $this -> telefone = $telefone;
}

public function getTelefone(){
    return $this -> telefone;
}

}
?>