<?php
require_once "usuario.php";
require_once "sistema.php";

use Sistema\Usuario;
use Administracao\Usuario as UsuarioAdmin; // A classe usuario da pagina de administrador passa a usar UsuarioAdmin

$usuario = new Usuario();
$administador = new UsuarioAdmin();

$usuario->cadastrar();
echo "<br>";
$administador->cadastrar();
?>