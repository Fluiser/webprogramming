<?php

class Comment {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function findByPhoto(int $photoId): array {
        $stmt = $this->db->prepare("SELECT * FROM comments WHERE photo_id = ? ORDER BY created_at DESC");
        $stmt->execute([$photoId]);
        return $stmt->fetchAll();
    }

    public function findAll(): array {
        $sql = "SELECT c.*, p.title AS photo_title
                FROM comments c
                JOIN photos p ON p.id = c.photo_id
                ORDER BY c.created_at DESC";
        return $this->db->query($sql)->fetchAll();
    }

    public function findById(int $id): ?array {
        $stmt = $this->db->prepare("SELECT * FROM comments WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public function create(int $photoId, ?int $userId, string $authorName, string $body): void {
        $stmt = $this->db->prepare(
            "INSERT INTO comments (photo_id, user_id, author_name, body) VALUES (?, ?, ?, ?)"
        );
        $stmt->execute([$photoId, $userId, $authorName, $body]);
    }

    public function update(int $id, string $authorName, string $body): void {
        $stmt = $this->db->prepare("UPDATE comments SET author_name = ?, body = ? WHERE id = ?");
        $stmt->execute([$authorName, $body, $id]);
    }

    public function delete(int $id): void {
        $stmt = $this->db->prepare("DELETE FROM comments WHERE id = ?");
        $stmt->execute([$id]);
    }
}