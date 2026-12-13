<?php

abstract class Funcionario {
    abstract public function calcularSalario(): float;
}

class FuncionarioCLT extends Funcionario {
    public function calcularSalario(): float {
        return 3000.00;
    }
}

class FuncionarioPJ extends Funcionario {
    public function calcularSalario(): float {
        return 5000.00;
    }
}

function exibirSalario(Funcionario $funcionario): void {
    echo $funcionario->calcularSalario() . "<br>";
}

$funcionarioclt = new FuncionarioCLT;
$funcionariopj = new FuncionarioPJ;

exibirSalario($funcionarioclt);
exibirSalario($funcionariopj);
?>