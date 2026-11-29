<?php

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (isset($_POST['nome'], $_POST['email'], $_POST['idade'])) {

        $nome = $_POST['nome'];
        $email = $_POST['email'];
        $idade = $_POST['idade'];

        echo "Nome: $nome <br>";
        echo "E-mail: $email <br>";
        echo "Idade: $idade";

    } else {
        echo "Preencha todos os campos.";
    }

} else {
    echo "Nenhum formulário foi enviado.";
}

?>