<?php
class pessoa1 {
    public string $nome;
    public int $idade;
    public string $profissao;
    public string $cidade;

    public function apresentar() {
        echo "Nome: ". $this->nome . "<br>";
        echo "Idade: " . $this->idade . "<br>";
        echo "Profissão: " . $this->profissao. "<br>";
        echo "Cidade: " . $this->cidade . "<br>";
    }

    public function trabalhar() {
        echo "$this->nome está trabalhando!";
    }
}

$meuPerfil1 = new pessoa1();

$meuPerfil1->nome = "Adrivan";
$meuPerfil1->idade = 30;
$meuPerfil1->profissao = "Desenvolvedor de Sistemas";
$meuPerfil1->cidade = "São Pedro da Aldeia";

$meuPerfil1->apresentar();
$meuPerfil1->trabalhar();
?>