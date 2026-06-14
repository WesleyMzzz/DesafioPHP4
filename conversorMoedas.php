<?php
$valor_digitado = "";
$total_dolar = null;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Pega o número que a pessoa digitou
    $valor_digitado = (float)$_POST['valor_digitado'];
    
    // Multiplica direto pela taxa fixa de 5.12
    $total_dolar = $valor_digitado * 5.12;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Conversor Ajustado</title>
</head>
<body>
    <h2>Conversor de Moedas (Taxa: 5.12)</h2>
    
    <?php if ($total_dolar !== null): ?>
        <p>O valor transformado para o total em dólares é: $<?= number_format($total_dolar, 2, ',', '.') ?></p>
    <?php endif; ?>

    <form method="post">
        Digite o número: 
        <input type="number" step="0.01" name="valor_digitado" value="<?= $valor_digitado ?>" required>
        <input type="submit" value="Transformar em Dólar">
    </form>
</body>
</html>