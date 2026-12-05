<?php
// Sessões : Diferente dos cookies as sessões armazenam os dados no servidor
// Utilizadas para - 
//  Manter usuários autenticados.
//  Armazenar informações temporárias.
//  Controlar permissões de acesso.
//  Criar carrinhos de compras.
//  Armazenar dados durante a navegação.

// iniciando uma sessão 
session_start(); // cria ou recupera uma sessão existente.
// deve ser executado antes de qualquer saída HTML ou texto para o navegador

// Armazenando informações na sessão

$_SESSION["usuario"] = "Adrivan";
$_SESSION["nivel"] = "Administrador";
echo "Sessão iniciada!";

// Recuperando informações da sessão
//  em recuperar.php

// excluindo informações
// em excluindo.php

?>