<?php
// Getters e Setters - Métodos utilizados para controlar o acesso aos atributos de uma classe.
// Getter (get): Permite consultar ou ler o valor de um atributo
// Setter (set): Permite modificar o valor de um atributo de maneiro controlada

class Pessoa1 {
    private string $nome = "Adrivan";
    private int $idade = 0;

    public function getNome(): string {
        return $this->nome;
    }

    public function setIdade(int $idade): void {
        if ($idade < 0) { // impede que uma idade negativa seja cadastrada
            echo "Idade inválida";
            return;
        }
        $this->idade = $idade;
    }

    public function getIdade(): int {
        return $this->idade;
    }
}

$pessoa = new Pessoa1();
echo $pessoa->getNome();
echo "<br>";
$pessoa->setIdade(15); // Modifica o atributo 
echo "<br>";
echo $pessoa->getIdade(); // Consulta o atributo

// RESUMO - 

//  Método	    Função	             Exemplo

//  Getter	    Consultar um atributo           getNome()
//  Setter	    Modificar um atributo           setNome()
//  private	    Proteger o atributo	            private string $nome
//  return	    Devolver um valor	            return $this->nome
//  void	    Indicar ausência de retorno	    : void
?>