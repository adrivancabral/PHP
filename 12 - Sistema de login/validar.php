<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== "POST") {
    exit("Acesso inválido");
}

$email = $_POST['email'];
$senha = $_POST['senha'];

if ($email === "admin@email.com" && $senha === "123456" ) {
    session_regenerate_id(true);
    $_SESSION['email'] = $email;
    $_SESSION['logado'] = true;
    header("location: painel.php");
    exit();
} else {
    exit("Usuário ou Senha inválidos");
}
?>