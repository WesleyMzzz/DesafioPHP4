<?php
$base = $altura = "";
$area = $perimetro = null;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $base = (float)$_POST['base'];
    $altura = (float)$_POST['altura'];
    
    $area = $base * $altura;
    $perimetro = 2 * ($base + $altura);
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head><meta charset="UTF-8"><title>Retângulo</title></head>
<body>
    <h2>Área e Perímetro</h2>
    <?php if ($area !== null): ?>
        <p>Área: <?= $area ?> m² | Perímetro: <?= $perimetro ?> m</p>
    <?php endif; ?>

    <form method="post">
        Base (m): <input type="number" step="0.1" name="base" value="<?= $base ?>" required><br><br>
        Altura (m): <input type="number" step="0.1" name="altura" value="<?= $altura ?>" required><br><br>
        <input type="submit" value="Calcular">
    </form>
</body>
</html>