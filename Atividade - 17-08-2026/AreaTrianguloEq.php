<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Ex 2</title>
</head>
<body>
    <h3>Area do Triangulo Equilatero</h3>
    <form method="POST">
        <label>Tamanho do lado:</label>
        <input type="number" step="any" name="lado" required>
        <button type="submit">Calcular</button>
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $lado = $_POST['lado'];
        $area = (pow($lado, 2) * sqrt(3)) / 4;

        echo "<p>A area do triangulo equilatero de lado $lado e: <strong>" . number_format($area, 2) . "</strong></p>";
    }
    ?>
</body>
</html>