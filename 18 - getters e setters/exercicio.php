<?php
class Produto {
    private string $nome;
    private float $preco = 0.0;

    public function setNome(string $nome): void {
        $this->nome = $nome;
    }

    public function getNome(): string {
        return $this->nome;
    }

    public function setPreco(float $preco): void {
        if ($preco <= 0) {
            echo "O valor não está correto!";
            return;
        }
        $this->preco = $preco;
    }

    public function getPreco(): float {
        return $this->preco;
    }
}

$produto = new Produto();
$produto->setNome("Biscoito");
$produto->setPreco(2.99);

if ($produto->getPreco() > 0) {
    echo $produto->getNome();
    echo "<br>";
    echo $produto->getPreco();
}
?>