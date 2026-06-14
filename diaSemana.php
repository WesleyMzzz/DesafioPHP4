<?php
$dia = "";
$resultado = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $dia = (int)$_POST['dia'];
    switch ($dia) {
        case 1: $resultado = "Domingo"; break;
        case 2: $resultado = "Segunda-feira"; break;
        case 3: $resultado = "Terça-feira"; break;
        case 4: $resultado = "Quarta-feira"; break;
        case 5: $resultado = "Quinta-feira"; break;
        case 6: $resultado = "Sexta-feira"; break;
        case 7: $resultado = "Sábado"; break;
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head><meta charset="UTF-8"><title>Dia da Semana</title></head>
<body>
    <h2>Dia da Semana</h2>
    <?php if ($resultado != ""): ?> <p>Resultado: <?= $resultado ?></p> <?php endif; ?>

    <form method="post">
        Escolha o dia:
        <select name="dia">
            <option value="1" <?= $dia == 1 ? 'selected' : '' ?>>1</option>
            <option value="2" <?= $dia == 2 ? 'selected' : '' ?>>2</option>
            <option value="3" <?= $dia == 3 ? 'selected' : '' ?>>3</option>
            <option value="4" <?= $dia == 4 ? 'selected' : '' ?>>4</option>
            <option value="5" <?= $dia == 5 ? 'selected' : '' ?>>5</option>
            <option value="6" <?= $dia == 6 ? 'selected' : '' ?>>6</option>
            <option value="7" <?= $dia == 7 ? 'selected' : '' ?>>7</option>
        </select>
        <input type="submit" value="Verificar">
    </form>
</body>
</html>