<?php
$notas = $_POST['notas'] ?? ["", "", "", "", ""];
$media = null;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // array_sum soma todos os valores e count conta quantos tem
    $media = array_sum($notas) / count($notas);
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head><meta charset="UTF-8"><title>Média 5 notas</title></head>
<body>
    <h2>Média de 5 Notas</h2>
    <?php if ($media !== null): ?> <p>Média: <?= number_format($media, 2) ?></p> <?php endif; ?>

    <form method="post">
        <?php for($i=0; $i<5; $i++): ?>
            Nota <?= $i+1 ?>: <input type="number" step="0.1" min="0" max="10" name="notas[]" value="<?= $notas[$i] ?>" required><br><br>
        <?php endfor; ?>
        <input type="submit" value="Calcular">
    </form>
</body>
</html>