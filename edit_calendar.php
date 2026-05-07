<?php
require_once 'db.php';

$monthNamesRu = [
    'января', 'февраля', 'марта', 'апреля',
    'мая', 'июня', 'июля', 'августа',
    'сентября', 'октября', 'ноября', 'декабря'
];

// Обработка формы
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'];
    $date = $_POST['date'];
    $is_holiday = isset($_POST['is_holiday']) ? 1 : 0;
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');

    if ($action === 'add') {
        $check = $mysqli->prepare("SELECT id FROM events WHERE date = ?");
        $check->bind_param("s", $date);
        $check->execute();
        $check->store_result();

        if ($check->num_rows == 0) {
            $stmt = $mysqli->prepare("INSERT INTO events (date, is_holiday, title, description) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("siss", $date, $is_holiday, $title, $description);
            $stmt->execute();
        } else {
            echo "<script>alert('Событие для этой даты уже существует');</script>";
        }
    } elseif ($action === 'edit' && !empty($_POST['id'])) {
        $id = intval($_POST['id']);
        $stmt = $mysqli->prepare("UPDATE events SET date = ?, is_holiday = ?, title = ?, description = ? WHERE id = ?");
        $stmt->bind_param("sissi", $date, $is_holiday, $title, $description, $id);
        $stmt->execute();
    }

    header("Location: edit_calendar.php?date=" . urlencode($date));
    exit();
}

// Получаем все события из БД
$events_sql = $mysqli->query("SELECT * FROM events");
$events = [];
while ($row = $events_sql->fetch_assoc()) {
    $events[$row['date']] = $row;
}

// Получаем выбранную дату
$selected_date = $_GET['date'] ?? date('Y-m-d');
$event = $events[$selected_date] ?? [];

// Формируем дату для отображения
$date_for_form = date('j', strtotime($selected_date)) . ' ' .
                 $monthNamesRu[date('n', strtotime($selected_date)) - 1] . ' ' .
                 date('Y', strtotime($selected_date));
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Календарь событий</title>
    <link rel="stylesheet" href="style.css"/>
    <link rel="icon" type="image/x-icon" href="лого.ico">
</head>
<body>

<header class="header">
    <a href="index.php" class="back-link">← Назад к новостям</a>
    <h1 class="page-title">Календарь бухгалтерии на 2026 год</h1>
    <div class="logo-container">
        <img src="logo.jpg" alt="Логотип" class="logo">
    </div>
</header>

<div class="content">
    <div class="calendar">
        <?php
        $monthNames = ['Январь', 'Февраль', 'Март', 'Апрель',
                       'Май', 'Июнь', 'Июль', 'Август',
                       'Сентябрь', 'Октябрь', 'Ноябрь', 'Декабрь'];

        for ($m = 1; $m <= 12; $m++) {
            if (($m - 1) % 6 === 0) echo '<div class="calendar-row">';
            ?>
            <div class="month">
                <h2><?= $monthNames[$m - 1] ?></h2>
                <table>
                    <thead>
                        <tr>
                            <th>Пн</th><th>Вт</th><th>Ср</th><th>Чт</th><th>Пт</th><th>Сб</th><th>Вс</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $days_in_month = cal_days_in_month(CAL_GREGORIAN, $m, 2026);
                        $first_day = mktime(0, 0, 0, $m, 1, 2026);
                        $day_of_week = date('w', $first_day);
                        $day_of_week = $day_of_week == 0 ? 7 : $day_of_week;

                        echo '<tr>';

                        for ($i = 1; $i < $day_of_week; $i++) {
                            echo '<td class="empty">  </td>';
                        }

                        for ($day = 1; $day <= $days_in_month; $day++, $day_of_week++) {
                            $current_date = sprintf("2026-%02d-%02d", $m, $day);
                            $tooltip = '';
                            $bg_class = '';

                            if (!empty($events[$current_date])) {
                                $ev = $events[$current_date];
                                if ($ev['is_holiday']) {
                                    $bg_class = 'holiday-day';
                                    $tooltip .= "Выходной день\n";
                                }
                                if (!empty($ev['title'])) {
                                    $tooltip .= "Название: " . $ev['title'] . "\n";
                                }
                                if (!empty($ev['description'])) {
                                    $tooltip .= $ev['description'];
                                }
                            }

                            $tooltip = htmlspecialchars($tooltip ?: 'Нет событий');
                            ?>
                            <td class="<?= in_array($day_of_week % 7, [6, 0]) ? 'sun ' : '' ?><?= $bg_class ?>">
                                <a class="date-link" href="edit_calendar.php?date=<?= $current_date ?>" title="<?= $tooltip ?>"><?= $day ?></a>
                            </td>
                            <?php

                            if ($day_of_week % 7 === 0 && $day != $days_in_month) {
                                echo '</tr><tr>';
                            }
                        }

                        echo '</tr>';
                        ?>
                    </tbody>
                </table>
            </div>
            <?php
            if ($m % 6 === 0 || $m === 12) echo '</div>';
        }
        ?>
    </div>
</div>

<!-- Форма добавления/редактирования -->
<div id="event-form">
    <h2>
        <?php if (!empty($event)): ?>
            Редактировать событие за <?= htmlspecialchars($date_for_form) ?>
        <?php else: ?>
            Добавить событие за <?= htmlspecialchars($date_for_form) ?>
        <?php endif; ?>
    </h2>

    <form method="post" action="">
        <input type="hidden" name="date" value="<?= htmlspecialchars($selected_date) ?>">

        <label>
            <input type="checkbox" name="is_holiday" <?= (!empty($event) && $event['is_holiday']) ? 'checked' : '' ?>>
            Это выходной день
        </label>

        <label>
            Название события:
            <input type="text" name="title" value="<?= htmlspecialchars($event['title'] ?? '') ?>" placeholder="Введите название события">
        </label>

        <label>
            Описание:
            <textarea name="description" placeholder="Введите описание события..."><?= htmlspecialchars($event['description'] ?? '') ?></textarea>
        </label>

        <?php if (!empty($event)) { ?>
            <input type="hidden" name="id" value="<?= $event['id'] ?>">
            <input type="hidden" name="action" value="edit">
            <button type="submit">Сохранить изменения</button>
        <?php } else { ?>
            <input type="hidden" name="action" value="add">
            <button type="submit">Добавить событие</button>
        <?php } ?>
    </form>
</div>

<div class="legend">
    <h3>Легенда:</h3>
    <ul>
        <li><span class="legend-item holiday-day"></span> — Выходной день (установленный вручную)</li>
        <li><span class="legend-item sun"></span> — Суббота / Воскресенье</li>
        <li><span class="legend-item no-event"></span> — Нет событий</li>
    </ul>
</div>

</body>
</html>