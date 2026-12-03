<?php

$nome = "Adrivan";
$curso = "Engenharia da Computação";
$objetivo = "Trabalhar em um empresa que desenvolva tecnologias para aviação";

file_put_contents("perfil.txt", "Perfil -");
$perfil = fopen("perfil.txt", "a");
fwrite($perfil, ("\nNome: " . $nome));
fwrite($perfil, ("\nCurso: " . $curso));
fwrite($perfil, ("\nObjetivo: " . $objetivo ));
fclose($perfil);

$perfil = fopen("perfil.txt", "a");
fwrite($perfil, "\nExperiência: Desenvolvedor PHP em formação" );
fclose($perfil);

if (file_exists("perfil.txt")) { // Verifica se o arquivo existe antes de tentar abrir
    $conteudo = file_get_contents("perfil.txt");
    echo nl2br($conteudo); // nl2br quebra as linhas no nevagador.
} else {
    echo "Arquivo não encontrado!";
}
?>