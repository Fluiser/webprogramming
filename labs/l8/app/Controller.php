<?php

class Controller {
    protected function render(string $view, array $data = []): void {
        extract($data);
        $viewFile = __DIR__ . "/Views/{$view}.php";
        require __DIR__ . "/Views/layout.php";
    }

    protected function redirect(string $url): void {
        header("Location: {$url}");
        exit;
    }

    protected function currentUser(): ?array {
        return $_SESSION["user"] ?? null;
    }
}