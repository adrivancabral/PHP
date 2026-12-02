<?php

// Simulando Lenny Grana
$despesas = [
    [
        "descricao" => "Supermercado",
        "categoria" => "Alimentação",
        "valor" => 350.00
    ],
    [
        "descricao" => "Gasolina",
        "categoria" => "Transporte",
        "valor" => 200.00
    ],
    [
        "descricao" => "Internet",
        "categoria" => "Moradia",
        "valor" => 100.00 
    ]
];

$total = 0;

foreach ($despesas as $despesa) {
    echo $despesa["descricao"] . " - ";
    echo "R$ " . number_format($despesa["valor"], 2, ",", ".") . "<br>";
    $total += $despesa["valor"];
}

echo "<hr>";
echo "Total de despesas R$: " . number_format($total, 2, ",", ".");

?>