<?php

$nome = $_POST['nome'] ?? 'Visitante';
echo "Olá, $nome!";

?>

<form action="post.php" method="POST">
    <label for="nome">Seu nome:</label>
    <input type="text" id="nome" name="nome">
    <button type="submit">Enviar</button>
</form>