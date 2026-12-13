<?php
class Veiculo {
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

    public function cadastrar() {
        echo "Marca: " . $this->marca . "<br>";
        echo "Modelo: " . $this->modelo . "<br>";
        echo "Ano: " . $this->ano . "<br>";
        echo "Cor: " . $this->cor . "<br>";
    }

    public function getMarca() {
        return $this->marca;
    }

    public function setMarca(string $marca) {
        $this->marca = $marca;
    }

    public function getModelo() {
        return $this->modelo;
    }

    public function getAno() {
        return $this->ano;
    }
}
?>