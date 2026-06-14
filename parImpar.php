<?php
$numero = "";
$resultado = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $numero = (int)$_POST['numero'];
    $resultado = ($numero % 2 == 0) ? "PAR" : "ÍMPAR";
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head><meta charset="UTF-8"><title>Par ou Ímpar</title></head>
<body>
    <h2>Par ou Ímpar</h2>
    <?php if ($resultado != ""): ?>
        <p>O número <?= $numero ?> é <?= $resultado ?>!</p>
    <?php endif; ?>

    <form method="post">
        Digite um número: <input type="number" name="numero" value="<?= $numero ?>" required><br><br>
        <input type="submit" value="Verificar">
    </form>
</body>
</html>