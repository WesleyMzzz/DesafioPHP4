<?php
$distancia = $combustivel = "";
$consumo = null;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $distancia = (float)$_POST['distancia'];
    $combustivel = (float)$_POST['combustivel'];
    
    if ($combustivel > 0) {
        $consumo = $distancia / $combustivel;
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head><meta charset="UTF-8"><title>Consumo</title></head>
<body>
    <h2>Consumo de Combustível</h2>
    <?php if ($consumo !== null): ?>
        <p>Consumo Médio: <?= number_format($consumo, 2, ',', '.') ?> Km/L</p>
    <?php endif; ?>

    <form method="post">
        Distância (Km): <input type="number" step="0.1" name="distancia" value="<?= $distancia ?>" required><br><br>
        Combustível Gasto (L): <input type="number" step="0.1" name="combustivel" value="<?= $combustivel ?>" required><br><br>
        <input type="submit" value="Calcular Consumo">
    </form>
</body>
</html>