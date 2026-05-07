<?php
// Настройки подключения к БД
$db_host = "MySQL-8.2";
$db_name = "profsouz_db";
$db_user = "root";
$db_pass = "";

session_start();

function getDB() {
    global $db_host, $db_name, $db_user, $db_pass;
    static $db = null;
    if ($db === null) {
        try {
            $db = new PDO("mysql:host=$db_host;dbname=$db_name;charset=utf8", $db_user, $db_pass);
            $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch(PDOException $e) {
            die("Ошибка подключения к БД: " . $e->getMessage());
        }
    }
    return $db;
}

// Обновляем структуру таблицы widgets
function updateWidgetsTable() {
    $db = getDB();
    try {
        $db->exec("ALTER TABLE widgets ADD COLUMN sections TEXT DEFAULT NULL AFTER title");
    } catch(PDOException $e) {}
    try {
        $db->exec("ALTER TABLE widgets ADD COLUMN link VARCHAR(255) DEFAULT NULL AFTER content");
    } catch(PDOException $e) {}
    try {
        $db->exec("ALTER TABLE widgets ADD COLUMN status ENUM('active', 'inactive') DEFAULT 'active' AFTER link");
    } catch(PDOException $e) {}
    try {
        $db->exec("ALTER TABLE widgets ADD COLUMN sort_order INT DEFAULT 1 AFTER status");
    } catch(PDOException $e) {}
}

updateWidgetsTable();

function getAllWidgets() {
    $db = getDB();
    $stmt = $db->prepare("SELECT * FROM widgets ORDER BY sort_order ASC");
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getWidgetById($id) {
    $db = getDB();
    $stmt = $db->prepare("SELECT * FROM widgets WHERE id = :id");
    $stmt->execute([':id' => $id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function addWidget($title, $sections, $content, $link, $status, $sort_order) {
    $db = getDB();
    $stmt = $db->prepare("INSERT INTO widgets (title, sections, content, link, status, sort_order) VALUES (:title, :sections, :content, :link, :status, :sort_order)");
    return $stmt->execute([
        ':title' => $title,
        ':sections' => $sections,
        ':content' => $content,
        ':link' => $link,
        ':status' => $status,
        ':sort_order' => $sort_order
    ]);
}

function updateWidget($id, $title, $sections, $content, $link, $status, $sort_order) {
    $db = getDB();
    $stmt = $db->prepare("UPDATE widgets SET title = :title, sections = :sections, content = :content, link = :link, status = :status, sort_order = :sort_order WHERE id = :id");
    return $stmt->execute([
        ':id' => $id,
        ':title' => $title,
        ':sections' => $sections,
        ':content' => $content,
        ':link' => $link,
        ':status' => $status,
        ':sort_order' => $sort_order
    ]);
}

function deleteWidget($id) {
    $db = getDB();
    $stmt = $db->prepare("DELETE FROM widgets WHERE id = :id");
    return $stmt->execute([':id' => $id]);
}

// Список разделов из меню-гамбургер
function getSectionsList() {
    return [
        'Администрация',
        'Все филиалы',
        'ОППО',
        'ППО',
        'СМУС',
        'Алмазное ЛПУМГ',
        'Бардымское ЛПУМГ',
        'Березниковское ЛПУМГ',
        'Воткинское ЛПУМГ',
        'Горнозаводское ЛПУМГ',
        'Гремячинское ЛПУМГ',
        'Кунгурское ЛПУМГ',
        'Можгинское ЛПУМГ',
        'Очерское ЛПУМГ',
        'Пермское ЛПУМГ',
        'Увинское ЛПУМГ',
        'Чайковское ЛПУМГ',
        'ИТЦ',
        'УАВР-1',
        'УАВР-2',
        'УМТСиК',
        'КСЦ',
        'СКЗ',
        'Управление связи'
    ];
}

$edit_widget = null;
$success_message = '';
$error_message = '';

if (isset($_GET['edit'])) {
    $edit_widget = getWidgetById($_GET['edit']);
}

if (isset($_POST['save_widget'])) {
    $title = trim($_POST['title'] ?? '');
    $sections = isset($_POST['sections']) ? implode(',', $_POST['sections']) : '';
    $content = $_POST['content'] ?? '';
    $link = trim($_POST['link'] ?? '');
    $status = $_POST['status'] ?? 'active';
    $sort_order = intval($_POST['sort_order'] ?? 1);
    $widget_id = $_POST['widget_id'] ?? null;
    
    if (!empty($title) && !empty($content)) {
        if ($widget_id) {
            updateWidget($widget_id, $title, $sections, $content, $link, $status, $sort_order);
            $success_message = 'Виджет успешно обновлён!';
        } else {
            addWidget($title, $sections, $content, $link, $status, $sort_order);
            $success_message = 'Виджет успешно добавлен!';
        }
        $edit_widget = null;
        header("Location: widgets_admin.php");
        exit;
    } else {
        $error_message = 'Заполните название и содержание виджета';
    }
}

if (isset($_GET['delete'])) {
    deleteWidget($_GET['delete']);
    $success_message = 'Виджет удалён!';
    header("Location: widgets_admin.php");
    exit;
}

if (isset($_GET['cancel'])) {
    $edit_widget = null;
    header("Location: widgets_admin.php");
    exit;
}

$widgets = getAllWidgets();
$sections_list = getSectionsList();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/x-icon" href="лого.ico">
    <title>Управление виджетами - Первичная профсоюзная организация</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Roboto:wght@400;500&display=swap');
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Roboto', 'Arial', sans-serif;
            font-weight: 400;
            line-height: 1.4;
            color: #333;
            overflow-x: hidden;
            background: #f5f7fa;
        }
        
        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 20px;
        }
        
        header {
            position: relative;
            background: url('!!!.jpg') no-repeat center center;
            background-size: cover;
            height: 300px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        
        .header-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            width: 100%;
            padding: 20px;
        }
        
        .nav-group {
            display: flex;
            align-items: flex-start;
            gap: 20px;
            position: relative;
        }
        
        .menu-toggle-btn {
            background: none;
            border: none;
            padding: 0;
            cursor: pointer;
            z-index: 1001;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 25px;
            height: 18px;
            position: relative;
        }
        
        .menu-toggle-btn svg {
            width: 25px;
            height: 18px;
            transition: all 0.3s ease;
        }
        
        .menu-toggle-btn svg .line {
            stroke: #fff;
            stroke-width: 3;
            stroke-linecap: round;
            transition: opacity 0.3s ease, transform 0.3s cubic-bezier(0.68, -0.55, 0.265, 1.55);
        }
        
        .menu-toggle-btn:not(.active) svg .line-h1,
        .menu-toggle-btn:not(.active) svg .line-h2,
        .menu-toggle-btn:not(.active) svg .line-h3 {
            opacity: 1;
            transform: scale(1);
        }
        .menu-toggle-btn:not(.active) svg .line-x1,
        .menu-toggle-btn:not(.active) svg .line-x2 {
            opacity: 0;
            transform: scale(0);
        }
        
        .menu-toggle-btn.active svg .line-h1,
        .menu-toggle-btn.active svg .line-h2,
        .menu-toggle-btn.active svg .line-h3 {
            opacity: 0;
            transform: scale(0);
        }
        .menu-toggle-btn.active svg .line-x1,
        .menu-toggle-btn.active svg .line-x2 {
            opacity: 1;
            transform: scale(1);
        }
        
        .fullscreen-menu {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: #0079c2;
            z-index: 1000;
            overflow-y: auto;
            padding: 20px;
        }
        
        .fullscreen-menu.active {
            display: block;
        }
        
        .menu-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }
        
        .menu-search {
            margin-bottom: 30px;
            width: 100%;
        }
        
        .menu-search input {
            width: 100%;
            padding: 8px 0;
            border: none;
            border-bottom: 2px solid #fff;
            background: transparent;
            color: #fff;
            font-size: 16px;
            outline: none;
        }
        
        .menu-search input::placeholder {
            color: rgba(255, 255, 255, 0.7);
        }
        
        .menu-search input:focus {
            border-bottom-color: #ffcc00;
        }
        
        .menu-section {
            margin-bottom: 30px;
            padding-bottom: 15px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .menu-section h3 {
            color: #ffffff;
            font-size: 18px;
            margin-bottom: 15px;
            padding-bottom: 5px;
            font-family: 'Roboto', 'Arial', sans-serif;
            font-weight: 500;
        }
        
        .menu-row {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 10px;
        }
        
        .menu-item {
            color: #ffffff;
            text-decoration: underline;
            font-size: 14px;
            padding: 5px 0;
            display: block;
            transition: color 0.2s;
            white-space: nowrap;
            font-family: 'Roboto', 'Arial', sans-serif;
            font-weight: 400;
        }
        
        .menu-item:hover {
            color: #ffffff;
            text-decoration: none;
        }
        
        .main-menu {
            display: flex;
            list-style: none;
        }
        
        .main-menu li {
            margin-right: 20px;
        }
        
        .main-menu a {
            text-decoration: underline;
            text-underline-offset: 4px;
            text-decoration-thickness: 1.5px;
            color: #ffffff;
            font-size: 14px;
            font-weight: 500;
            font-family: 'Roboto', 'Arial', sans-serif;
        }
        
        .logo-and-user {
            position: absolute;
            top: 0;
            right: 0;
            margin: 0;
            padding: 0;
            display: flex;
            align-items: flex-start;
            gap: 15px;
        }
        
        .logo {
            height: 80px;
            display: block;
            margin-top: 20px;
            margin-right: 20px;
        }
        
        .hero-text {
            color: #fff;
            font-size: 36px;
            font-weight: 500;
            line-height: 1.1;
            max-width: 80%;
            letter-spacing: -0.5px;
            padding: 0 20px 20px 20px;
            font-family: 'Roboto', 'Arial', sans-serif;
        }
        
        .content {
            padding: 40px 0;
        }
        
        .back-link {
            position: absolute;
            top: 20px;
            left: 20px;
            text-decoration: underline;
            text-underline-offset: 4px;
            text-decoration-thickness: 1.5px;
            color: #ffffff;
            font-size: 14px;
            font-weight: 500;
            background: none;
            padding: 5px 10px;
            transition: opacity 0.3s;
            z-index: 100;
            border-radius: 4px;
        }
        
        .back-link:hover {
            opacity: 0.8;
            background: rgba(255,255,255,0.2);
        }
        
        .widgets-table {
            background: white;
            border-radius: 8px;
            overflow-x: auto;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            margin-top: 20px;
            border: 1px solid #e0e0e0;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        th, td {
            padding: 12px 15px;
            text-align: left;
            vertical-align: top;
        }
        
        /* Линия между строками внутри tbody */
        tbody tr {
            border-bottom: 1px solid #e0e0e0;
        }
        
        /* Линия между шапкой и телом таблицы */
        thead tr {
            border-bottom: 2px solid #e0e0e0;
        }
        
        /* Убираем двойные границы у последней строки tbody */
        tbody tr:last-child {
            border-bottom: none;
        }
        
        /* Пропорции столбцов */
        th:nth-child(1), td:nth-child(1) {
            width: 8%;
            min-width: 50px;
        }
        
        th:nth-child(2), td:nth-child(2) {
            width: 20%;
            min-width: 120px;
        }
        
        th:nth-child(3), td:nth-child(3) {
            width: 30%;
        }
        
        th:nth-child(4), td:nth-child(4) {
            width: 10%;
            min-width: 90px;
        }
        
        th:nth-child(5), td:nth-child(5) {
            width: 8%;
            min-width: 60px;
        }
        
        th:nth-child(6), td:nth-child(6) {
            width: 24%;
            min-width: 200px;
        }
        
        /* Все ячейки переносят текст */
        td {
            word-wrap: break-word;
            overflow-wrap: break-word;
            word-break: break-word;
        }
        
        /* ========== КНОПКИ ДЕЙСТВИЙ ========== */
        .actions {
            display: flex;
            flex-direction: row;
            justify-content: center;
            align-items: center;
            gap: 10px;
            height: 100%;
        }
        
        .btn-edit, .btn-delete {
            padding: 6px 14px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            font-size: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 4px;
            white-space: nowrap;
            width: auto;
        }
        
        .btn-edit {
            background: #0079c2;
            color: white;
        }
        
        .btn-edit:hover {
            background: #0066a6;
        }
        
        .btn-delete {
            background: #dc3545;
            color: white;
        }
        
        .btn-delete:hover {
            background: #c82333;
        }
        
        .btn-add {
            background: #0079c2;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 500;
            margin-bottom: 20px;
        }
        
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            flex-wrap: wrap;
            gap: 15px;
        }
        
        .page-title {
            font-size: 24px;
            font-weight: 500;
            color: #0079c2;
            text-decoration: underline;
        }
        
        /* ========== УМЕНЬШЕННАЯ ФОРМА ========== */
        .form-container {
            display: none;
            background: white;
            padding: 15px 20px;
            margin-top: 20px;
            max-width: 2000px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .form-container.active {
            display: block;
            animation: fadeIn 0.3s ease;
        }
        
        .form-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
            padding-bottom: 8px;
            border-bottom: 1px solid #eee;
        }
        
        .form-header h2 {
            font-size: 18px;
            color: #333;
            margin: 0;
            font-weight: 500;
        }
        
        .close-form {
            background: none;
            border: none;
            font-size: 24px;
            font-weight: bold;
            color: #999;
            cursor: pointer;
            padding: 0;
            width: 28px;
            height: 28px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            transition: all 0.2s;
        }
        
        .close-form:hover {
            color: #333;
            background: #f0f0f0;
        }
        
        .form-content label {
            display: block;
            margin: 10px 0 5px;
            font-weight: 500;
            color: #333;
            font-size: 13px;
        }
        
        .form-content input[type="text"],
        .form-content input[type="number"],
        .form-content select {
            width: 100%;
            padding: 6px 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 13px;
            font-family: 'Roboto', 'Arial', sans-serif;
        }
        
        .form-group {
            margin-bottom: 12px;
        }
        
        .multiselect {
            position: relative;
            width: 100%;
        }
        
        .multiselect .select-box {
            width: 100%;
            padding: 6px 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            background: white;
            cursor: pointer;
            display: flex;
            flex-wrap: wrap;
            gap: 5px;
            align-items: center;
            min-height: 34px;
        }
        
        .multiselect .select-box .selected-tag {
            background: #0079c2;
            color: white;
            padding: 1px 6px;
            border-radius: 3px;
            font-size: 11px;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }
        
        .multiselect .select-box .selected-tag .remove-tag {
            cursor: pointer;
            font-weight: bold;
            margin-left: 5px;
        }
        
        .multiselect .select-box .placeholder {
            color: #999;
            font-size: 13px;
        }
        
        .multiselect .dropdown {
            display: none;
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            background: white;
            border: 1px solid #ddd;
            border-radius: 4px;
            margin-top: 5px;
            max-height: 200px;
            overflow-y: auto;
            z-index: 100;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        
        .multiselect .dropdown.active {
            display: block;
        }
        
        .multiselect .dropdown label {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 6px 10px;
            cursor: pointer;
            margin: 0;
            font-weight: 400;
            font-size: 13px;
        }
        
        .multiselect .dropdown label:hover {
            background: #f0f0f0;
        }
        
        .multiselect .dropdown input {
            width: auto;
            margin: 0;
        }
        
        .editor-toolbar {
            display: flex;
            flex-wrap: wrap;
            gap: 4px;
            padding: 6px;
            background: #f5f5f5;
            border: 1px solid #ddd;
            border-bottom: none;
            border-radius: 4px 4px 0 0;
        }
        
        .editor-btn {
            background: white;
            border: 1px solid #ccc;
            padding: 3px 8px;
            cursor: pointer;
            border-radius: 3px;
            font-size: 12px;
            transition: all 0.2s;
        }
        
        .editor-btn:hover {
            background: #e0e0e0;
            border-color: #0079c2;
        }
        
        .wysiwyg-editor {
            border: 1px solid #ddd;
            border-top: none;
            border-radius: 0 0 4px 4px;
            padding: 8px;
            min-height: 120px;
            background: #fff;
            font-size: 13px;
            line-height: 1.4;
            overflow-y: auto;
            font-family: 'Roboto', 'Arial', sans-serif;
        }
        
        .wysiwyg-editor:focus {
            outline: none;
            border-color: #0079c2;
        }
        
        .wysiwyg-editor img {
            max-width: 100%;
            height: auto;
            margin: 5px 0;
        }
        
        .wysiwyg-editor table {
            border-collapse: collapse;
            width: 100%;
            margin: 10px 0;
        }
        
        .wysiwyg-editor th,
        .wysiwyg-editor td {
            border: 1px solid #ddd;
            padding: 6px;
        }
        
        .wysiwyg-editor ul,
        .wysiwyg-editor ol {
            margin: 8px 0 8px 20px;
            padding-left: 0;
        }
        
        .wysiwyg-editor li {
            margin: 3px 0;
        }
        
        .section-tag {
            background: #0079c2;
            color: white;
            padding: 2px 8px;
            border-radius: 3px;
            font-size: 11px;
            display: inline-block;
            margin: 2px;
            white-space: nowrap;
        }
        
        .status-badge {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            white-space: nowrap;
        }
        
        .status-active {
            background: #d4edda;
            color: #155724;
        }
        
        .status-inactive {
            background: #f8d7da;
            color: #721c24;
        }
        
        .hidden-file-input {
            display: none;
        }
        
        .form-buttons {
            display: flex;
            justify-content: flex-end;
            gap: 8px;
            margin-top: 15px;
        }
        
        .btn-save {
            background: #0079c2;
            color: white;
            border: none;
            padding: 6px 16px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 500;
        }
        
        .btn-save:hover {
            background: #0066a6;
        }
        
        .btn-cancel {
            background: #f5f5f5;
            border: 1px solid #ccc;
            color: #333;
            padding: 6px 16px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 13px;
        }
        
        .btn-cancel:hover {
            background: #eaeaea;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        @media (max-width: 768px) {
            header {
                height: auto;
            }
            
            .header-top {
                padding: 10px;
                flex-wrap: wrap;
            }
            
            .main-menu {
                display: none;
            }
            
            .hero-text {
                font-size: 24px;
                padding: 10px;
                margin-top: 60px;
                max-width: 100%;
            }
            
            .back-link {
                top: 15px;
                left: 15px;
                font-size: 12px;
            }
            
            .container {
                padding: 0 10px;
            }
            
            .content {
                padding: 20px 0;
            }
            
            .page-title {
                font-size: 20px;
            }
            
            th, td {
                padding: 8px 10px;
            }
            
            /* На мобилке убираем фиксированные ширины */
            th:nth-child(1), td:nth-child(1),
            th:nth-child(2), td:nth-child(2),
            th:nth-child(3), td:nth-child(3),
            th:nth-child(4), td:nth-child(4),
            th:nth-child(5), td:nth-child(5),
            th:nth-child(6), td:nth-child(6) {
                width: auto;
            }
            
            /* На мобилке кнопки друг под другом */
            .actions {
                flex-direction: column;
                align-items: stretch;
                gap: 6px;
            }
            
            .btn-edit, .btn-delete {
                width: 100%;
                justify-content: center;
            }
            
            /* Форма на мобилке */
            .form-container {
                max-width: 100%;
                padding: 12px 15px;
            }
        }
    </style>
</head>
<body>
<header>
        <div class="header-top">
            <div class="nav-group">
                <button class="menu-toggle-btn" id="menuToggleBtn" aria-label="Меню">
                    <svg width="25" height="18" viewBox="0 0 25 18" fill="none">
                        <path d="M2 2 L23 2" class="line line-h1" />
                        <path d="M2 9 L23 9" class="line line-h2" />
                        <path d="M2 16 L23 16" class="line line-h3" />
                        <path d="M2 2 L23 16" class="line line-x1" />
                        <path d="M2 16 L23 2" class="line line-x2" />
                    </svg>
                </button>
                <ul class="main-menu">
                    <?php
                    $mainMenuItems = [
                        'О компании',
                        'Руководство компании',
                        'Телефонный справочник',
                        'Новости портала',
                        'Вакансии',
                        'Просмотр календаря',
                        'Редактировать календарь'
                    ];
                    foreach ($mainMenuItems as $item) {
                        if ($item == 'Просмотр календаря') {
                            echo '<li><a href="view_calendar.php">' . htmlspecialchars($item) . '</a></li>';
                        } elseif ($item == 'Редактировать календарь') {
                            echo '<li><a href="edit_calendar.php">' . htmlspecialchars($item) . '</a></li>';
                        } else {
                            echo '<li><a href="#">' . htmlspecialchars($item) . '</a></li>';
                        }
                    }
                    ?>
                </ul>
            </div>
            <div class="logo-and-user">
                <img src="лого.png" alt="Логотип" class="logo">
            </div>
        </div>
        <h1 class="hero-text">Первичная профсоюзная организация</h1>
    </header>
    
    
    <div class="fullscreen-menu" id="fullscreenMenu">
        <div class="menu-content">
            <div class="menu-search">
                <input type="text" placeholder="Что ищем?" id="searchInput">
            </div>
            <div class="menu-section">
                <h3>Филиалы</h3>
                <div class="menu-row">
                    <?php $branches = ['Администрация','Алмазное ЛПУМГ','Бардымское ЛПУМГ','Березниковское ЛПУМГ','Воткинское ЛПУМГ','Горнозаводское ЛПУМГ','Гремячинское ЛПУМГ','Кунгурское ЛПУМГ','Можгинское ЛПУМГ','Очерское ЛПУМГ','Пермское ЛПУМГ','Увинское ЛПУМГ','Чайковское ЛПУМГ','ИТЦ','УАВР-1','УАВР-2','УМТСиК','КСЦ','СКЗ','Управление связи']; 
                    foreach($branches as $b) echo '<a href="#" class="menu-item">'.htmlspecialchars($b).'</a>'; ?>
                </div>
            </div>
            <div class="menu-section">
                <h3>Отделы</h3>
                <div class="menu-row">
                    <?php $departments = ['ПДС','ПОЗКС','ПОЗК','ПОА','ОГС','ОГЭ','ПОМО','Технический отдел','Гр.ЗАГНКС','Отдел охраны труда','ОООСиЗ','Планово-экономический отдел','Финансовый отдел','Отдел налогов','Бухгалтерия','Отдел внутреннего аудита','Отдел управления имуществом','Юридический отдел','ООТиЗ','ОКиТО','Отдел социального развития','ОППЗ','Транспортный отдел','Специальный отдел','ОДО','СИУС','НИЛ','Учебно-производственный центр','СЭЗиС','Маркетинговая служба','Сл.СОиСМИ','СОРСОФ','СОВОФ','САМО','СППБ','ПОЭМГ','ПОЭГРС','ОСИД']; 
                    foreach($departments as $d) echo '<a href="#" class="menu-item">'.htmlspecialchars($d).'</a>'; ?>
                </div>
            </div>
            <div class="menu-section">
                <h3>Организации</h3>
                <div class="menu-row">
                    <?php $orgs = ['ОППО','ППО','СМУС','СОГАЗ','Газпромбанк']; 
                    foreach($orgs as $o) echo '<a href="#" class="menu-item">'.htmlspecialchars($o).'</a>'; ?>
                </div>
            </div>
            <div class="menu-section">
                <h3>Управление</h3>
                <div class="menu-row">
                    <a href="widgets_admin.php" class="menu-item">Управление виджетами</a>
                </div>
            </div>
        </div>
    </div>
    
    <div class="content container">
        
        <div class="page-header">
            <h2 class="page-title">Список виджетов</h2>
            <button class="btn-add" id="addWidgetBtn">+ Добавить виджет</button>
        </div>
        
        <div id="widgetsTableContainer">
            <div class="widgets-table">
                <table>
                    <thead>
                        <tr>
                            <th>Номер</th>
                            <th>Название</th>
                            <th>Разделы</th>
                            <th>Статус</th>
                            <th>Порядок</th>
                            <th>Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($widgets)): ?>
                            <tr>
                                <td colspan="6" style="text-align: center; color: #999;">Виджетов пока нет. Добавьте первый виджет!</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($widgets as $widget): ?>
                                <tr>
                                    <td><?php echo $widget['id']; ?></td>
                                    <td><?php echo htmlspecialchars($widget['title']); ?></td>
                                    <td>
                                        <?php 
                                        $sections_arr = explode(',', $widget['sections'] ?? '');
                                        foreach($sections_arr as $s) {
                                            if(trim($s)) {
                                                echo '<span class="section-tag">' . htmlspecialchars(trim($s)) . '</span> ';
                                            }
                                        }
                                        ?>
                                    </td>
                                    <td>
                                        <span class="status-badge <?php echo $widget['status'] == 'active' ? 'status-active' : 'status-inactive'; ?>">
                                            <?php echo $widget['status'] == 'active' ? 'Активен' : 'Неактивен'; ?>
                                        </span>
                                    </td>
                                    <td><?php echo !empty($widget['sort_order']) ? $widget['sort_order'] : '1'; ?></td>
                                    <td class="actions">
                                        <a href="?edit=<?php echo $widget['id']; ?>" class="btn-edit">Редактировать</a>
                                        <a href="?delete=<?php echo $widget['id']; ?>" class="btn-delete" onclick="return confirm('Удалить виджет?')">Удалить</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
        
        <!-- Уменьшенная форма добавления/редактирования виджета -->
        <div class="form-container" id="widgetFormContainer">
            <div class="form-header">
                <h2 id="formTitle"><?php echo $edit_widget ? 'Редактирование виджета' : 'Добавление виджета'; ?></h2>
                <button class="close-form" id="closeFormBtn">&times;</button>
            </div>
            
            <form method="POST" action="" class="form-content" id="widgetForm" enctype="multipart/form-data">
                <input type="hidden" name="widget_id" id="widget_id" value="<?php echo $edit_widget['id'] ?? ''; ?>">
                <input type="hidden" name="content" id="hiddenContent">
                
                <div class="form-group">
                    <label>Раздел</label>
                    <div class="multiselect" id="multiselect">
                        <div class="select-box" id="selectBox">
                            <div class="selected-items" id="selectedItems"></div>
                            <div class="placeholder" id="placeholder">Выберите разделы</div>
                        </div>
                        <div class="dropdown" id="dropdown">
                            <?php 
                            $selected_sections = $edit_widget ? explode(',', $edit_widget['sections'] ?? '') : [];
                            foreach ($sections_list as $section): 
                            ?>
                                <label>
                                    <input type="checkbox" value="<?php echo htmlspecialchars($section); ?>" <?php echo in_array($section, $selected_sections) ? 'checked' : ''; ?>>
                                    <?php echo htmlspecialchars($section); ?>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <input type="hidden" name="sections[]" id="sectionsHidden" value="">
                </div>
                
                <div class="form-group">
                    <label>Наименование</label>
                    <input type="text" name="title" id="title" value="<?php echo htmlspecialchars($edit_widget['title'] ?? ''); ?>" placeholder="Введите название виджета" required>
                </div>
                
                <div class="form-group">
                    <label>Контент</label>
                    <div class="editor-toolbar">
                        <button type="button" class="editor-btn" onclick="formatText('bold')"><b>B</b></button>
                        <button type="button" class="editor-btn" onclick="formatText('italic')"><i>I</i></button>
                        <button type="button" class="editor-btn" onclick="formatText('underline')"><u>U</u></button>
                        <button type="button" class="editor-btn" onclick="formatText('insertUnorderedList')">•</button>
                        <button type="button" class="editor-btn" onclick="formatText('insertOrderedList')">1.</button>
                        <button type="button" class="editor-btn" id="uploadImageBtn">🖼️</button>
                        <button type="button" class="editor-btn" onclick="insertTable()">📊</button>
                        <button type="button" class="editor-btn" onclick="insertLink()">🔗</button>
                    </div>
                    <input type="file" id="imageUploadInput" class="hidden-file-input" accept="image/jpeg,image/png,image/gif,image/webp">
                    <div id="editor" class="wysiwyg-editor" contenteditable="true"><?php echo $edit_widget['content'] ?? ''; ?></div>
                </div>
                
                <div class="form-group">
                    <label>Ссылка</label>
                    <input type="text" name="link" id="link" value="<?php echo htmlspecialchars($edit_widget['link'] ?? ''); ?>" placeholder="https://example.com">
                    <small style="color: #666; font-size: 11px;">При клике на виджет</small>
                </div>
                
                <div class="form-group">
                    <label>Статус</label>
                    <select name="status" id="status">
                        <option value="active" <?php echo ($edit_widget && $edit_widget['status'] == 'active') ? 'selected' : ''; ?>>Активен</option>
                        <option value="inactive" <?php echo ($edit_widget && $edit_widget['status'] == 'inactive') ? 'selected' : ''; ?>>Неактивен</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Порядок</label>
                    <input type="number" name="sort_order" id="sort_order" min="1" max="10" value="<?php echo $edit_widget['sort_order'] ?? 1; ?>" placeholder="1-10" required>
                    <small style="color: #666; font-size: 11px;">От 1 до 10. Меньше число = выше в списке</small>
                </div>
                
                <div class="form-buttons">
                    <button type="submit" name="save_widget" class="btn-save">Сохранить</button>
                    <button type="button" id="cancelFormBtn" class="btn-cancel">Отмена</button>
                </div>
            </form>
        </div>
    </div>
    
    <script>
        const menuToggleBtn = document.getElementById('menuToggleBtn');
        const fullscreenMenu = document.getElementById('fullscreenMenu');
        const searchInput = document.getElementById('searchInput');
        const widgetsTableContainer = document.getElementById('widgetsTableContainer');
        const widgetFormContainer = document.getElementById('widgetFormContainer');
        const addWidgetBtn = document.getElementById('addWidgetBtn');
        const closeFormBtn = document.getElementById('closeFormBtn');
        const cancelFormBtn = document.getElementById('cancelFormBtn');
        const formTitle = document.getElementById('formTitle');
        const editor = document.getElementById('editor');
        const hiddenContent = document.getElementById('hiddenContent');
        const widgetForm = document.getElementById('widgetForm');
        const imageUploadInput = document.getElementById('imageUploadInput');
        const uploadImageBtn = document.getElementById('uploadImageBtn');
        
        const selectBox = document.getElementById('selectBox');
        const dropdown = document.getElementById('dropdown');
        const selectedItems = document.getElementById('selectedItems');
        const placeholder = document.getElementById('placeholder');
        const sectionsHidden = document.getElementById('sectionsHidden');
        const checkboxes = dropdown ? dropdown.querySelectorAll('input[type="checkbox"]') : [];
        
        function updateMultiselect() {
            const checked = Array.from(checkboxes).filter(cb => cb.checked);
            const selectedValues = checked.map(cb => cb.value);
            sectionsHidden.value = selectedValues.join(',');
            selectedItems.innerHTML = '';
            if (checked.length > 0) {
                placeholder.style.display = 'none';
                checked.forEach(cb => {
                    const tag = document.createElement('span');
                    tag.className = 'selected-tag';
                    tag.innerHTML = cb.value + '<span class="remove-tag" data-value="' + cb.value + '">&times;</span>';
                    selectedItems.appendChild(tag);
                });
            } else {
                placeholder.style.display = 'block';
            }
            document.querySelectorAll('.remove-tag').forEach(removeBtn => {
                removeBtn.addEventListener('click', function(e) {
                    e.stopPropagation();
                    const value = this.getAttribute('data-value');
                    const checkbox = Array.from(checkboxes).find(cb => cb.value === value);
                    if (checkbox) checkbox.checked = false;
                    updateMultiselect();
                });
            });
        }
        
        if (selectBox) {
            selectBox.addEventListener('click', function(e) {
                e.stopPropagation();
                if (dropdown) dropdown.classList.toggle('active');
            });
        }
        
        checkboxes.forEach(checkbox => {
            checkbox.addEventListener('change', function(e) {
                e.stopPropagation();
                updateMultiselect();
            });
        });
        
        document.addEventListener('click', function() {
            if (dropdown) dropdown.classList.remove('active');
        });
        
        if (dropdown) {
            dropdown.addEventListener('click', function(e) {
                e.stopPropagation();
            });
        }
        
        if (typeof updateMultiselect === 'function') updateMultiselect();
        
        if (widgetForm) {
            widgetForm.addEventListener('submit', function(e) {
                hiddenContent.value = editor.innerHTML;
                if (!editor.innerText.trim() && !editor.innerHTML.trim()) {
                    e.preventDefault();
                    alert('Пожалуйста, введите содержание виджета');
                }
            });
        }
        
        <?php if (isset($_GET['edit'])): ?>
            widgetsTableContainer.style.display = 'none';
            widgetFormContainer.classList.add('active');
            setTimeout(function() {
                if (editor) editor.focus();
            }, 100);
        <?php endif; ?>
        
        if (addWidgetBtn) {
            addWidgetBtn.addEventListener('click', function() {
                document.getElementById('widget_id').value = '';
                document.getElementById('title').value = '';
                document.getElementById('link').value = '';
                document.getElementById('sort_order').value = '1';
                document.getElementById('status').value = 'active';
                checkboxes.forEach(cb => cb.checked = false);
                updateMultiselect();
                if (editor) editor.innerHTML = '';
                formTitle.textContent = 'Добавление виджета';
                widgetsTableContainer.style.display = 'none';
                widgetFormContainer.classList.add('active');
                widgetFormContainer.scrollIntoView({ behavior: 'smooth', block: 'start' });
                setTimeout(function() {
                    if (editor) editor.focus();
                }, 100);
            });
        }
        
        function closeForm() {
            widgetsTableContainer.style.display = 'block';
            widgetFormContainer.classList.remove('active');
            window.location.href = 'widgets_admin.php';
        }
        
        if (closeFormBtn) {
            closeFormBtn.addEventListener('click', closeForm);
        }
        
        if (cancelFormBtn) {
            cancelFormBtn.addEventListener('click', closeForm);
        }
        
        function formatText(command) {
            document.execCommand(command, false, null);
            editor.focus();
        }
        
        function insertTable() {
            const rows = prompt('Количество строк:', '3');
            const cols = prompt('Количество столбцов:', '3');
            if (rows && cols) {
                let tableHtml = '<table border="1" style="border-collapse:collapse; width:100%;">';
                for (let i = 0; i < parseInt(rows); i++) {
                    tableHtml += '<tr>';
                    for (let j = 0; j < parseInt(cols); j++) {
                        const tag = i === 0 ? 'th' : 'td';
                        const text = i === 0 ? 'Заголовок' : 'Ячейка';
                        tableHtml += `<${tag} style="padding:6px;">${text}</${tag}>`;
                    }
                    tableHtml += '</tr>';
                }
                tableHtml += '</table><br>';
                document.execCommand('insertHTML', false, tableHtml);
                editor.focus();
            }
        }
        
        function insertLink() {
            const url = prompt('Введите URL ссылки:', 'https://');
            if (url) {
                const selectedText = window.getSelection().toString();
                const text = selectedText || prompt('Текст ссылки:', 'Ссылка');
                document.execCommand('createLink', false, url);
                if (!selectedText) {
                    const link = editor.querySelector('a:last-of-type');
                    if (link) link.textContent = text;
                }
                editor.focus();
            }
        }
        
        if (uploadImageBtn) {
            uploadImageBtn.addEventListener('click', function() {
                imageUploadInput.click();
            });
        }
        
        if (imageUploadInput) {
            imageUploadInput.addEventListener('change', function(e) {
                const file = e.target.files[0];
                if (!file) return;
                if (!file.type.match('image.*')) {
                    alert('Пожалуйста, выберите файл изображения (JPG, PNG, GIF, WEBP)');
                    return;
                }
                const formData = new FormData();
                formData.append('image', file);
                const loadingMsg = document.createElement('div');
                loadingMsg.textContent = 'Загрузка изображения...';
                loadingMsg.style.cssText = 'background:#f0f0f0; padding:8px; margin:8px 0; border-radius:4px; text-align:center; font-size:12px;';
                editor.appendChild(loadingMsg);
                editor.focus();
                fetch('upload_image.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    loadingMsg.remove();
                    if (data.success) {
                        const img = document.createElement('img');
                        img.src = data.url;
                        img.alt = 'Изображение';
                        img.style.maxWidth = '100%';
                        img.style.borderRadius = '6px';
                        img.style.margin = '8px 0';
                        editor.appendChild(img);
                        editor.appendChild(document.createElement('br'));
                        editor.focus();
                    } else {
                        alert('Ошибка загрузки: ' + data.error);
                    }
                })
                .catch(error => {
                    loadingMsg.remove();
                    alert('Ошибка загрузки изображения');
                });
                imageUploadInput.value = '';
            });
        }
        
        function toggleFullscreenMenu() {
            fullscreenMenu.classList.toggle('active');
            menuToggleBtn.classList.toggle('active');
            if (fullscreenMenu.classList.contains('active')) {
                document.body.style.overflow = 'hidden';
            } else {
                document.body.style.overflow = '';
            }
        }
        
        if (menuToggleBtn) {
            menuToggleBtn.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                toggleFullscreenMenu();
            });
        }
        
        if (searchInput) {
            searchInput.addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    const searchTerm = this.value.trim().toLowerCase();
                    if (searchTerm) {
                        const menuItems = document.querySelectorAll('.menu-item');
                        let found = false;
                        menuItems.forEach(item => {
                            if (item.textContent.toLowerCase().includes(searchTerm)) {
                                item.style.backgroundColor = '#ffcc00';
                                item.style.color = '#333';
                                found = true;
                            } else {
                                item.style.backgroundColor = '';
                                item.style.color = '#ffffff';
                            }
                        });
                        if (!found) alert('По запросу "' + searchTerm + '" ничего не найдено');
                    } else {
                        alert('Введите поисковый запрос');
                    }
                }
            });
        }
        
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && fullscreenMenu.classList.contains('active')) {
                toggleFullscreenMenu();
            }
        });
    </script>
</body>
</html>