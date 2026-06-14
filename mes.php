<?php
$mes = $resultado = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $mes = (int)$_POST['mes'];
    switch ($mes) {
        case 1: $resultado = "Janeiro"; break;
        case 2: $resultado = "Fevereiro"; break;
        case 3: $resultado = "Março"; break;
        case 4: $resultado = "Abril"; break;
        case 5: $resultado = "Maio"; break;
        case 6: $resultado = "Junho"; break;
        case 7: $resultado = "Julho"; break;
        case 8: $resultado = "Agosto"; break;
        case 9: $resultado = "Setembro"; break;
        case 10: $resultado = "Outubro"; break;
        case 11: $resultado = "Novembro"; break;
        case 12: $resultado = "Dezembro"; break;
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head><meta charset="UTF-8"><title>Mês</title></head>
<body>
    <h2>Mês por Extenso</h2>
    <?php if ($resultado != ""): ?> <p>Mês: <?= $resultado ?></p> <?php endif; ?>

    <form method="post">
        Número do mês: <input type="number" min="1" max="12" name="mes" value="<?= $mes ?>" required>
        <input type="submit" value="Descobrir">
    </form>
</body>
</html>