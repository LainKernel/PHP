<?php

declare(strict_types=1);

namespace App\Classes;

class User
{
    public function __construct(
        public string $name,
        public string $login,
        private string $password
    ) {
    }

    public function showInfo(): void
    {
        echo "Имя: {$this->name}, Логин: {$this->login}<br>";
    }

    public function __destruct()
    {
        echo "Пользователь {$this->login} удален<br>";
    }
}
