<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Exercício 5</title>
</head>
<body>
    <h3>Média do Aluno</h3>
    <form method="POST">
        <label>Nota 1:</label> <input type="number" step="0.1" name="nota1" required><br><br>
        <label>Nota 2:</label> <input type="number" step="0.1" name="nota2" required><br><br>
        <button type="submit">Calcular Media</button>
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $nota1 = $_POST['nota1'];
        $nota2 = $_POST['nota2'];
        
        $media = ($nota1 + $nota2) / 2;
        $situacao = ($media >= 6.0) ? "Aprovado" : "Exame/Reprovado";

        echo "<p><strong>Media final:</strong> " . number_format($media, 1) . "</p>";
        echo "<p><strong>Situacao:</strong> $situacao</p>";
    }
    ?>
</body>
</html>