<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Ex 1</title>
</head>
<body>
    <h3>Descobrir Antecessor e Sucessor</h3>
    <form method="POST">
        <label>Digite um numero inteiro:</label>
        <input type="number" name="numero" required>
        <button type="submit">Calcular</button>
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $numero = $_POST['numero'];
        $antecessor = $numero - 1;
        $sucessor = $numero + 1;

        echo "<p><strong>Numero digitado:</strong> $numero</p>";
        echo "<p><strong>Antecessor:</strong> $antecessor</p>";
        echo "<p><strong>Sucessor:</strong> $sucessor</p>";
    }
    ?>
</body>
</html>