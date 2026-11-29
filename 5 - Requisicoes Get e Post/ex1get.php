<?php

$nome = $_GET['nome'] ?? 'Visitante';
$idade = $_GET['idade'] ?? '';
echo "Olá, $nome! Você tem $idade anos."; // http://localhost:8000/ex1get.php?idade=30&nome=Adrivan

?>