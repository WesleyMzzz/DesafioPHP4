<?php
$n1 = $n2 = $op = $res = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $n1 = (float)$_POST['n1'];
    $n2 = (float)$_POST['n2'];
    $op = $_POST['op'];

    switch ($op) {
        case 'somar': $res = $n1 + $n2; break;
        case 'subtrair': $res = $n1 - $n2; break;
        case 'multiplicar': $res = $n1 * $n2; break;
        case 'dividir': $res = ($n2 != 0) ? $n1 / $n2 : "Erro (Divisão por 0)"; break;
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head><meta charset="UTF-8"><title>Calculadora</title></head>
<body>
    <h2>Calculadora</h2>
    <?php if ($res !== ""): ?> <p>Resultado: <?= $res ?></p> <?php endif; ?>

    <form method="post">
        Num 1: <input type="number" step="any" name="n1" value="<?= $n1 ?>"><br><br>
        Num 2: <input type="number" step="any" name="n2" value="<?= $n2 ?>"><br><br>
        Operação: 
        <select name="op">
            <option value="somar" <?= $op == 'somar' ? 'selected' : '' ?>>Somar</option>
            <option value="subtrair" <?= $op == 'subtrair' ? 'selected' : '' ?>>Subtrair</option>
            <option value="multiplicar" <?= $op == 'multiplicar' ? 'selected' : '' ?>>Multiplicar</option>
            <option value="dividir" <?= $op == 'dividir' ? 'selected' : '' ?>>Dividir</option>
        </select><br><br>
        <input type="submit" value="Calcular">
    </form>
</body>
</html>