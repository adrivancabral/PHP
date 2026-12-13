<?php
// Try : Tenta executar determinado código 
// catch : Captura a execeção caso aconteça algum problema

try {
    echo "Iniciando o sistema...<br>";
    throw new Exception("Ocorreu um erro!");
    echo "Sistema funcionando!"; // Essa mensagem não foi mostrada pois quando o PHP encontrou o throw, ele lançou uma exceção e interrompeu a execução do bloco try e passou para o catch 
} catch (Exception $erro) {
    echo "Erro: " . $erro->getMessage();
}

echo "<hr>";
// Throw : É utilizado para lançar uma exceção manualmente

// Sistema bancário que não permite depositos negativos -
$valor = -100;
try {
    if ($valor <= 0) {
        throw new Exception("O valor do depósito precisa ser positivo!");
    }
    echo "Depósito realizado!";
} catch (Exception $erro) {
    echo $erro->getMessage();
}
echo "<hr>";
// getMessage() : Quando captura uma exceção, a variável $erro recebe o objeto da exceção e utiliza para recuperar a mensagem que foi definida no throw
// Outros métodos -

//  getMessage()	    Retorna a mensagem do erro.
//  getCode()	        Retorna o código da exceção.
//  getFile()	        Informa o arquivo onde ocorreu.
//  getLine()	        Informa a linha associada à exceção.

// Finally : É executado depois do try e do catch, independente de ter ocorrido uma exceção 

try {
    echo "Executando operação...<br>";
    throw new Exception("Falha na operação");
} catch (Exception $erro) {
    echo $erro->getMessage() . "<br>";
} finally {
    echo "Finalizando operação.";
}

// RESUMO : 

//  Comando-	    Significado-
//  try	            Tenta executar um código.
//  catch	        Captura uma exceção.
//  throw	        Lança uma exceção.
//  new             Exception()	Cria uma exceção.
//  getMessage()	Recupera a mensagem.
//  finally	        Executa a finalização.
?>