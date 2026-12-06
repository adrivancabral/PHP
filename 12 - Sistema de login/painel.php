<?php
require_once "proteger.php"; // require: inclui outro arquivo PHP. once: impede que ele seja incluído mais de uma vez durante a execução 
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel</title>
</head>
<body>
    <h1>Seja bem vindo à aplicação.</h1>
    <?php
    echo htmlspecialchars($_SESSION['email']);
    ?>
    <form action="logout.php" method="POST">
        <button type="submit">Sair</button>
    </form>
</body>
</html>