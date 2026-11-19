<?php

declare(strict_types=1);

namespace App\Models;

use PDO;

class ContactMessage
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function create(array $data): int
    {
        $sql = "INSERT INTO contact_messages
                (name, email, subject, message)
                VALUES
                (:name, :email, :subject, :message)";

        $statement = $this->pdo->prepare($sql);
        $statement->execute([
            'name' => $data['name'],
            'email' => $data['email'],
            'subject' => $data['subject'],
            'message' => $data['message']
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    public function getAll(): array
    {
        $sql = "SELECT * FROM contact_messages
                ORDER BY created_at DESC";

        return $this->pdo->query($sql)->fetchAll();
    }

    public function findById(int $id): ?array
    {
        if ($id < 1) {
            return null;
        }

        $sql = "SELECT * FROM contact_messages
                WHERE id = :id
                LIMIT 1";

        $statement = $this->pdo->prepare($sql);
        $statement->execute(['id' => $id]);

        $message = $statement->fetch();

        return $message ?: null;
    }

    public function markAsRead(int $id): bool
    {
        if ($id < 1) {
            return false;
        }

        $sql = "UPDATE contact_messages
                SET is_read = 1
                WHERE id = :id";

        $statement = $this->pdo->prepare($sql);
        $statement->execute(['id' => $id]);

        return $statement->rowCount() > 0;
    }

    public function markAsUnread(int $id): bool
    {
        if ($id < 1) {
            return false;
        }

        $sql = "UPDATE contact_messages
                SET is_read = 0
                WHERE id = :id";

        $statement = $this->pdo->prepare($sql);
        $statement->execute(['id' => $id]);

        return $statement->rowCount() > 0;
    }

    public function delete(int $id): bool
    {
        if ($id < 1) {
            return false;
        }

        $sql = "DELETE FROM contact_messages
                WHERE id = :id";

        $statement = $this->pdo->prepare($sql);
        $statement->execute(['id' => $id]);

        return $statement->rowCount() > 0;
    }

    public function getUnreadCount(): int
    {
        $sql = "SELECT COUNT(*) FROM contact_messages
                WHERE is_read = 0";

        return (int) $this->pdo->query($sql)->fetchColumn();
    }
}
