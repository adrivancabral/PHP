<?php
class Veiculoo {
    private string $marca;
    private string $modelo;
    private int $ano;
    private string $cor;

    public function __construct(string $marca, string $modelo, int $ano, string $cor) {
        $this->marca = $marca;
        $this->modelo = $modelo;
        $this->ano = $ano;
        $this->cor = $cor;
    }

    public function setMarca(string $marca): void {
        $this->marca = $marca;
    }

    public function setModelo(string $modelo): void {
        $this->modelo = $modelo;
    }

    public function setAno(int $ano): void {
        if ($ano < 1886 || $ano > (int) date("Y")) {
            echo "ERRO: Ano inválido!<br>";
            return;
        }
        $this->ano = $ano;
    }

    public function setCor(string $cor): void {
        $this->cor = $cor;
    }
    
    public function getMarca(): string {
        return $this->marca;
    }

    public function getModelo(): string {
        return $this->modelo;
    }

    public function getAno(): int {
        return $this->ano;    
    }

    public function getCor(): string {
        return $this->cor;
    }
}

$carro = new Veiculoo("", "", 0 , "");
$carro->setMarca("Hyundai");
$carro->setModelo("Azera");
$carro->setAno(2018);
$carro->setCor("Preto");

echo "Marca: " . $carro->getMarca() . "<br>";
echo "Modelo: " . $carro->getModelo() . "<br>";
if ($carro->getAno() > 0) {
    echo "Ano: " . $carro->getAno() . "<br>";
} else {
    echo "Digite um ano válido!<br>";
}   
echo "Cor: " . $carro->getCor() . "<br>";
?>