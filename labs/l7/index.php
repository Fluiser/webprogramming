<?php
require_once "auth.php";

if (!isAuthorized()) {
    header("Location: login.php");
    exit;
}

$lastPage =$_COOKIE["last_page"] ?? "a.php";
if ($lastPage !== "a.php" && $lastPage !== "b.php") {
    $lastPage = "a.php";
}

header("Location: " . $lastPage);
exit;