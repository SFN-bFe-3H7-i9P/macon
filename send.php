<?php
header('Content-Type: text/html; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.html');
    exit;
}

$name    = isset($_POST['name']) ? htmlspecialchars(trim($_POST['name']), ENT_QUOTES, 'UTF-8') : '';
$phone   = isset($_POST['phone']) ? htmlspecialchars(trim($_POST['phone']), ENT_QUOTES, 'UTF-8') : '';
$model   = isset($_POST['model']) ? htmlspecialchars(trim($_POST['model']), ENT_QUOTES, 'UTF-8') : '';
$size    = isset($_POST['size']) ? htmlspecialchars(trim($_POST['size']), ENT_QUOTES, 'UTF-8') : '';
$comment = isset($_POST['comment']) ? htmlspecialchars(trim($_POST['comment']), ENT_QUOTES, 'UTF-8') : '';

$errors = [];

if ($name === '') {
    $errors[] = 'Не указано имя покупателя.';
}

if ($phone === '') {
    $errors[] = 'Не указан контактный номер телефона.';
}

if (empty($errors)) {
    $date = date('d.m.Y H:i:s');
    $logEntry = "[$date] Имя: $name | Телефон: $phone | Модель: $model | Размер: $size | Комментарий: $comment" . PHP_EOL;
    file_put_contents(__DIR__ . '/orders.txt', $logEntry, FILE_APPEND | LOCK_EX);
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Статус заявки — KICKS LAB</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .status-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #F5F5F5;
            padding: 20px;
        }
        .status-card {
            background-color: #FFFFFF;
            max-width: 520px;
            width: 100%;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            text-align: center;
        }
        .status-card__title {
            font-size: 26px;
            margin-bottom: 16px;
        }
        .status-card__text {
            color: #555555;
            margin-bottom: 24px;
            font-size: 15px;
        }
        .status-details {
            background-color: #F5F5F5;
            padding: 16px;
            border-radius: 6px;
            text-align: left;
            margin-bottom: 28px;
            font-size: 14px;
        }
        .status-details p {
            margin-bottom: 6px;
        }
        .status-error {
            color: #C85A32;
            font-weight: 600;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="status-wrapper">
        <div class="status-card">
            <?php if (!empty($errors)): ?>
                <h1 class="status-card__title">Ошибка оформления</h1>
                <div class="status-error">
                    <?php foreach ($errors as $error): ?>
                        <p><?php echo $error; ?></p>
                    <?php endforeach; ?>
                </div>
                <a href="index.html#order" class="btn btn--primary">Вернуться к форме</a>
            <?php else: ?>
                <h1 class="status-card__title">Заявка успешно принята!</h1>
                <p class="status-card__text">
                    Спасибо, <strong><?php echo $name; ?></strong>! Менеджер KICKS LAB свяжется с вами 
                    по номеру <strong><?php echo $phone; ?></strong> в течение 15 минут.
                </p>
                <div class="status-details">
                    <p><strong>Выбранная модель:</strong> <?php echo $model; ?></p>
                    <p><strong>Размер:</strong> <?php echo $size; ?></p>
                    <?php if ($comment !== ''): ?>
                        <p><strong>Комментарий:</strong> <?php echo $comment; ?></p>
                    <?php endif; ?>
                </div>
                <a href="index.html" class="btn btn--primary">На главную страницу</a>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
