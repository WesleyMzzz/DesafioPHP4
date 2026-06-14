<?php
$n = "";
$soma = null;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $n = (int)$_POST['n'];
    $soma = 0;
    for ($i = 1; $i <= $n; $i++) {
        $soma += $i;
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head><meta charset="UTF-8"><title>Somatório</title></head>
<body>
    <h2>Soma de 1 até N</h2>
    <?php if ($soma !== null): ?> <p>Soma total: <?= $soma ?></p> <?php endif; ?>

    <form method="post">
        Valor de N: <input type="number" min="1" name="n" value="<?= $n ?>" required>
        <input type="submit" value="Somar">
    </form>
</body>
</html>