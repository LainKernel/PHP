<?php

declare(strict_types=1);

$extensions = get_loaded_extensions();
$totalFunctions = 0;
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Загруженные модули</title>
</head>
<body>
    <h1>Загруженные модули</h1>

    <?php foreach ($extensions as $extension): ?>
        <?php
        $funcs = get_extension_funcs($extension);
        $totalFunctions += is_array($funcs) ? count($funcs) : 0;
        ?>
        <h3><?= htmlspecialchars($extension) ?></h3>
        <pre><?php print_r($funcs); ?></pre>
    <?php endforeach; ?>

    <p><strong>Общее количество функций: <?= $totalFunctions ?></strong></p>
</body>
</html>
