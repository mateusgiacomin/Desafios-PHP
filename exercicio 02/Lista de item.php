<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Itens</title>
</head>

<body>
    <main>
        <?php
        //constante
        define("EMPRESA", "Móveis Simonetti");

        //array
        $itensTrabalho = ["Computador", "Periféricos", "Café"];

        // Exibe a frase para cada item do array
        foreach ($itensTrabalho as $item) {
            echo "A " . EMPRESA . " fornece: " . $item . "<br>";
        }
        ?>
    </main>
</body>

</html>