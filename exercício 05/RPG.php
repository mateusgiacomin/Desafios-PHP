<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RPG</title>
</head>
<body>
    <main>
    <?php
// Array com ficha
$dadosGuerreiro = [
    "nome" => "Geralt of Rivia",
    "vida" => 100,
    "força" => 15
];

// Calcula o Dano Crítico: (força + vida) elevado ao quadrado
$somaAtributos = $dadosGuerreiro["força"] + $dadosGuerreiro["vida"];
$danoCritico = pow($somaAtributos, 2);

//formatar os numeros
$danoFormatado = number_format($danoCritico, 0);

// Exibe os resultados
echo "Guerreiro: " . $dadosGuerreiro["nome"] . "<br>";
echo "Dano Crítico calculado: " . $danoFormatado;
?>
    </main>
</body>
</html>