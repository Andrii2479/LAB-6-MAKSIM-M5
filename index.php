<?php
date_default_timezone_set('Europe/Kyiv');

$savedTime = '';
$error = '';

// Перевірка надсилання форми методом POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $userName = trim(htmlspecialchars($_POST['user_name'] ?? ''));
    $userEmail = trim(htmlspecialchars($_POST['user_email'] ?? ''));
    $genre = htmlspecialchars($_POST['genre'] ?? '');
    $frequency = htmlspecialchars($_POST['frequency'] ?? '');
    $favMovie = trim(htmlspecialchars($_POST['fav_movie'] ?? ''));
    $platform = htmlspecialchars($_POST['platform'] ?? '');

    if ($userName !== '' && $userEmail !== '') {
        // Фіксуємо дату та час заповнення
        $savedTime = date('d.m.Y H:i:s');
        $fileDate = date('Y-m-d_H-i-s');

        // Створюємо папку survey, якщо її немає
        if (!is_dir(__DIR__ . '/survey')) {
            mkdir(__DIR__ . '/survey', 0777, true);
        }

        // Формуємо масив даних для збереження у JSON
        $surveyData = [
            'submitted_at' => $savedTime,
            'respondent_name' => $userName,
            'respondent_email' => $userEmail,
            'answers' => [
                '1_favorite_genre' => $genre,
                '2_watch_frequency' => $frequency,
                '3_favorite_movie_or_series' => $favMovie,
                '4_preferred_platform' => $platform
            ]
        ];

        // Записуємо у файл .json з датою та часом у назві
        $filePath = __DIR__ . '/survey/anketa_' . $fileDate . '.json';
        file_put_contents($filePath, json_encode($surveyData, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
    } else {
        $error = 'Заповніть ім’я та електронну пошту!';
    }
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Анкета про кіно та серіали — ЛР №6</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, sans-serif; background: #1e272e; color: #f5f6fa; display: flex; justify-content: center; padding: 30px 15px; margin: 0; }
        .box { background: #2f3640; padding: 25px 30px; border-radius: 12px; width: 100%; max-width: 520px; box-shadow: 0 8px 20px rgba(0,0,0,0.4); }
        h2 { text-align: center; color: #00a8ff; margin-top: 0; }
        .field { margin-bottom: 15px; }
        label { display: block; margin-bottom: 6px; font-weight: 600; font-size: 14px; }
        input[type="text"], input[type="email"], select { width: 100%; padding: 10px; border-radius: 6px; border: 1px solid #57606f; background: #353b48; color: #fff; box-sizing: border-box; }
        .options label { font-weight: normal; display: block; margin: 4px 0; cursor: pointer; }
        button { width: 100%; padding: 12px; background: #00a8ff; border: none; border-radius: 6px; color: #fff; font-size: 16px; font-weight: bold; cursor: pointer; margin-top: 10px; }
        button:hover { background: #0097e6; }
        .alert-ok { background: #218c74; padding: 12px; border-radius: 6px; margin-bottom: 15px; text-align: center; }
        .alert-err { background: #b33939; padding: 12px; border-radius: 6px; margin-bottom: 15px; text-align: center; }
    </style>
</head>
<body>
<div class="box">
    <h2>Анкета: Кіно та серіали</h2>

    <?php if ($savedTime !== ''): ?>
        <div class="alert-ok">
            Відповідь успішно збережено!<br>
            Час та дата заповнення форми: <strong><?php echo $savedTime; ?></strong>
        </div>
    <?php endif; ?>

    <?php if ($error !== ''): ?>
        <div class="alert-err"><?php echo $error; ?></div>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="field">
            <label>Ваше ім'я:</label>
            <input type="text" name="user_name" placeholder="Введіть ім'я" required>
        </div>

        <div class="field">
            <label>Ваш Email:</label>
            <input type="email" name="user_email" placeholder="name@example.com" required>
        </div>

        <div class="field">
            <label>1. Ваш улюблений жанр кіно:</label>
            <select name="genre">
                <option value="Наукова фантастика">Наукова фантастика</option>
                <option value="Комедія">Комедія</option>
                <option value="Бойовик / Екшн">Бойовик / Екшн</option>
                <option value="Детектив / Трилер">Детектив / Трилер</option>
                <option value="Драма">Драма</option>
            </select>
        </div>

        <div class="field options">
            <label>2. Як часто ви дивитесь фільми або серіали?</label>
            <label><input type="radio" name="frequency" value="Майже щодня" checked> Майже щодня</label>
            <label><input type="radio" name="frequency" value="На вихідних"> На вихідних</label>
            <label><input type="radio" name="frequency" value="Кілька разів на місяць"> Кілька разів на місяць</label>
        </div>

        <div class="field">
            <label>3. Назвіть ваш улюблений фільм або серіал:</label>
            <input type="text" name="fav_movie" placeholder="Наприклад: Інтерстеллар" required>
        </div>

        <div class="field options">
            <label>4. Де ви найчастіше дивитесь відеоконтент?</label>
            <label><input type="radio" name="platform" value="Стрімінгові сервіси (Netflix, Megogo тощо)" checked> Стрімінгові сервіси (Netflix, Megogo тощо)</label>
            <label><input type="radio" name="platform" value="YouTube"> YouTube</label>
            <label><input type="radio" name="platform" value="Кінотеатр"> Кінотеатр</label>
        </div>

        <button type="submit">Надіслати анкету</button>
    </form>
</div>
</body>
</html>
