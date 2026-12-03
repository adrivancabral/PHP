<?php
// Array : Uma estrutura que permite armazenar vários valores dentro de uma única variável
$nomes = ["Adrivan", "João", "Maria"];

echo $nomes[0];
echo $nomes[1];
echo $nomes[2];

// Arrays associativos :  permite utilizar chaves personalizadas em vez de índices numéricos
$usuario = [
    "nome" => "Adrivan",
    "idade" => 28,
    "email" => "adrivan@gmail.com"
];

$usuario["idade"] = 29; // Modifica um valor
$usuario["cidade"] = "São Pedro da Aldeia"; // Adiciona novas informaçôes
unset($usuario["email"]); // Remove uma informação

echo $usuario["nome"];
echo $usuario["idade"];

echo $usuario["cidade"];

// Percorrendo arrays associativos com foreach
$usuario1 = [
    "nome" => "Adrivan",
    "idade" => 28,
    "email" => "adrivan@gmail.com"
];

foreach ($usuario1 as $chave => $valor) {  // Recupera tanto a chave quanto o valor
    echo "$chave: $valor <br>"; 
} 

// Arrays multidimensionais 
$usuarios = [
 [
    "nome" => "Adrivan",
    "idade" => 28,
    "email" => "adrivan@gmail.com"
 ],
 [
    "nome" => "João",
    "idade" => 32,
    "email" => "joao@hotmail.com"
 ],
 [
    "nome" => "Maria",
    "idade" => 26,
    "email" => "maria@hotmail.com"
 ]   
];

echo $usuarios[0]["nome"];
echo $usuarios[2]["nome"];
echo $usuarios[0]["idade"];
echo $usuarios[2]["idade"];
echo "<br>";
echo "<hr>";

// percorrer um array multidimensional
foreach ($usuarios as $usuario) {
    echo "Nome: " . $usuario["nome"] . "<br>";
    echo "Idade: " .$usuario["idade"] . "<br>";
    echo "E-mail: " . $usuario["email"] . "<br>";

    echo "<hr>";
}

//  Outros recursos importantes 
//  Função	                    Finalidade
//  count($array)	            Conta os elementos
//  array_keys($array)	        Retorna todas as chaves
//  array_values($array)	    Retorna todos os valores
//  array_key_exists()	        Verifica se uma chave existe
//  in_array()	                Verifica se um valor existe
//  array_push()	            Adiciona elementos ao final
//  unset()	                    Remove um elemento
?>