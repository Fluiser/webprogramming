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


    public function logout(): void {
        session_destroy();
        $this->redirect("index.php");
    }
}