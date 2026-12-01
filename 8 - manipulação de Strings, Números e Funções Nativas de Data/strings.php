<?php
// strlen : Retorna a quantidade de bytes de uma string 
$nome = "Adrivan";
echo strlen($nome); // 7

$texto = "Programação";
echo mb_strlen($texto, "UTF-8"); // Caracteres acentuados podem ocupar mais de um byte. Para contar carcteres corretamente em UTF-8 utilizar mb_strlen()

// strtoupper() e strtolower() : Transformam o texto em maiúsculas ou minúsculas
$nome1 = "Adrivan Cabral";
echo strtoupper($nome1); 
echo strtolower($nome1); 

echo mb_strtoupper("Programação", "UTF-8"); // Para textos com acentos, usar as versões multibyte
echo mb_strtolower("Programação", "UTF-8"); 

// trim() : Remove espaços em branco do início e do final de uma string 
$nome2 = "   Adrivan   ";
echo trim($nome); // Também existem ltrim() remove espaços do início (left) e rtrim() remove espaços do final (right)

// str_replace() : Substitui partes de um texto
$texto1 = "Eu gosto de Java";
$resultado = str_replace("Java", "PHP", $texto1);
echo $resultado; 

$texto2 = "Olá, mundo!";
$resultado1 = str_replace(
    ["Olá", "mundo"],
    ["Bom dia", "Adrivan"], // Dessa forma podemos subtituir vários elementos de uma vez
    $texto2
);
echo $resultado1;

// substr() : Extrai uma parte de uma string
$texto3 = "Programação PHP";
echo substr($texto3, 0, 11); // 0 = Posição inicial do texto. 11 = Quantidade de bytes a partir da posição inicial.
echo mb_substr($texto, 0, 11, "UTF-8"); // Forma correta para textos com acentuação

// explode() e implode() : Trabalham com divisão e união de strings
// explode() : transforma uma string em uma array
$frutas = "Maçã, Banana, Uva";
$array = explode(",", $frutas);
print_r($array);

// implode() : transforma uma array em uma string
$frutas1 = ["Maçã", "Banana", "Uva"];
echo implode(", ", $frutas1);


?>