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
// Constante nome da agencia
define("NOME_AGENCIA", "Agência Viraliza");

// Array das 03 empresas
$marcas = ["Móveis Simonetti", "Samsung", "Red Bull"];

// Variavel dos valores
$totalInfluenciadores = 4;
$receitaTotal = 10000; // Valor bruto
$taxaAgencia = 0.20; // 20% de comissão
$caixasBrindes = 25; // Recebidos
$notaCampanha = 5; // Nota inicial


// CÁLCULOS FINANCEIROS E LÓGICOS

// 1. Calculando a parte da agência primeiro
$valorRetidoAgencia = $receitaTotal * $taxaAgencia;

// 2. Dividindo o que sobrou entre os criadores
$pagamentoPorCriador = ($receitaTotal - $valorRetidoAgencia) / $totalInfluenciadores;

// 3. Calculando quantas caixas vão sobrar na agência
$caixasSobra = $caixasBrindes % $totalInfluenciadores;

// 4. Calculando o multiplicador viral elevando a nota ao quadrado
$potencialViral = $notaCampanha ** 2;


// EXIBINDO O RELATÓRIO NA TELA

// Usando o ponto (.) para concatenar a constante no título
echo "<h2>Relatório da agência: " . NOME_AGENCIA . "</h2>";

// Usando aspas simples para imprimir o texto literal, provando que o PHP ignora a variável aqui
echo 'Lembrete: A $receitaTotal bruta não é o seu lucro final! <br><br>';

// Usando aspas duplas para interpolar (ler os valores) das variáveis de forma direta
echo "A campanha arrecadou um total de R$ $receitaTotal. <br>";
echo "A nossa agência reteve R$ $valorRetidoAgencia de comissão. <br>";
echo "O valor depositado para cada um dos $totalInfluenciadores influenciadores será de R$ $pagamentoPorCriador. <br>";
echo "Tínhamos $caixasBrindes caixas de recebidos. Após dividir igualmente, vão sobrar $caixasSobra caixas aqui no escritório. <br>";
echo "A campanha atingiu um Potencial Viral incrível de $potencialViral pontos! <br><br>";


// INVESTIGAÇÃO DE DADOS

echo "<strong>Conferindo os dados do array de patrocinadores:</strong><br>";
var_dump($marcas);
?>
    </main>
</body>
</html>