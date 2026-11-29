<form action="processar.php" method="POST"> 
    <label for="nome">Nome:</label>
    <input type="text" name="nome">
    <label for="email">E-mail:</label>
    <input type="enail" name="email">
    <button type="submit">Enviar</button>
</form>

<?php
if ($_SERVER['REQUEST_METHOD'] === "POST") {
    echo "O formulário foi enviado!";
} else { 
    echo "Aguardando envio do formulário.";
}
?>