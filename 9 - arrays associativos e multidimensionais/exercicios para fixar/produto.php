<?php

$produtos = [
    "Nome" => "Teclado",
    "Preço" => 150,
    "Estoque" => 12
];

$produtos["Estoque"] = 8; // modifica  o estoque 
$produtos["Categoria"] = "Periféricos"; // adiciona uma nova chave e adiciona um valor a ela 
$produtos["Marca"] = "Logitech";

foreach ($produtos as $chave => $valor) {
    echo "$chave: $valor <br>"; // Exibe tanto a chave quanto o valor 
};
?>