<?php

declare(strict_types=1);

namespace App\Models;

use PDO;

class Admin
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * Find an administrator using their email address.
     */
    public function findByEmail(string $email): ?array
    {
        $sql = "SELECT * FROM admins WHERE email = :email LIMIT 1";

        $statement = $this->pdo->prepare($sql);
        $statement->execute(['email' => $email]);

        $admin = $statement->fetch();

        return $admin ?: null;
    }

    /**
     * Create an administrator with an already-hashed password.
     */
    public function create(
        string $name,
        string $email,
        string $passwordHash
    ): int {
        $sql = "INSERT INTO admins (name, email, password)
                VALUES (:name, :email, :password)";

        $statement = $this->pdo->prepare($sql);

        $statement->execute([
            'name' => $name,
            'email' => $email,
            'password' => $passwordHash,
        ]);

        return (int) $this->pdo->lastInsertId();
    }
}
