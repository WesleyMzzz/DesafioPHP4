<?php
$numeros = $_POST['numeros'] ?? ["", "", "", "", ""];
$maior = null;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // max() é uma função nativa do PHP que acha o maior valor de um array
    $maior = max($numeros);
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head><meta charset="UTF-8"><title>Maior Valor</title></head>
<body>
    <h2>Descobrir Maior Número</h2>
    <?php if ($maior !== null): ?> <p>O maior número digitado foi: <?= $maior ?></p> <?php endif; ?>

    <form method="post">
        <?php for($i=0; $i<5; $i++): ?>
            Número <?= $i+1 ?>: <input type="number" name="numeros[]" value="<?= $numeros[$i] ?>" required><br><br>
        <?php endfor; ?>
        <input type="submit" value="Achar o Maior">
    </form>
</body>
</html>