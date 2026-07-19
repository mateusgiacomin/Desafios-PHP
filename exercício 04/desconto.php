<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Porcentagem</title>
</head>
<body>
    <main>
    <?php
// Valor do produto
$valorProduto = 200;

// Calculo desconto
$desconto = $valorProduto * 0.10;

// Calcula o valor final com o desconto aplicado
$valorFinal = $valorProduto - $desconto;

// Exibe o valor final
echo "O valor do produto com 10% de desconto é: R$ " . $valorFinal . "<br><br>";

// var_dump para mostrar o tipo da variável e o seu valor
var_dump($valorFinal);
?>
    </main>
    
</body>
</html>