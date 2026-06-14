<?php
$itens = $_POST['itens'] ?? [];
?>
<!DOCTYPE html>
<html lang="pt-br">
<head><meta charset="UTF-8"><title>Lista</title></head>
<body>
    <h2>Lista de Compras</h2>
    <?php if (!empty($itens)): ?>
        <h3>Selecionados:</h3>
        <ul>
            <?php foreach($itens as $item) echo "<li>$item</li>"; ?>
        </ul>
    <?php endif; ?>

    <form method="post">
        <input type="checkbox" name="itens[]" value="Arroz" <?= in_array("Arroz", $itens)?'checked':'' ?>> Arroz<br>
        <input type="checkbox" name="itens[]" value="Feijão" <?= in_array("Feijão", $itens)?'checked':'' ?>> Feijão<br>
        <input type="checkbox" name="itens[]" value="Leite" <?= in_array("Leite", $itens)?'checked':'' ?>> Leite<br>
        <input type="checkbox" name="itens[]" value="Ovos" <?= in_array("Ovos", $itens)?'checked':'' ?>> Ovos<br><br>
        <input type="submit" value="Listar">
    </form>
</body>
</html>