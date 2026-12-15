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


//  Palavra-chave   Finalidade

//  namespace	    Define o espaço de nomes de uma classe.
//  use	            Importa uma classe de outro Namespace.
//  as	            Cria um apelido para uma classe.
//  require_once	Carrega um arquivo PHP apenas uma vez.
//  \	            Separa os níveis de um Namespace ou indica uma referência global.
?>