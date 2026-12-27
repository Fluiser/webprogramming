<?php

class Photo {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function findAllByPopularity(): array {
        $sql = "SELECT p.*, u.name AS uploader_name
                FROM photos p
                JOIN users u ON u.id = p.user_id
                ORDER BY p.views DESC, p.id DESC";
        return $this->db->query($sql)->fetchAll();
    }

    public function findById(int $id): ?array {
        $stmt = $this->db->prepare(
            "SELECT p.*, u.name AS uploader_name, u.email AS uploader_email
             FROM photos p
             JOIN users u ON u.id = p.user_id
             WHERE p.id = ?"
        );
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public function incrementViews(int $id): void {
        $stmt = $this->db->prepare("UPDATE photos SET views = views + 1 WHERE id = ?");
        $stmt->execute([$id]);
    }

    public function create(int $userId, string $filename, string $thumbFilename, string $title, string $alt): int {
        $stmt = $this->db->prepare(
            "INSERT INTO photos (user_id, filename, thumb_filename, title, alt) VALUES (?, ?, ?, ?, ?)"
        );
        $stmt->execute([$userId, $filename, $thumbFilename, $title, $alt]);
        return (int)$this->db->lastInsertId();
    }

    public function updateSeo(int $id, string $title, string $alt): void {
        $stmt = $this->db->prepare("UPDATE photos SET title = ?, alt = ? WHERE id = ?");
        $stmt->execute([$title, $alt, $id]);
    }
}