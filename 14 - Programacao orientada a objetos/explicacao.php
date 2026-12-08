<?php
// +++ Classe : Uma classe funciona como um molde, uma planta ou um projeto. Em uma representação de um carro em PHP, a classe define quais características e comportamentos um carro terá.
// Ex - 
// O carro pode ter * Marca * Modelo * Cor * Ano
// E pode realizar ações como *Ligar *Desligar *Acelerar *Frear

// +++ Objeto: É uma instância criada a partir da classe. 
// Ex - Carro1 = HB20, Carro2 = Corolla e Carro3 = Civic
// Todos foram criados usando o mesmo molde, mas cada um possui suas própias características 

class Carro {

}

$meuCarro = new Carro(); // Variável que recebe o objeto --- Palavra-chave que cria um novo objeto --- classe utilizada para criar o objeto 

// +++ Atributos : São características ou informaçôes que pertecem a um objeto.

class Carroo {
    public string $marca; // public define que o atributo pode ser acessado publicamente
    public string $modelo;
    public int $ano;
    public string $cor; 
}

$meuCarroo = new Carroo();

$meuCarroo->marca = "Hyundai";
$meuCarroo->modelo = "HB20s";
$meuCarroo->ano = 2014;
$meuCarroo->cor = "Preto";

echo $meuCarroo->marca; // Acesse o atributo marca do objeto $meuCarroo
echo "<br>";
// +++ Métodos : Se os atributos representam as características de um objeto, os métodos representam seus comportamentos

class Aviao {
    public string $marca;
    public string $modelo;

    public function ligar() {
        echo "O avião está ligado!";
    }

    public function acelerar() {
        echo "O avião está acelerando!";
    }
}

$meuAviao = new Aviao();
$meuAviao->ligar();
echo "<br>";
$meuAviao->acelerar();
?>