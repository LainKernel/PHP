<?php

declare(strict_types=1);

$files = scandir(__DIR__);
$images = [];

if ($files !== false) {
    foreach ($files as $file) {
        // Пропускаем служебные ссылки на каталоги и сам скрипт index.php
        if ($file === '.' || $file === '..' || $file === 'index.php') {
            continue;
        }

        $filePath = __DIR__ . '/' . $file;

        // Проверяем, что это обычный файл и является изображением
        if (is_file($filePath) && str_starts_with((string) mime_content_type($filePath), 'image/')) {
            $images[] = $file;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Галерея изображений</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
            margin: 0;
            padding: 20px;
        }
        h1 {
            text-align: center;
            color: #333;
        }
        .gallery {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 16px;
            max-width: 1200px;
            margin: 20px auto;
        }
        .gallery-item {
            background: #fff;
            border-radius: 8px;
            padding: 8px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.12);
            overflow: hidden;
        }
        .gallery-item img {
            width: 100%;
            height: 220px;
            object-fit: cover;
            display: block;
            border-radius: 4px;
        }
    </style>
</head>
<body>

    <h1>Галерея загруженных изображений</h1>

    <?php if (count($images) > 0): ?>
        <div class="gallery">
            <?php foreach ($images as $image): ?>
                <div class="gallery-item">
                    <img src="<?= htmlspecialchars($image) ?>" alt="<?= htmlspecialchars($image) ?>">
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <p style="text-align: center;">В каталоге пока нет загруженных изображений.</p>
    <?php endif; ?>

</body>
</html>
