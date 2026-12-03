<?php

// Manipulação de arquivos em PHP
// Criando e escrevendo arquivos com file_put_contents():

$conteudo = "Meu primeiro arquivo criado com PHP!";
file_put_contents("dados.txt", $conteudo); // Se já existir, o conteúdo anterior será substituído.

// Lendo arquivos com file_get_contents()

$conteudo = file_get_contents("dados1.txt"); // Lê todo o conteúdo do arquivo e retorna ele como uma string.
echo $conteudo; 

// Escrevendo arquivos com fwrite() : primeiro precisamos abrir o arquivo com fopen()

$arquivo = fopen("dados1.txt", "w"); // Abre
fwrite($arquivo, "Aprendendo PHP!"); // Escreve 
fclose($arquivo); // Fecha

//  Modo    Comportamento
//  "r"     Abre somente para leitura
//  "w"	    Escreve, apagando o conteúdo anterior
//  "a"	    Acrescenta conteúdo ao final
//  "r+"	Leitura e escrita
//  "w+"	Leitura e escrita, apagando o conteúdo anterior
//  "a+"	Leitura e escrita, acrescentando ao final



?>