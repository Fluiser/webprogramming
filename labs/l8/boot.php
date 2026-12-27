<?php
session_start();

require_once __DIR__ . "/config/Database.php";
require_once __DIR__ . "/app/Controller.php";
require_once __DIR__ . "/app/Models/User.php";
require_once __DIR__ . "/app/Models/Photo.php";
require_once __DIR__ . "/app/Models/Comment.php";
require_once __DIR__ . "/app/Controllers/GalleryController.php";
require_once __DIR__ . "/app/Controllers/AuthController.php";
require_once __DIR__ . "/app/Controllers/ManageController.php";