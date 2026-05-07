<?php
require_once 'db.php';

// Получаем все события из БД
$events_sql = $mysqli->query("SELECT * FROM events");
$events = [];
while ($row = $events_sql->fetch_assoc()) {
    $events[$row['date']] = $row;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Календарь бухгалтерии</title>
    <link rel="stylesheet" href="style.css"/>
    <link rel="icon" type="image/x-icon" href="лого.ico">
</head>
<body>

<!-- Шапка -->
<header class="header">
    <a href="index.php" class="back-link">← Назад к новостям</a>
    <h1 class="page-title">Календарь бухгалтерии на 2026 год</h1>
    <div class="logo-container">
        <img src="logo.jpg" alt="Логотип" class="logo">
    </div>
</header>

<!-- Календарь -->
<div class="content">
    <div class="calendar">
        <?php
        // Месяцы на русском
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

                        // Пустые ячейки перед первым днем
                        for ($i = 1; $i < $day_of_week; $i++) {
                            echo '<td></td>';
                        }

                        for ($day = 1; $day <= $days_in_month; $day++, $day_of_week++) {
                            $current_date = sprintf("2026-%02d-%02d", $m, $day); // формат даты
                            $tooltip = '';
                            $bg_class = '';

                            if (!empty($events[$current_date])) {
                                $ev = $events[$current_date];
                                if ($ev['is_holiday']) {
                                    $bg_class = 'holiday-day';
                                    $tooltip .= "Выходной день\n";
                                }
                                if (!empty($ev['description'])) {
                                    $tooltip .= $ev['description'];
                                }
                            }

                            $tooltip = htmlspecialchars($tooltip ?: 'Нет событий');
                            ?>
                            <td class="<?= in_array($day_of_week % 7, [6, 0]) ? 'sun ' : '' ?><?= $bg_class ?>">
                            <a class="date-link" href="#" title="<?= $tooltip ?>" style="cursor: default;"><?= $day ?></a>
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
            if ($m % 6 === 0 || $m === 12) echo '</div>'; // закрытие строки
        }
        ?>
    </div>
</div>

<!-- Легенда -->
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