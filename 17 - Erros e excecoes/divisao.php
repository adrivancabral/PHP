<?php
$numero1 = 100;
$numero2 = 0;
try {
    if ($numero2 == 0) {
        throw new Exception("Não é possivel dividir um número por zero!");
    }
    $resultado = $numero1 / $numero2;
    echo "Resultado: " . $resultado;
} catch (Exception $erro) {
    echo "Erro: " . $erro->getMessage();
}
?>