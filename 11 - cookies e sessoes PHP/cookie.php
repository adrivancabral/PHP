<?php
// Cookie : pequena informação armazenada no computador do usuário.
// Exemplo -
//  Nome do usuário.
//  Preferência de tema (claro ou escuro).
//  Idioma escolhido.
//  Preferência de visualização.

setcookie("usuario", "Adrivan", time() + 3600); 
// Usuario = Nome do cookie
// Adrivan = Valor armazenado
// time() = Horário atual em Unix Timestamp
// + 3600 = Expira em 3600 segundos (1 hora)
echo "Cookie criado!";

// Lendo um cookie - 
if (isset($_COOKIE["usuario"])) {
    echo "Olá, " . $_COOKIE["usuario"];
} else {
    echo "Usuário não encontrado!";
}

// Excluindo um Cookie - para excluir um cookie, pode definir a expiração no passado
setcookie("usuario", "", time() - 3600); // Solicita ao navegador que remova o cookie 
?>