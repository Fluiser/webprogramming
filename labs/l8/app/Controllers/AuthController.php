<?php

class AuthController extends Controller {
    private User $userModel;

    public function __construct() {
        $this->userModel = new User();
    }

    public function register(): void {
        $error = "";

        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $name = trim($_POST["name"] ?? "");
            $email = trim($_POST["email"] ?? "");
            $password = $_POST["password"] ?? "";

            if ($name === "" || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 4) {
                $error = "Введите имя, корректный email и пароль (от 4 символов).";
            } elseif ($this->userModel->findByEmail($email)) {
                $error = "Пользователь с таким email уже существует.";
            } else {
                $role = $this->userModel->countAll() === 0 ? "admin" : "user";
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $id = $this->userModel->create($name, $email, $hash, $role);
                $_SESSION["user"] = [
                    "id" => $id,
                    "name" => $name,
                    "email" => $email,
                    "role" => $role
                ];
                $this->redirect("index.php");
            }
        }

        $this->render("auth/register", [
            "pageTitle" => "Регистрация",
            "error" => $error
        ]);
    }

    public function login(): void {
        $error = "";

        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $email = trim($_POST["email"] ?? "");
            $password = $_POST["password"] ?? "";
            $user = $this->userModel->findByEmail($email);

            if ($user && $user["password_hash"] && password_verify($password, $user["password_hash"])) {
                $_SESSION["user"] = [
                    "id" => (int)$user["id"],
                    "name" => $user["name"],
                    "email" => $user["email"],
                    "role" => $user["role"]
                ];
                $this->redirect("index.php");
            }
            $error = "Неверный email или пароль.";
        }

        $this->render("auth/login", [
            "pageTitle" => "Авторизация",
            "error" => $error
        ]);
    }

    public function recover(): void {
        $error = "";
        $message = "";
        $token = trim($_GET["token"] ?? $_POST["token"] ?? "");

        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $action = $_POST["action"] ?? "";

            if ($action === "request") {
                $email = trim($_POST["email"] ?? "");
                $user = $this->userModel->findByEmail($email);
                if (!$user) {
                    $error = "Пользователь с таким email не найден.";
                } else {
                    $newToken = bin2hex(random_bytes(16));
                    $this->userModel->setResetToken((int)$user["id"], $newToken);
                    $token = $newToken;
                    $message = "Код восстановления создан. Введите новый пароль ниже.";
                }
            } elseif ($action === "reset") {
                $newPass = $_POST["password"] ?? "";
                $user = $this->userModel->findByToken($token);
                if (!$user) {
                    $error = "Недействительный токен восстановления.";
                } elseif (strlen($newPass) < 4) {
                    $error = "Пароль должен содержать минимум 4 символа.";
                } else {
                    $this->userModel->resetPassword((int)$user["id"], password_hash($newPass, PASSWORD_DEFAULT));
                    $token = "";
                    $message = "Пароль успешно обновлён. Теперь можно войти.";
                }
            }
        }

        $this->render("auth/recover", [
            "pageTitle" => "Восстановление пароля",
            "error" => $error,
            "message" => $message,
            "token" => $token
        ]);
    }

    public function logout(): void {
        session_destroy();
        $this->redirect("index.php");
    }
}