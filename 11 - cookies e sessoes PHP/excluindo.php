<?php
session_start();
unset($_SESSION["usuario"]);

// Ou destruindo completamente a sessão
session_start();
session_destroy(); // Encessa os dados da sessão no servidor


?>