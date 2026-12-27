<?php

class GalleryController extends Controller {
    private Photo $photoModel;
    private User $userModel;
    private Comment $commentModel;

    public function __construct() {
        $this->photoModel = new Photo();
        $this->userModel = new User();
        $this->commentModel = new Comment();
    }

    public function index(): void {
        $photos = $this->photoModel->findAllByPopularity();
        $this->render("gallery/index", [
            "pageTitle" => "Галерея фотографий",
            "photos" => $photos
        ]);
    }

    public function show(): void {
        $id = (int)($_GET["id"] ?? 0);
        if ($id <= 0) {
            $this->redirect("index.php");
        }

        $error = "";
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $author = trim($_POST["author_name"] ?? "");
            $body = trim($_POST["body"] ?? "");
            if ($author === "" || $body === "") {
                $error = "Заполните имя и текст комментария.";
            } else {
                $user = $this->currentUser();
                $userId = $user ? (int)$user["id"] : null;
                $this->commentModel->create($id, $userId, $author, $body);
                $this->redirect("photo.php?id={$id}&commented=1");
            }
        } elseif (!isset($_GET["commented"])) {
            $this->photoModel->incrementViews($id);
        }

        $photo = $this->photoModel->findById($id);
        if (!$photo) {
            $this->redirect("index.php");
        }

        $comments = $this->commentModel->findByPhoto($id);
        $this->render("gallery/photo", [
            "pageTitle" => $photo["title"] ?: "Просмотр фото",
            "photo" => $photo,
            "comments" => $comments,
            "error" => $error
        ]);
    }

    public function upload(): void {
        $error = "";
        $user = $this->currentUser();

        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $name = trim($_POST["uploader_name"] ?? "");
            $email = trim($_POST["uploader_email"] ?? "");
            $title = trim($_POST["title"] ?? "");
            $alt = trim($_POST["alt"] ?? "");
            $file = $_FILES["photo"] ?? null;

            $allowedMime = [
                "image/jpeg" => "jpg",
                "image/png" => "png",
                "image/gif" => "gif",
                "image/webp" => "webp"
            ];

            if ($name === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $error = "Укажите корректные имя и email.";
            } elseif (!$file || $file["error"] !== UPLOAD_ERR_OK) {
                $error = "Выберите изображение для загрузки.";
            } elseif ($file["size"] > 5 * 1024 * 1024) {
                $error = "Максимальный размер файла — 5 МБ.";
            } else {
                $info = getimagesize($file["tmp_name"]);
                $mime = $info["mime"] ?? "";
                if (!isset($allowedMime[$mime])) {
                    $error = "Разрешены только JPG, PNG, GIF и WEBP.";
                } else {
                    $origDir = dirname(__DIR__, 2) . "/uploads/originals";
                    $thumbDir = dirname(__DIR__, 2) . "/uploads/thumbs";
                    if (!is_dir($origDir)) {
                        mkdir($origDir, 0777, true);
                    }
                    if (!is_dir($thumbDir)) {
                        mkdir($thumbDir, 0777, true);
                    }

                    $ext = $allowedMime[$mime];
                    $fileName = "photo_" . time() . "_" . random_int(100, 999) . "." . $ext;
                    $origPath = "{$origDir}/{$fileName}";
                    $thumbPath = "{$thumbDir}/{$fileName}";

                    if (move_uploaded_file($file["tmp_name"], $origPath)) {
                        $this->createThumb($origPath, $thumbPath, $mime, 280);
                        $userId = $user ? (int)$user["id"] : $this->userModel->findOrCreateUploader($name, $email);
                        $photoId = $this->photoModel->create(
                            $userId,
                            $fileName,
                            $fileName,
                            $title !== "" ? $title : $fileName,
                            $alt !== "" ? $alt : $title
                        );
                        $this->redirect("photo.php?id={$photoId}");
                    } else {
                        $error = "Не удалось сохранить файл на сервере.";
                    }
                }
            }
        }

        $this->render("gallery/upload", [
            "pageTitle" => "Загрузка фотографии",
            "error" => $error,
            "user" => $user
        ]);
    }

    public function edit(): void {
        $id = (int)($_GET["id"] ?? $_POST["id"] ?? 0);
        $photo = $this->photoModel->findById($id);
        if (!$photo) {
            $this->redirect("index.php");
        }

        $message = "";
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $title = trim($_POST["title"] ?? "");
            $alt = trim($_POST["alt"] ?? "");
            $this->photoModel->updateSeo($id, $title, $alt);
            $photo = $this->photoModel->findById($id);
            $message = "SEO-атрибуты title и alt обновлены.";
        }

        $this->render("gallery/edit", [
            "pageTitle" => "Редактирование SEO",
            "photo" => $photo,
            "message" => $message
        ]);
    }

    private function createThumb(string $src, string $dest, string $mime, int $width): void {
        if (!extension_loaded("gd")) {
            copy($src, $dest);
            return;
        }
        $img = match ($mime) {
            "image/jpeg" => imagecreatefromjpeg($src),
            "image/png" => imagecreatefrompng($src),
            "image/gif" => imagecreatefromgif($src),
            "image/webp" => imagecreatefromwebp($src),
            default => false
        };
        if (!$img) {
            copy($src, $dest);
            return;
        }

        $w = imagesx($img);
        $h = imagesy($img);
        $newW = min($width, $w);
        $newH = (int)round($h * ($newW / $w));

        $thumb = imagecreatetruecolor($newW, $newH);
        if ($mime === "image/png" || $mime === "image/webp") {
            imagealphablending($thumb, false);
            imagesavealpha($thumb, true);
        }
        imagecopyresampled($thumb, $img, 0, 0, 0, 0, $newW, $newH, $w, $h);

        match ($mime) {
            "image/jpeg" => imagejpeg($thumb, $dest, 85),
            "image/png" => imagepng($thumb, $dest, 6),
            "image/gif" => imagegif($thumb, $dest),
            "image/webp" => imagewebp($thumb, $dest, 85),
            default => null
        };
        imagedestroy($img);
        imagedestroy($thumb);
    }
}