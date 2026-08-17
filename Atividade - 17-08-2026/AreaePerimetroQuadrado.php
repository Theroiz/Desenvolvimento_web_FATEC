<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Ex 3</title>
</head>
<body>
    <h3>Area e Perimetro do Quadrado</h3>
    <form method="POST">
        <label>Tamanho do lado do quadrado:</label>
        <input type="number" step="any" name="lado" required>
        <button type="submit">Calcular</button>
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $lado = $_POST['lado'];
        $area = pow($lado, 2);
        $perimetro = 4 * $lado;

        echo "<p>Para um quadrado de lado $lado:</p>";
        echo "<ul>";
        echo "<li><strong>Area:</strong> $area</li>";
        echo "<li><strong>Perimetro:</strong> $perimetro</li>";
        echo "</ul>";
    }
    ?>
</body>
</html>