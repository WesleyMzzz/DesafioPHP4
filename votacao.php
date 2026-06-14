<?php
$ano_nasc = "";
$resposta = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $ano_nasc = (int)$_POST['ano_nasc'];
    $idade = (int)date('Y') - $ano_nasc;

    if ($idade >= 18 && $idade < 70) { $resposta = "Idade: $idade anos. Voto Obrigatório."; }
    elseif (($idade >= 16 && $idade < 18) || $idade >= 70) { $resposta = "Idade: $idade anos. Voto Facultativo."; }
    else { $resposta = "Idade: $idade anos. Não pode votar."; }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head><meta charset="UTF-8"><title>Votação</title></head>
<body>
    <h2>Verificador de Eleitor</h2>
    <?php if ($resposta != ""): ?> <p><?= $resposta ?></p> <?php endif; ?>

    <form method="post">
        Ano de Nascimento: <input type="number" name="ano_nasc" value="<?= $ano_nasc ?>" required><br><br>
        <input type="submit" value="Verificar Voto">
    </form>
</body>
</html>