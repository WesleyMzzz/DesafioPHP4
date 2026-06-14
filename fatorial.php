<?php
$num = "";
$fatorial = null;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $num = (int)$_POST['num'];
    $fatorial = 1;
    for ($i = $num; $i > 1; $i--) {
        $fatorial *= $i;
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head><meta charset="UTF-8"><title>Fatorial</title></head>
<body>
    <h2>Cálculo de Fatorial</h2>
    <?php if ($fatorial !== null): ?> <p><?= $num ?>! = <?= $fatorial ?></p> <?php endif; ?>

    <form method="post">
        Número: <input type="number" min="0" name="num" value="<?= $num ?>" required>
        <input type="submit" value="Calcular">
    </form>
</body>
</html>