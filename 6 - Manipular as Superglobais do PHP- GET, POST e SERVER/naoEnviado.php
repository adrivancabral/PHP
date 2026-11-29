<?php

if (isset($_GET['nome'])) {
    $nome = $_GET['nome'];
    echo "Olá, $nome!"; // Se o nome for informado na url ele mostrará assim
} else {
    echo "Nome não informado"; // Se não for informado na url é dessa forma que será mostrado 
}

?>