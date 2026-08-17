<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Ex 4</title>
</head>
<body>
    <h3>Maior e Menor Numero
    </h3>
    <form method="POST">
        <label>Numero
 1:</label> <input type="number" name="n1" required><br><br>
        <label>Numero
 2:</label> <input type="number" name="n2" required><br><br>
        <label>Numero
 3:</label> <input type="number" name="n3" required><br><br>
        <button type="submit">Verificar</button>
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $n1 = $_POST['n1'];
        $n2 = $_POST['n2'];
        $n3 = $_POST['n3'];

        $maior = max($n1, $n2, $n3);
        $menor = min($n1, $n2, $n3);

        echo "<p>Os Numeros digitados foram: $n1, $n2 e $n3</p>";
        echo "<p><strong>Maior Numero:</strong> $maior</p>";
        echo "<p><strong>Menor Numero:</strong> $menor</p>";
    }
    ?>
</body>
</html>