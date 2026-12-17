<?php 
require_once __DIR__ . "/Pessoa.php";
require_once __DIR__ . "/controlador.php";

?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CadastroDeUsuario</title>
</head>
<body>
    <div class="Conteiner">
        <form method="post"> 
        <label for="nomeCompleto">Digite seu nome:</label>
        <input type="text" name="nomeCompleto" id="nomeCompleto" placeholder="Digite seu nome" value= "<?=htmlspecialchars($nome)?>">

        <label for="email">Digite seu email:</label>
        <input type="text" name="email" id="email" placeholder="Digite seu email" value="<?=htmlspecialchars($email)?>">

        <label for="idade">Digite sua idade:</label>
        <input type="text" name="idade" id="idade" placeholder="Digite sua idade" value="<?= htmlspecialchars($idade) ?>">

        <label for="telefone">Digite seu telefone:</label>
        <input type="text" name="telefone" id="telefone" placeholder="Digite seu telefone" value="<?= htmlspecialchars($telefone) ?>">

        <button type="submit">Enviar</button>


        </form>
    </div>

    <div class="Sucesso">
        <?php if($_SERVER["REQUEST_METHOD"] === "POST"): ?>
        <?php if($erro === false):?>

            <h2>Seus dados:</h2>
            <p><strong>Seu nome:</strong> <?php echo $pessoa -> getNomeCompleto() ?></p>
            <p><strong>Seu email:</strong> <?php echo $pessoa -> getEmail() ?></p>
            <p><strong>Sua idade:</strong> <?php echo $pessoa -> getIdade() ?></p>
            <p><strong>Seu telefone:</strong> <?php echo $pessoa -> getTelefone() ?></p>

            <?php endif?>

        </div>

    <div class="Erro">
            <?php if($_SERVER["REQUEST_METHOD"] === "POST"): ?>
            <?php if($erro === true) {
               echo $mensagemErro;
            }
                ?>
            <?php endif?>
            <?php endif?>

    </div>
</body>
</html>