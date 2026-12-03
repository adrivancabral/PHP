<?php
// Observação para minha próxima construção: Não há necessidade de percorrer a array várias vezes.

$lancamentos = [
    [
        "descricao" => "Mercado",
        "tipo" => "Despesa",
        "categoria" => "Alimentação",
        "valor" => 530
    ],
     [
        "descricao" => "Água",
        "tipo" => "Despesa",
        "categoria" => "Moradia",
        "valor" => 176
    ],
    [
        "descricao" => "Pneu",
        "tipo" => "Despesa",
        "categoria" => "Carro",
        "valor" => 210
    ],
    [
        "descricao" => "Ração",
        "tipo" => "Despesa",
        "categoria" => "Cachorros",
        "valor" => 160
    ],
    [
        "descricao" => "Uber/99",
        "tipo" => "Receita",
        "categoria" => "Trabalho",
        "valor" => 2200
    ],
    [
        "descricao" => "Uber/99",
        "tipo" => "Receita",
        "categoria" => "Trabalho",
        "valor" => 1200
    ]
];

foreach ($lancamentos as $lancamento) {
    echo "Lançamento: " . $lancamento["descricao"] . "<br>";
    echo "Tipo: " . $lancamento["tipo"] . "<br>";
    echo "Categoria: " . $lancamento["categoria"] . "<br>";
    echo "Valor: R$ " . number_format($lancamento["valor"], 2, ',','.') . "<br>";

    echo "<hr>";
}

$totalReceitas = 0;
foreach ($lancamentos as $lancamento) {
    if ($lancamento["tipo"] == "Receita") {
        $totalReceitas = $totalReceitas + $lancamento["valor"];
    }
}
echo "Total de receitas: R$ " . number_format($totalReceitas, 2, ',' , '.') . "<br>";

$totalDespesas = 0;
foreach ($lancamentos as $lancamento) {
    if ($lancamento["tipo"] == "Despesa") {
        $totalDespesas = $totalDespesas + $lancamento["valor"];
    }
}
echo "Total de despesas: R$ " . number_format($totalDespesas, 2, ',' , '.') . "<br>";

$saldoFinal = $totalReceitas - $totalDespesas;
echo "Saldo final: R$ " . number_format($saldoFinal, 2, ',' , '.') . "<br>";
echo "<hr>";

foreach ($lancamentos as $lancamento) {
    if ($lancamento["tipo"] == "Despesa") {
        echo "Lançamento: " . $lancamento["descricao"] . "<br>";
        echo "Tipo: " . $lancamento["tipo"] . "<br>";
        echo "Categoria: " . $lancamento["categoria"] . "<br>";
        echo "Valor: R$ " . number_format($lancamento["valor"], 2, ',','.') . "<br>";

        echo "<hr>";
    }
}
?>