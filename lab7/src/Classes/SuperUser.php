<?php

declare(strict_types=1);

namespace App\Classes;

class SuperUser extends User
{
    public string $role;

    public function __construct(
        string $name,
        string $login,
        string $password,
        string $role
    ) {
        parent::__construct($name, $login, $password);
        $this->role = $role;
    }

    public function showInfo(): void
    {
        echo "Имя: {$this->name}, Логин: {$this->login}, Роль: {$this->role}<br>";
    }
}
