<?php

declare(strict_types=1);

spl_autoload_register(function (string $className): void {
    // Преобразуем App\Classes\User -> src/Classes/User.php
    $relativePath = str_replace(['App\\', '\\'], ['src/', '/'], $className) . '.php';
    $file = __DIR__ . '/' . $relativePath;

    if (is_file($file)) {
        require_once $file;
    }
});

use App\Classes\User;
use App\Classes\SuperUser;

$user1 = new User('Иван Петров', 'ivan', 'secret123');
$user2 = new User('Анна Смирнова', 'anna', 'qwerty456');
$user3 = new User('Пётр Сидоров', 'petr', 'pass789');

$user1->showInfo();
$user2->showInfo();
$user3->showInfo();

$user = new SuperUser('Алексей Админов', 'admin', 'rootpass', 'Администратор');
$user->showInfo();
