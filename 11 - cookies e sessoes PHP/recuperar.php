<?php
session_start();

echo "Usuário: " . $_SESSION["usuario"];
echo "<br>";
echo "Nível: " . $_SESSION["nivel"]; 
// mesmo em outra pasta, conseguimos recuperar as informações pois elas continuam armazenadas no servidor.

?>