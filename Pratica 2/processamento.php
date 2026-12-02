<?php

$nome = trim($_POST['nome'] ?? '');
$email = trim($_POST['email'] ?? '');
$idade = trim($_POST['idade'] ?? '');

$erros = [];

if ($nome === '') {
    $erros[] = "O nome é obrigatório.";
} elseif (!preg_match("/^[\p{L}\s'-]+$/u", $nome)) {

    $erros[] = "O nome contém caracteres inválidos.";

}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $erros[] = "Informe um e-mail válido.";
}

if ($idade === '' || filter_var($idade, FILTER_VALIDATE_INT) === false) {
    $erros[] = "Informe uma idade inteira válida.";
}   elseif ((int)$idade < 1 || (int)$idade > 120) { 
    $erros[] = "A idade deve estar entre 1 e 120 anos."; 
}

if (!empty($erros)) {
    foreach ($erros as $erro) {
        echo htmlspecialchars($erro, ENT_QUOTES, 'UTF-8'). "<br>";
    }
} else {
    echo "Cadastro realizado com sucesso!";

    echo "<br>Nome: " . htmlspecialchars($nome, ENT_QUOTES, 'UTF-8');
    echo "<br>E-mail: " . htmlspecialchars($email, ENT_QUOTES, 'UTF-8');
    echo "<br>Idade: " . htmlspecialchars($idade, ENT_QUOTES, 'UTF-8');
}
?>