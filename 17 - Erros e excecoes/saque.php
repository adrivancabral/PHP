<?php
$saldo = 1000;
$saque = 500;

try {
    if ($saque > $saldo) {
        throw new Exception("Seu saldo é insuficiente!<br>");
    }
    $saldo = $saldo - $saque;
    echo "Seu saldo atual é de: " . $saldo . "<br>"; 
} catch (Exception $erro) {
    echo "Erro: " . $erro->getMessage();
} finally {
    echo "Operação finalizada!";
}
?>