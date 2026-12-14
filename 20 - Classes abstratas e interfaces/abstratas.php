<?php
// Classes Abstratas (Abstract class) - É uma classe que serve como modelo para outras classes, Ela não pode ser instanciada diretamente com new. Seu objetivo é ser herdada por outra classe.
abstract class Funcionario00 { // Define a classe abstrata
    public string $nome;
    public function __construct(string $nome) {
        $this->nome = $nome;
    }
    abstract public function calcularSalario(): float; // Define um método abstrato
}
// Classes filhas :
class FuncionarioCLT00 extends Funcionario00 {
    public function calcularSalario(): float {
        return 3000.00;
    }
}

class FuncionarioPJ00 extends Funcionario00 {
    public function calcularSalario(): float {
        return 5000.00;
    }
}

$clt = new FuncionarioCLT00("João");
$pj = new FuncionarioPJ00("Carlos");

echo $clt->nome . " - " . $clt->calcularSalario();
echo "<br>";
echo $pj->nome . " - " . $pj->calcularSalario();
?>