<?php
date_default_timezone_set("America/Sao_Paulo"); // Configuração de horário 
// date() : retorna uma data ou horario formatado
echo date("d/m/y");
// Caractere	Significado
//  d	Dia com dois dígitos
//  m	Mês com dois dígitos
//  Y	Ano com quatro dígitos
//  H	Hora (00–23)
//  i	Minutos
//  s	Segundos
//  w	Dia da semana (0–6)
//  l	Nome completo do dia

echo date("d/m/Y H:i:s");

// time() : retorna o timestamp unix - quantidade de segundos desde 01/01/1970 às 00:00:00 UTC
echo time();

// strtotime() : converte uma descrição de data e hora em timestamp
$data = strtotime("2026-12-25");
echo date("d/m/Y", $data);

echo date("d/m/Y", strtotime("+7 days"));
echo date("d/m/Y", strtotime("-1 month"));
echo date("d/m/Y", strtotime("next Monday"));

// DateTime : Permite criar, modificar, comparar e formatar datas
$data1 = new DateTime();
echo $data1->format("d/m/Y H:i:s");

$data2 = new DateTime("2026-12-01");
$data2->modify("+10 days"); // Modifica a data
echo $data2->format("d/m/Y"); // formata a data

// Calculando diferenças entre datas : diff()
$data3 = new DateTime("2026-12-01");
$data4 = new DateTime("2026-12-25");
$diferenca = $data3->diff($data4);
echo $diferenca->days;  // 24 dias

// Definindo fuso horário : OBS - Sempre configurar o fuso horário no início do PHP - date_default_timezone_set("America/Sao_Paulo");
date_default_timezone_set("America/Sao_Paulo"); // Configuração de horário 

?>