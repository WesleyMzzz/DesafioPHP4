<?php
$inicio = $fim = "";
$resultado = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $inicio = (int)$_POST['inicio'];
    $fim = (int)$_POST['fim'];

    for ($i = $inicio; $i <= $fim; $i++) {
        if ($i % 2 == 0) {
            $resultado .= $i . " ";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head><meta charset="UTF-8"><title>Intervalo Pares</title></head>
<body>
    <h2>Filtro de Pares</h2>
    <?php if ($resultado != ""): ?> <p>Pares: <?= $resultado ?></p> <?php endif; ?>

    <form method="post">
        Início: <input type="number" name="inicio" value="<?= $inicio ?>" required>
        Fim: <input type="number" name="fim" value="<?= $fim ?>" required>
        <input type="submit" value="Filtrar">
    </form>
</body>
</html>