<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <main>
<?php
// Valor em reais 
$reais = 100;

// Cotação
$cotacao = 5.75;

// Conta das variaveis
$resultado = $reais / $cotacao;

// Formata o número para ter apenas 2 casas decimais
$resultadoFormatado = number_format($resultado, 2);

// Exibe o resultado usando aspas duplas de forma direta, seguindo o desafio
echo "$100 valem U$ $resultadoFormatado";
?>
    </main>
</body>
</html>