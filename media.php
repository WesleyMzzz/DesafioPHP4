<?php
$n1 = $n2 = "";
$situacao = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $n1 = (float)$_POST['n1'];
    $n2 = (float)$_POST['n2'];
    $media = ($n1 + $n2) / 2;

    if ($media >= 7) { $situacao = "Aprovado"; }
    elseif ($media >= 4) { $situacao = "Em Recuperação"; }
    else { $situacao = "Reprovado"; }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head><meta charset="UTF-8"><title>Média</title></head>
<body>
    <h2>Situação do Aluno</h2>
    <?php if (isset($media)): ?>
        <p>Média: <?= $media ?> - Situação: <?= $situacao ?></p>
    <?php endif; ?>

    <form method="post">
        Nota 1: <input type="number" step="0.1" min="0" max="10" name="n1" value="<?= $n1 ?>" required><br><br>
        Nota 2: <input type="number" step="0.1" min="0" max="10" name="n2" value="<?= $n2 ?>" required><br><br>
        <input type="submit" value="Calcular Média">
    </form>
</body>
</html>