<?php
require_once "auth.php";

function power(float $val, int $pow): float {
    if ($pow === 0) {
        return 1;
    }
    if ($pow < 0) {
        return 1 / power($val, -$pow);
    }
    return $val * power($val, $pow - 1);
}

function pluralForm(int $number, array $forms): string {
    $n = abs($number) % 100;
    $n1 = $n % 10;
    if ($n > 10 && $n < 20) {
        return $forms[2];
    }
    if ($n1 > 1 && $n1 < 5) {
        return $forms[1];
    }
    if ($n1 === 1) {
        return $forms[0];
    }
    return $forms[2];
}

function getCurrentTimeFormatted(): string {
    $hours = (int)date("G");
    $minutes = (int)date("i");
    $hWord = pluralForm($hours, ["час", "часа", "часов"]);
    $mWord = pluralForm($minutes, ["минута", "минуты", "минут"]);
    return "{$hours} {$hWord} {$minutes} {$mWord}";
}

function printZeroToTen(): void {
    $i = 0;
    do {
        if ($i === 0) {
            echo "0 – это ноль<br>";
        } elseif ($i % 2 === 0) {
            echo "{$i} – четное число<br>";
        } else {
            echo "{$i} – нечетное число<br>";
        }
        $i++;
    } while ($i <= 10);
}

$regions = [
    "Московская область" => ["Москва", "Зеленоград", "Клин", "Коломна"],
    "Ленинградская область" => ["Санкт-Петербург", "Всеволожск", "Павловск", "Кронштадт"],
    "Рязанская область" => ["Рязань", "Касимов", "Скопин", "Кораблино"]
];

$translitMap = [
    "а" => "a", "б" => "b", "в" => "v", "г" => "g", "д" => "d", "е" => "e",
    "ё" => "yo", "ж" => "zh", "з" => "z", "и" => "i", "й" => "y", "к" => "k",
    "л" => "l", "м" => "m", "н" => "n", "о" => "o", "п" => "p", "р" => "r",
    "с" => "s", "т" => "t", "у" => "u", "ф" => "f", "х" => "h", "ц" => "ts",
    "ч" => "ch", "ш" => "sh", "щ" => "sch", "ъ" => "", "ы" => "y", "ь" => "",
    "э" => "e", "ю" => "yu", "я" => "ya"
];

function transliterate(string $text): string {
    global $translitMap;
    $chars = preg_split("//u", mb_strtolower($text, "UTF-8"), -1, PREG_SPLIT_NO_EMPTY);
    $result = "";
    foreach ($chars as $ch) {
        $result .= $translitMap[$ch] ?? $ch;
    }
    return $result;
}

function transliterateSlug(string $text): string {
    return str_replace(" ", "_", transliterate($text));
}

$num1 = $_POST["num1"] ?? "";
$num2 = $_POST["num2"] ?? "";
$op = $_POST["op"] ?? "";
$calcResult = "";

if ($op !== "" && $num1 !== "" && $num2 !== "") {
    $a = (float)$num1;
    $b = (float)$num2;
    if ($op === "+") {
        $calcResult = (string)($a + $b);
    } elseif ($op === "-") {
        $calcResult = (string)($a - $b);
    } elseif ($op === "*") {
        $calcResult = (string)($a * $b);
    } elseif ($op === "/") {
        $calcResult = $b == 0 ? "Ошибка: деление на 0" : (string)($a / $b);
    }
}

$uploadedName = "";
$uploadError = "";
if (isset($_FILES["userFile"]) && $_FILES["userFile"]["error"] !== UPLOAD_ERR_NO_FILE) {
    $uploadDir = __DIR__ . "/uploads";
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }
    if ($_FILES["userFile"]["error"] === UPLOAD_ERR_OK) {
        $safeName = basename($_FILES["userFile"]["name"]);
        $target = $uploadDir . "/" . $safeName;
        if (move_uploaded_file($_FILES["userFile"]["tmp_name"], $target)) {
            $uploadedName = $safeName;
        } else {
            $uploadError = "Не удалось сохранить файл.";
        }
    } else {
        $uploadError = "Ошибка загрузки файла.";
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Задания 8.3.1 — PHP</title>
    <link rel="stylesheet" href="<?= getThemeFile() ?>" />
</head>
<body>
    <?php renderNav("tasks.php"); ?>
    <main class="box">
        <h1>Основное задание 8.3.1</h1>

        <section class="task">
            <h2>1. Рекурсивная функция power($val, $pow)</h2>
            <p>2^5 = <?= power(2, 5) ?>, 3^0 = <?= power(3, 0) ?>, 2^-2 = <?= power(2, -2) ?></p>
        </section>

        <section class="task">
            <h2>2. Текущее время со склонениями</h2>
            <p><?= getCurrentTimeFormatted() ?></p>
        </section>

        <section class="task">
            <h2>3. Числа от 0 до 100, делящиеся на 3 (while)</h2>
            <p>
                <?php
                $n = 0;
                while ($n <= 100) {
                    if ($n % 3 === 0) {
                        echo $n . " ";
                    }
                    $n++;
                }
                ?>
            </p>
        </section>

        <section class="task">
            <h2>4. Числа от 0 до 10 (do...while)</h2>
            <p><?php printZeroToTen(); ?></p>
        </section>

        <section class="task">
            <h2>5. Числа от 0 до 9 циклом for без тела</h2>
            <p>
                <?php
                for ($i = 0; $i <= 9; print($i++ . " ")) {
                    // здесь пусто
                }
                ?>
            </p>
        </section>

        <section class="task">
            <h2>6. Области и города</h2>
            <?php foreach ($regions as $region => $cities): ?>
                <p><strong><?= $region ?>:</strong> <?= implode(", ", $cities) ?></p>
            <?php endforeach; ?>
        </section>

        <section class="task">
            <h2>7. Только города на букву «К»</h2>
            <?php foreach ($regions as $region => $cities): ?>
                <?php
                $kCities = array_filter($cities, fn($c) => mb_substr($c, 0, 1, "UTF-8") === "К");
                ?>
                <p><strong><?= $region ?>:</strong> <?= implode(", ", $kCities) ?></p>
            <?php endforeach; ?>
        </section>

        <section class="task">
            <h2>8–9. Транслитерация и замена пробелов на подчёркивания</h2>
            <p>Исходная строка: «Привет мир на языке PHP»</p>
            <p>Транслитерация: <?= transliterate("Привет мир на языке PHP") ?></p>
            <p>С подчёркиваниями: <?= transliterateSlug("Привет мир на языке PHP") ?></p>
        </section>

        <section class="task">
            <h2>10. Калькулятор</h2>
            <form method="post" class="inline-form">
                <input type="number" step="any" name="num1" value="<?= htmlspecialchars((string)$num1) ?>" required />
                <input type="number" step="any" name="num2" value="<?= htmlspecialchars((string)$num2) ?>" required />
                <button type="submit" name="op" value="+">+</button>
                <button type="submit" name="op" value="-">-</button>
                <button type="submit" name="op" value="*">*</button>
                <button type="submit" name="op" value="/">/</button>
            </form>
            <?php if ($calcResult !== ""): ?>
                <p><strong><?= htmlspecialchars((string)$num1) ?> <?= htmlspecialchars($op) ?> <?= htmlspecialchars((string)$num2) ?> = <?= htmlspecialchars($calcResult) ?></strong></p>
            <?php endif; ?>
        </section>

        <section class="task">
            <h2>11. Загрузка файла на сервер</h2>
            <form method="post" enctype="multipart/form-data" class="inline-form">
                <input type="file" name="userFile" required />
                <button type="submit">Загрузить</button>
            </form>
            <?php if ($uploadedName !== ""): ?>
                <p class="msg-ok">Загружен файл: <?= htmlspecialchars($uploadedName) ?></p>
            <?php elseif ($uploadError !== ""): ?>
                <p class="msg-error"><?= htmlspecialchars($uploadError) ?></p>
            <?php endif; ?>
        </section>
    </main>
</body>
</html>