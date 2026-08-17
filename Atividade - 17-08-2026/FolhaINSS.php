<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Ex 6</title>
</head>
<body>
    <h3>Folha de Pagamento</h3>
    <form method="POST">
        <label>Quantidade de Salarios Minimos:</label>
        <input type="number" step="0.01" name="qtdSalarios" required>
        <button type="submit">Gerar Folha</button>
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $qtdSalariosMinimos = $_POST['qtdSalarios'];
        $refSalarioMinimo = 1621.00;
        
        $salarioBruto = $qtdSalariosMinimos * $refSalarioMinimo;
        $aliquota = 0;

        if ($salarioBruto >= 1621.00 && $salarioBruto <= 2430.00) {
            $aliquota = 0.075;
        } elseif ($salarioBruto > 2430.00 && $salarioBruto <= 3240.00) {
            $aliquota = 0.09;
        } elseif ($salarioBruto > 3240.00 && $salarioBruto <= 4860.00) {
            $aliquota = 0.12;
        } elseif ($salarioBruto > 4860.00) {
            $aliquota = 0.14;
        } else {
            $aliquota = 0;
        }

        $valorInss = $salarioBruto * $aliquota;
        $salarioLiquido = $salarioBruto - $valorInss;

        echo "<h4>--- RESULTADO ---</h4>";
        echo "<ul>";
        echo "<li><strong>Salario Bruto:</strong> R$ " . number_format($salarioBruto, 2, ',', '.') . "</li>";
        echo "<li><strong>Desconto INSS (" . ($aliquota * 100) . "%):</strong> R$ " . number_format($valorInss, 2, ',', '.') . "</li>";
        echo "<li><strong>Salario Liquido:</strong> R$ " . number_format($salarioLiquido, 2, ',', '.') . "</li>";
        echo "</ul>";
    }
    ?>
</body>
</html>