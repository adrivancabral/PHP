<?php
// Interfaces (interface) : Ela funciona como um contrato, determina quais métodos uma classe precisa implementar, mas não define como esses métodos funcionarão.
interface Pagamento { 
    public function processarPagamento(float $valor): bool; // Exige que qualquer classe que a implemente tenha o método processarPagamento()
    }

class CartaoCredito implements Pagamento { // Utilizado para implementar uma interface
    public function processarPagamento(float $valor): bool {
        echo "Pagamento de R$ $valor  realizado no cartão.";
        return true;
    }  
}

class Pix implements Pagamento {
    public function processarPagamento(float $valor): bool {
        echo "Pagamento de R$ $valor realizado via PIX.";
        return true;
    }
}

$cartao = new CartaoCredito();
$pix = new Pix();

$cartao->processarPagamento(150.00);
echo "<br>";
$pix->processarPagamento(250.00); // As duas classes seguem o mesmo contrato, mas executam o pagamento de maneiras diferentes.

//  Característica	                Classe abstrata	            Interface
//  Palavra-chave	                abstract class	            interface
//  Utilização	                    extends	                    implements
//  Pode ter atributos	            Sim	                        Não como propriedades de instância
//  Pode ter métodos implementados	Sim	                        Sim, por meio de métodos default não existem em PHP; interfaces podem ter constantes e declarações de métodos
//  Pode ter métodos abstratos	    Sim	                        Sim, seus métodos são contratos
//  Pode ser instanciada	        Não	                        Não
//  Uma classe pode usar várias	    Herda apenas uma classe	    Pode implementar várias interfaces

// Uma classe pode herdar somente uma classe, mas pode implementar várias interfaces

// class Smartphone implements Camera, GPS, Bluetooth {

// }

// Quando utilizar cada uma? 
// - Classe abstrata: quando várias classes compartilham características e comportamentos em comum.
// - Interface: quando você quer estabelecer um contrato que diferentes classes precisam cumprir, mesmo que não tenham relação de herança entre si.
?>