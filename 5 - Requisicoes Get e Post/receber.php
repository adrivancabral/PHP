<?php

$nome = $_POST['nome'] ?? 'Visitante';
$cidade = $_POST['cidade'] ?? '';
echo "Olá, $nome! Você mora em $cidade.";

?>