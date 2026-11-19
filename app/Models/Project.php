<?php

declare(strict_types=1);

namespace App\Models;

use PDO;

class Project
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function getAll(): array
    {
        $sql = "SELECT * FROM projects
                ORDER BY sort_order ASC, created_at DESC";

        return $this->pdo->query($sql)->fetchAll();
    }

    public function getFeatured(): array
    {
        $sql = "SELECT * FROM projects
                WHERE is_featured = 1
                ORDER BY sort_order ASC, created_at DESC";

        return $this->pdo->query($sql)->fetchAll();
    }

    public function findById(int $id): ?array
    {
        if ($id < 1) {
            return null;
        }

        $sql = "SELECT * FROM projects
                WHERE id = :id
                LIMIT 1";

        $statement = $this->pdo->prepare($sql);
        $statement->execute(['id' => $id]);

        $project = $statement->fetch();

        return $project ?: null;
    }

    public function create(array $data): int
    {
        $sql = "INSERT INTO projects
                (title, slug, description, image, technologies,
                 project_url, github_url, is_featured, sort_order)
                VALUES
                (:title, :slug, :description, :image, :technologies,
                 :project_url, :github_url, :is_featured, :sort_order)";

        $statement = $this->pdo->prepare($sql);

        $statement->execute([
            'title' => $data['title'],
            'slug' => $data['slug'],
            'description' => $data['description'],
            'image' => $data['image'],
            'technologies' => $data['technologies'],
            'project_url' => $data['project_url'],
            'github_url' => $data['github_url'],
            'is_featured' => $data['is_featured'],
            'sort_order' => $data['sort_order']
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        if ($id < 1) {
            return false;
        }

        $sql = "UPDATE projects SET
                    title = :title,
                    slug = :slug,
                    description = :description,
                    image = :image,
                    technologies = :technologies,
                    project_url = :project_url,
                    github_url = :github_url,
                    is_featured = :is_featured,
                    sort_order = :sort_order,
                    updated_at = CURRENT_TIMESTAMP
                WHERE id = :id";

        $statement = $this->pdo->prepare($sql);

        return $statement->execute([
            'title' => $data['title'],
            'slug' => $data['slug'],
            'description' => $data['description'],
            'image' => $data['image'],
            'technologies' => $data['technologies'],
            'project_url' => $data['project_url'],
            'github_url' => $data['github_url'],
            'is_featured' => $data['is_featured'],
            'sort_order' => $data['sort_order'],
            'id' => $id
        ]);
    }

    public function delete(int $id): bool
    {
        if ($id < 1) {
            return false;
        }

        $sql = "DELETE FROM projects
                WHERE id = :id";

        $statement = $this->pdo->prepare($sql);
        $statement->execute(['id' => $id]);

        return $statement->rowCount() > 0;
    }
}
