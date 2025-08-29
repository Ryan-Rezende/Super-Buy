<?php
require '../controller/config.php';
//Mais caros e mais baratos
$dados = $pdo->query('SELECT nome, preco FROM produtos ORDER BY preco DESC LIMIT 3')->fetchAll(PDO::FETCH_ASSOC);
$dados2 = $pdo->query('SELECT nome, preco FROM produtos ORDER BY preco LIMIT 3')->fetchAll(PDO::FETCH_ASSOC);

$nomes = array();
$precos = array();

$nomes2 = array();
$precos2 = array();

foreach ($dados as $dado) {
    $nomes[] = $dado['nome'];
    $precos[] = $dado['preco'];
}
foreach ($dados2 as $dado) {
    $nomes2[] = $dado['nome'];
    $precos2[] = $dado['preco'];
}

// quantidade de itens vendidos
$itens = $pdo->query('SELECT p.id, p.nome, p.preco, p.figura, COUNT(c.id_produto) as total_unidades_vendidas
FROM compras c
JOIN produtos p ON c.id_produto = p.id
GROUP BY p.id, p.nome, p.preco, p.figura
ORDER BY total_unidades_vendidas DESC
LIMIT 3;
')->fetchAll(PDO::FETCH_ASSOC);

$produto = array();
$quantidades = array();

foreach ($itens as $item) {
    $produto[] = $item['nome'];
    $quantidades[] = $item['total_unidades_vendidas'];
}
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>home</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://cdn.plot.ly/plotly-2.32.0.min.js" charset="utf-8"></script>
</head>

<body>
    <?php include 'nav_bar.php'; ?>

    <div id="produtos_mais_vendidos" style="width:600px;height:450px;"></div>
    <div id="produtos_mais_caros" style="width:600px;height:250px;"></div>
    <div id="produtos_mais_baratos" style="width:600px;height:250px;"></div>

    <script>
        var produto = <?php echo json_encode($produto); ?>;
        var quantidades = <?php echo json_encode($quantidades); ?>;

        var data = [{
            values: quantidades,
            labels: produto,
            type: 'pie'
        }];

        var layout = {
            title: 'Produtos Mais Vendidos',
            height: 400,
            width: 500
        };

        Plotly.newPlot('produtos_mais_vendidos', data, layout);
    </script>

    <script>
        var nomes = <?php echo json_encode($nomes); ?>;
        var precos = <?php echo json_encode($precos); ?>;

        var data2 = [];
        for (var i = 0; i < nomes.length; i++) {
            var trace = {
                x: [nomes[i]],
                y: [precos[i]],
                type: 'bar',
                name: nomes[i]
            };
            data2.push(trace);
        }

        var layout2 = {
            barmode: 'group',
            title: 'Top 3 Produtos Mais Caros',
            xaxis: { title: 'Produtos' },
            yaxis: { title: 'Preço' }
        };

        Plotly.newPlot('produtos_mais_caros', data2, layout2);
    </script>

    <script>
        var nomes2 = <?php echo json_encode($nomes2); ?>;
        var precos2 = <?php echo json_encode($precos2); ?>;

        var data3 = [];
        for (var i = 0; i < nomes2.length; i++) {
            var trace = {
                x: [nomes2[i]],
                y: [precos2[i]],
                type: 'bar',
                name: nomes2[i]
            };
            data3.push(trace);
        }

        var layout3 = {
            barmode: 'group',
            title: 'Top 3 Produtos Mais Baratos',
            xaxis: { title: 'Produtos' },
            yaxis: { title: 'Preço' }
        };

        Plotly.newPlot('produtos_mais_baratos', data3, layout3);
    </script>

</body>

</html>