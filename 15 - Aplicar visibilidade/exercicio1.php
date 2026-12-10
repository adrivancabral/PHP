<?php
class Pessoa {
    public string $nome;
    private int $idade;
    protected string $profissao;

    public function mostrarIdade() {
        echo $this->idade;
    }

    public function mostrarProfissao() {
        echo $this->profissao;
    }

    public function __construct( string $nome, int $idade, string $profissao) {
        $this->nome = $nome;
        $this->idade = $idade;
        $this->profissao = $profissao;
    }

    public function apresentar() {
        echo "Nome: " . $this->nome . "<br>";
        echo "Idade: " . $this->idade . "<br>";
        echo "Profissao: " . $this->profissao . "<br>"; 
    }
}

$perfil = new Pessoa("Adrivan de Azevedo Santos Cabral", 30, "Desenvolvedor de Sistemas");
$perfil->apresentar();
?>