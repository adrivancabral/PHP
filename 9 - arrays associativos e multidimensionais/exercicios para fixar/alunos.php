<?php
$alunos = [
    [
        "nome" => "João",
        "idade" => 16,
        "nota" => 8
    ],

    [
        "nome" => "Maria",
        "idade" => 15,
        "nota" => 9
    ],

    [
        "nome" => "Juliana",
        "idade" => 17,
        "nota" => 10
    ]
];

foreach ($alunos as $aluno) {
    echo "Nome: " . $aluno["nome"] . "<br>";
    echo "Nota: " . $aluno["nota"] . "<br>";
    echo "<hr>";
};

$notasTotal = 0;
foreach ($alunos as $aluno) {
    $notasTotal += $aluno["nota"];
}

$quantidadeAlunos = count($alunos);
$media = $notasTotal / $quantidadeAlunos;
echo "Média da turma: " . number_format($media, 2) . "<br>";

$melhorAluno = $alunos[0];
foreach ($alunos as $aluno) {
    if ($aluno["nota"] > $melhorAluno["nota"]) {
        $melhorAluno = $aluno;
    }
}
echo "Maior nota: {$melhorAluno["nome"]} ({$melhorAluno["nota"]}) <br>";

echo "Alunos cadastrados: $quantidadeAlunos";
?>