<?php

class ManageController extends Controller {
    private User $userModel;
    private Comment $commentModel;

    public function __construct() {
        $this->userModel = new User();
        $this->commentModel = new Comment();
    }

    public function index(): void {
        $current = $this->currentUser();
        if (!$current) {
            $this->redirect("login.php");
        }

        $isAdmin = $current["role"] === "admin";
        $currentId = (int)$current["id"];
        $message = "";

        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $action = $_POST["action"] ?? "";

            if ($action === "update_user") {
                $targetId = (int)($_POST["id"] ?? 0);
                $name = trim($_POST["name"] ?? "");
                $email = trim($_POST["email"] ?? "");
                $role = $_POST["role"] ?? "user";

                if ($isAdmin || $targetId === $currentId) {
                    $newRole = $isAdmin && in_array($role, ["user", "admin"], true) ? $role : null;
                    $this->userModel->updateProfile($targetId, $name, $email, $newRole);
                    if ($targetId === $currentId) {
                        $_SESSION["user"]["name"] = $name;
                        $_SESSION["user"]["email"] = $email;
                        if ($newRole !== null) {
                            $_SESSION["user"]["role"] = $newRole;
                        }
                    }
                    $message = "Данные пользователя обновлены.";
                }
            } elseif ($action === "delete_user" && $isAdmin) {
                $targetId = (int)($_POST["id"] ?? 0);
                if ($targetId !== $currentId) {
                    $this->userModel->delete($targetId);
                    $message = "Пользователь удалён.";
                }
            } elseif ($action === "update_comment") {
                $commentId = (int)($_POST["id"] ?? 0);
                $comment = $this->commentModel->findById($commentId);
                if ($comment && ($isAdmin || (int)$comment["user_id"] === $currentId)) {
                    $author = trim($_POST["author_name"] ?? "");
                    $body = trim($_POST["body"] ?? "");
                    $this->commentModel->update($commentId, $author, $body);
                    $message = "Комментарий обновлён.";
                }
            } elseif ($action === "delete_comment") {
                $commentId = (int)($_POST["id"] ?? 0);
                $comment = $this->commentModel->findById($commentId);
                if ($comment && ($isAdmin || (int)$comment["user_id"] === $currentId)) {
                    $this->commentModel->delete($commentId);
                    $message = "Комментарий удалён.";
                }
            }
        }

        $this->render("manage/index", [
            "pageTitle" => "Управление пользователями и комментариями",
            "users" => $this->userModel->findAll(),
            "comments" => $this->commentModel->findAll(),
            "current" => $_SESSION["user"],
            "isAdmin" => $_SESSION["user"]["role"] === "admin",
            "message" => $message
        ]);
    }
}