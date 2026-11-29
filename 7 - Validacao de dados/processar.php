<?php

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (isset($_POST['nome'], $_POST['email'], $_POST['idade'])) {
        $nome = trim($_POST['nome']); // trim : remove espaços vazios antes e depois.
        $email = trim($_POST['email']);
        $idade = $_POST['idade'];
        // validar nome:
        if (strlen($nome) < 3) {
            echo "O nome precisa ter pelo menos 3 caracteres.";
            exit;
        }
        // validar email:
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            echo "E-mail inválido";
            exit;
        }
        // validar idade: 
        $idade = filter_var($idade, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 120]]);

        if ($idade === false) {
            echo "Idade inválida.";
            exit;
        }
        // exibir os dados com proteção HTML:
        echo "Nome: " . htmlspecialchars($nome, ENT_QUOTES, 'UTF-8') . "<br>";
        echo "E-mail: " . htmlspecialchars($email, ENT_QUOTES, 'UTF-8') . "<br>";
        echo "Idade: " . $idade;
    } else {
        echo "Preencha todos os campos.";
    }
} else {
    echo "Nenhum formulário foi enviado";
}

?>