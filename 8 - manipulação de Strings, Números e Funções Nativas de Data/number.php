<?php

// round() : Arredonda um número
$valor = 10.5678;
echo round($valor, 2); // numero 2 determina a quantidade de casas decimais 

// ceil() e floor() : São funções de arredondamento
echo ceil(10.2); // arredonda para cima
echo floor(10.8); // arredonda para baixo

// abs() : retorna o valor absoluto de um número
echo abs(-150);

// min() e max() :  Retornam o menor e o maior valor 
$valores = [10, 50, 30, 5, 80];
echo min($valores);
echo max($valores);

// number_format : Formata números, especialmente útil para valores monetários
$valor1 = 1250.5;
echo number_format($valor1, 2, ',', '.'); // number_format(numero, casasDecimais, separadorDecimal, separadorMilhar); (retorna uma string formatada, não um número)

// rand() e random_int() : Geram números aleatórios.
echo rand(1, 100);
echo random_int(1, 100); // formato a ser usado quando precisar de segurança

?>