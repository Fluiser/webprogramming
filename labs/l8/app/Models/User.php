<?php

class User {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function findAll(): array {
        return $this->db->query("SELECT id, name, email, role, created_at FROM users ORDER BY id ASC")->fetchAll();
    }

    public function findById(int $id): ?array {
        $stmt =$this->db->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public function findByEmail(string $email): ?array {
        $stmt =$this->db->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        return $stmt->fetch() ?: null;
    }

    public function findByToken(string $token): ?array {
        $stmt =$this->db->prepare("SELECT * FROM users WHERE reset_token = ?");
        $stmt->execute([$token]);
        return $stmt->fetch() ?: null;
    }

    public function countAll(): int {
        return (int)$this->db->query("SELECT COUNT(*) FROM users")->fetchColumn();
    }

    public function create(string $name, string$email, ?string $passwordHash = null, string$role = "user"): int {
        $stmt =$this->db->prepare("INSERT INTO users (name, email, password_hash, role) VALUES (?, ?, ?, ?)");
        $stmt->execute([$name,$email, $passwordHash,$role]);
        return (int)$this->db->lastInsertId();
    }

    public function findOrCreateUploader(string $name, string $email): int {$existing = $this->findByEmail($email);
        if ($existing) {
            return (int)$existing["id"];
        }
        return $this->create($name,$email, null, "user");
    }

    public function updateProfile(int $id, string$name, string $email, ?string $role = null): void {
        if ($role !== null) {
            $stmt =$this->db->prepare("UPDATE users SET name = ?, email = ?, role = ? WHERE id = ?");
            $stmt->execute([$name,$email, $role,$id]);
        } else {
            $stmt =$this->db->prepare("UPDATE users SET name = ?, email = ? WHERE id = ?");
            $stmt->execute([$name, $email,$id]);
        }
    }

    public function setResetToken(int $id, string$token): void {
        $stmt =$this->db->prepare("UPDATE users SET reset_token = ? WHERE id = ?");
        $stmt->execute([$token,$id]);
    }

    public function resetPassword(int $id, string$passwordHash): void {
        $stmt =$this->db->prepare("UPDATE users SET password_hash = ?, reset_token = NULL WHERE id = ?");
        $stmt->execute([$passwordHash,$id]);
    }

    public function delete(int $id): void {
        $stmt =$this->db->prepare("DELETE FROM users WHERE id = ?");
        $stmt->execute([$id]);
    }
}