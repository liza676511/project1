<?php

// Настройки подключения к БД
$db_host = "MySQL-8.2";
$db_name = "profsouz_db";
$db_user = "root";
$db_pass = "";

session_start();

if (isset($_GET['clear_tags']) && isset($_SESSION['user_role']) && $_SESSION['user_role'] == 'admin') {
    // Очищаем куки со скрытыми тегами
    setcookie('hidden_tags', '', time() - 3600, '/');
    header("Location: index.php");
    exit();
}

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

function installDatabase() {
    $db = getDB();
    $db->exec("CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        full_name VARCHAR(100),
        email VARCHAR(100) UNIQUE,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )");
    $db->exec("CREATE TABLE IF NOT EXISTS news (
        id INT AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(255) NOT NULL,
        content TEXT NOT NULL,
        tags VARCHAR(255),
        views INT DEFAULT 0,
        is_published TINYINT(1) DEFAULT 1,
        user_id INT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
    )");
    $db->exec("CREATE TABLE IF NOT EXISTS events (
        id INT AUTO_INCREMENT PRIMARY KEY,
        date DATE NOT NULL UNIQUE,
        is_holiday TINYINT(1) DEFAULT 0,
        title VARCHAR(255),
        description TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )");
    $db->exec("CREATE TABLE IF NOT EXISTS widgets (
        id INT AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(255) NOT NULL,
        content TEXT NOT NULL,
        link VARCHAR(500) DEFAULT NULL,
        section VARCHAR(100) DEFAULT 'main',
        sort_order INT DEFAULT 0,
        is_active TINYINT(1) DEFAULT 1,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )");
    
    $stmt = $db->prepare("SELECT id FROM users WHERE username = 'admin'");
    $stmt->execute();
    if ($stmt->rowCount() == 0) {
        $hashed_password = password_hash('123456', PASSWORD_DEFAULT);
        $insert = $db->prepare("INSERT INTO users (username, password, full_name, email) VALUES ('admin', :password, 'Администратор', 'admin@profsouz.ru')");
        $insert->execute([':password' => $hashed_password]);
    }
    
    $stmt_w = $db->prepare("SELECT id FROM widgets LIMIT 1");
    $stmt_w->execute();
    if ($stmt_w->rowCount() == 0) {
        $db->exec("INSERT INTO widgets (title, content, link, section, sort_order) VALUES 
            ('КОЛЛЕКТИВНЫЙ ДОГОВОР', '<img src=\"02.jpg\" alt=\"Коллективный договор\" style=\"width:100%; display:block;\">', '#', 'main', 1),
            ('БЕССМЕРТНЫЙ ПОЛК', '<img src=\"03.jpg\" alt=\"Бессмертный полк\" style=\"width:100%; display:block;\">', '#', 'main', 2),
            ('ООО «ГАЗПРОМ ТРАНСГАЗ ЧАЙКОВСКИЙ»', '<img src=\"01.jpg\" alt=\"Газпром трансгаз Чайковский\" style=\"width:100%; display:block;\">', '#', 'main', 3)
        ");
    }
}

if (!isset($_GET['installed'])) installDatabase();

function getAllNews() {
    $db = getDB();
    $stmt = $db->prepare("SELECT n.*, u.username, u.full_name FROM news n LEFT JOIN users u ON n.user_id = u.id ORDER BY n.created_at DESC");
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getAllWidgets() {
    $db = getDB();
    $stmt = $db->prepare("SELECT * FROM widgets WHERE status = 'active' ORDER BY sort_order ASC");
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function addNews($title, $content, $tags) {
    $db = getDB();
    $user_id = 1;
    $stmt = $db->prepare("INSERT INTO news (title, content, tags, user_id) VALUES (:title, :content, :tags, :user_id)");
    return $stmt->execute([':title' => $title, ':content' => $content, ':tags' => $tags, ':user_id' => $user_id]);
}

if (isset($_POST['add_news'])) {
    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');
    $tags = trim($_POST['tags'] ?? '');
    if (!empty($title) && !empty($content)) {
        if (addNews($title, $content, $tags)) $success_message = 'Новость успешно добавлена!';
        else $error_message = 'Ошибка при добавлении новости';
    }
}

$all_news = getAllNews();
$all_widgets = getAllWidgets();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/x-icon" href="лого.ico">
    <title>Первичная профсоюзная организация</title>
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
            background: #ffffff;
        }
        
        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 20px;
        }
        
        /* ШАПКА - НИЖЕ ВИДЖЕТОВ */
        header {
            position: relative;
            background: url('!!!.jpg') no-repeat center center;
            background-size: cover;
            height: 300px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            z-index: 1;
        }
        
        .header-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            width: 100%;
            padding: 20px;
            position: relative;
            z-index: 20;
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
            z-index: 22;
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
            z-index: 21;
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
            position: relative;
            z-index: 1;
        }
        
        .content {
            padding: 40px 0;
        }
        
        .two-columns {
            display: flex;
            gap: 30px;
        }
        
        .news-column {
            flex: 2.4;
        }
        
        /* ВИДЖЕТЫ - ПОВЕРХ ШАПКИ */
        .widgets-column {
            flex: 2.6;
            margin-top: -70px;
            position: relative;
            z-index: 10;
        }
        
        .tabs {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
            background: white;
            padding: 15px 20px;
            border-radius: 12px;
            /* box-shadow: 0 2px 8px rgba(0,0,0,0.05); */
        }
        
        .tab-links {
            display: flex;
            gap: 30px;
        }
        
        .tab-links a {
            color: #333;
            text-decoration: none;
            font-size: 16px;
            font-weight: 500;
            font-family: 'Roboto', 'Arial', sans-serif;
        }
        
        .tab-links a.active {
            color: #0079c2;
            border-bottom: 2px solid #0079c2;
        }
        
        .post-button {
            padding: 8px 16px;
            background-color: #f5f5f5;
            border: 1px solid #ccc;
            border-radius: 4px;
            color: #333;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            margin-left: auto;
            cursor: pointer;
            font-family: 'Roboto', 'Arial', sans-serif;
        }
        
        .post-button:hover {
            background-color: #e0e0e0;
        }
        
        .tags {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin: 20px 0;
        }
        
        .tag {
            color: #0079c2;
            text-decoration: underline;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            font-family: 'Roboto', 'Arial', sans-serif;
        }
        
        .tag:hover {
            color: #005a8f;
        }
        
        .alert {
            padding: 15px;
            margin: 20px 0;
            border-radius: 4px;
            font-size: 14px;
            font-family: 'Roboto', 'Arial', sans-serif;
        }
        
        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .alert-error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .news-list {
            margin-top: 30px;
        }
        
        .news-item {
            background: #fff;
            /* border: 1px solid #e0e0e0; */
            /* border-radius: 8px; */
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }
        
        .news-item-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 15px;
        }
        
        .news-title {
            color: #0079c2;
            font-size: 20px;
            font-weight: 500;
            text-decoration: underline;
            margin: 0;
            font-family: 'Roboto', 'Arial', sans-serif;
        }
        
        .news-meta {
            color: #666;
            font-size: 14px;
            margin-top: 5px;
            font-family: 'Roboto', 'Arial', sans-serif;
        }
        
        .news-author {
            font-weight: 500;
            color: #333;
        }
        
        .news-date {
            color: #888;
        }
        
        .news-tags {
            margin-top: 10px;
        }
        
        .news-tag {
            display: inline-block;
            background: #f0f0f0;
            color: #0079c2;
            padding: 3px 8px;
            border-radius: 3px;
            font-size: 12px;
            margin-right: 5px;
            text-decoration: none;
            font-family: 'Roboto', 'Arial', sans-serif;
        }
        
        .news-content {
            line-height: 1.6;
            margin-top: 15px;
            padding-top: 15px;
            border-top: 1px solid #eee;
            font-family: 'Roboto', 'Arial', sans-serif;
        }
        
        .news-content b, .news-content strong { font-weight: bold; }
        .news-content i, .news-content em { font-style: italic; }
        .news-content u { text-decoration: underline; }
        .news-content ul, .news-content ol { margin-left: 20px; padding-left: 20px; }
        .news-content li { margin-bottom: 5px; }
        .news-content table { border-collapse: collapse; width: 100%; margin: 10px 0; }
        .news-content th, .news-content td { border: 1px solid #ddd; padding: 8px; }
        .news-content th { background: #f5f5f5; }
        .news-content img { max-width: 100%; height: auto; border-radius: 4px; }
        
        .widgets-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }
        
        .widget {
            background: white;
            border: 6px solid #cccccc;
            border-radius: 0;
            overflow: hidden;
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;
            width: 100%;
            height: 250px;
        }
        
        .widget:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        
        .widget-content {
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }
        
        .widget-content img {
    width: 100%;
    height: auto;
    max-height: 100%;
    object-fit: contain;
    display: block;
}
        
        .widget-content:not(:has(img)) {
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            font-size: 14px;
            font-weight: 500;
            color: #333;
            padding: 10px;
            word-break: break-word;
            background: #f9f9f9;
        }
        
        .form-container {
            display: none;
            background: white;
            padding: 20px;
            margin-top: 30px;
            width: 100%;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .form-container.active {
            display: block;
        }
        
        .form-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 1px solid #eee;
        }
        
        .form-header h2 {
            font-size: 20px;
            color: #333;
            margin: 0;
            font-family: 'Roboto', 'Arial', sans-serif;
            font-weight: 500;
        }
        
        .close-form {
            background: none;
            border: none;
            font-size: 24px;
            font-weight: bold;
            color: #aaa;
            cursor: pointer;
            padding: 0;
            width: 24px;
            height: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .close-form:hover {
            color: #333;
        }
        
        .form-content label {
            display: block;
            margin: 10px 0 5px;
            font-weight: 500;
            color: #333;
            font-size: 14px;
            font-family: 'Roboto', 'Arial', sans-serif;
        }
        
        .form-content input[type="text"] {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
            margin-bottom: 8px;
            background: #f9f9f9;
            font-family: 'Roboto', 'Arial', sans-serif;
        }
        
        .wysiwyg-toolbar {
            display: flex;
            flex-wrap: wrap;
            gap: 5px;
            padding: 8px;
            background: #f5f5f5;
            border: 1px solid #ddd;
            border-radius: 4px 4px 0 0;
            margin-bottom: 0;
        }
        
        .wysiwyg-btn {
            background: #fff;
            border: 1px solid #ccc;
            padding: 5px 10px;
            cursor: pointer;
            font-size: 13px;
            border-radius: 3px;
            min-width: 32px;
            height: 32px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s ease;
            font-family: 'Roboto', 'Arial', sans-serif;
            font-weight: 500;
        }
        
        .wysiwyg-btn:hover {
            background: #e9ecef;
            border-color: #0079c2;
        }
        
        .separator {
            width: 1px;
            height: 24px;
            background: #ccc;
            margin: 0 5px;
        }
        
        .wysiwyg-editor {
            border: 1px solid #ddd;
            border-top: none;
            border-radius: 0 0 4px 4px;
            padding: 10px;
            min-height: 200px;
            background: #fff;
            font-size: 14px;
            line-height: 1.5;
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
        
        .wysiwyg-editor ul,
        .wysiwyg-editor ol {
            margin: 10px 0 10px 25px;
            padding-left: 0;
        }
        
        .wysiwyg-editor li {
            margin: 5px 0;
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
            padding: 8px 16px;
            border-radius: 4px;
            cursor: pointer;
            font-weight: 500;
            font-size: 14px;
            font-family: 'Roboto', 'Arial', sans-serif;
        }
        
        .btn-save:hover {
            background: #0066a6;
        }
        
        .btn-cancel {
            background: #f5f5f5;
            color: #333;
            border: 1px solid #ccc;
            padding: 8px 16px;
            border-radius: 4px;
            cursor: pointer;
            font-weight: 500;
            font-size: 14px;
            font-family: 'Roboto', 'Arial', sans-serif;
        }
        
        .btn-cancel:hover {
            background: #eaeaea;
        }
        
        .fullscreen-modal {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.9);
            z-index: 10000;
            display: flex;
            justify-content: center;
            align-items: center;
            cursor: pointer;
        }
        
        .fullscreen-modal img {
            max-width: 90%;
            max-height: 90%;
            object-fit: contain;
            border-radius: 8px;
        }
        
        .fullscreen-modal .close-modal-btn {
            position: absolute;
            top: 20px;
            right: 30px;
            font-size: 40px;
            color: white;
            cursor: pointer;
            font-family: Arial, sans-serif;
            background: none;
            border: none;
            z-index: 10001;
            transition: transform 0.2s;
        }
        
        .fullscreen-modal .close-modal-btn:hover {
            transform: scale(1.2);
        }
        
        .hidden-file-input {
            display: none;
        }
        
        /* МОБИЛЬНАЯ АДАПТАЦИЯ */
        @media (max-width: 768px) {
            header {
                height: auto;
                padding: 0;
            }
            
            .header-top {
                padding: 10px;
                position: relative;
                flex-wrap: wrap;
            }
            
            .nav-group {
                gap: 10px;
                flex-direction: row;
                align-items: flex-start;
                width: auto;
            }
            
            .main-menu {
                display: flex !important;
                flex-direction: column;
                list-style: none;
                margin: 0;
                padding: 0;
                gap: 2px;
            }
            
            .main-menu li {
                margin: 0;
                padding: 0;
                line-height: 1;
            }
            
            .main-menu a {
                font-size: 10px;
                font-weight: 400;
                text-decoration: underline;
                color: #fff;
                white-space: nowrap;
                display: block;
                padding: 1px 0;
                background: none !important;
                text-decoration-thickness: 0.5px;
            }
            
            .logo-and-user {
                position: absolute;
                top: 0;
                right: 0;
                margin: 0;
                padding: 0;
                display: flex;
                align-items: flex-start;
                gap: 8px;
            }
            
            .logo {
                height: 50px;
                margin-top: 10px;
                margin-right: 10px;
            }
            
            .hero-text {
                font-size: 24px;
                padding: 10px;
                margin-top: 60px;
                max-width: 100%;
            }
            
            .tabs {
                flex-wrap: nowrap;
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
            }
            
            .post-button {
                padding: 6px 10px;
                font-size: 12px;
                white-space: nowrap;
                margin-left: auto;
            }
            
            .two-columns {
                flex-direction: column;
            }
            
            /* Убираем наезд виджетов на мобильных устройствах */
            .widgets-column {
                margin-top: 0 !important;
            }
            
            .widgets-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 10px;
            }
            
            .wysiwyg-toolbar {
                gap: 3px;
                padding: 6px;
            }
            
            .wysiwyg-btn {
                padding: 4px 8px;
                font-size: 11px;
                min-width: 28px;
                height: 28px;
            }
        }
        
        @media (max-width: 480px) {
            .widgets-grid {
                grid-template-columns: repeat(1, 1fr);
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
            <div class="menu-search"><input type="text" placeholder="Что ищем?" id="searchInput"></div>
            <div class="menu-section"><h3>Филиалы</h3><div class="menu-row"><?php $branches = ['Администрация','Алмазное ЛПУМГ','Бардымское ЛПУМГ','Березниковское ЛПУМГ','Воткинское ЛПУМГ','Горнозаводское ЛПУМГ','Гремячинское ЛПУМГ','Кунгурское ЛПУМГ','Можгинское ЛПУМГ','Очерское ЛПУМГ','Пермское ЛПУМГ','Увинское ЛПУМГ','Чайковское ЛПУМГ','ИТЦ','УАВР-1','УАВР-2','УМТСиК','КСЦ','СКЗ','Управление связи']; foreach($branches as $b) echo '<a href="#" class="menu-item">'.htmlspecialchars($b).'</a>'; ?></div></div>
            <div class="menu-section"><h3>Отделы</h3><div class="menu-row"><?php $departments = ['ПДС','ПОЗКС','ПОЗК','ПОА','ОГС','ОГЭ','ПОМО','Технический отдел','Гр.ЗАГНКС','Отдел охраны труда','ОООСиЗ','Планово-экономический отдел','Финансовый отдел','Отдел налогов','Бухгалтерия','Отдел внутреннего аудита','Отдел управления имуществом','Юридический отдел','ООТиЗ','ОКиТО','Отдел социального развития','ОППЗ','Транспортный отдел','Специальный отдел','ОДО','СИУС','НИЛ','Учебно-производственный центр','СЭЗиС','Маркетинговая служба','Сл.СОиСМИ','СОРСОФ','СОВОФ','САМО','СППБ','ПОЭМГ','ПОЭГРС','ОСИД']; foreach($departments as $d) echo '<a href="#" class="menu-item">'.htmlspecialchars($d).'</a>'; ?></div></div>
            <div class="menu-section"><h3>Организации</h3><div class="menu-row"><?php $orgs = ['ОППО','ППО','СМУС','СОГАЗ','Газпромбанк']; foreach($orgs as $o) echo '<a href="#" class="menu-item">'.htmlspecialchars($o).'</a>'; ?></div></div>
            <div class="menu-section">
                <h3>Управление</h3>
                <div class="menu-row">
                    <a href="widgets_admin.php" class="menu-item">Управление виджетами</a>
                </div>
            </div>
        </div>
    </div>
    
    <div class="content container">
        <?php if (isset($success_message)): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($success_message); ?></div>
        <?php endif; ?>
        <?php if (isset($error_message)): ?>
            <div class="alert alert-error"><?php echo htmlspecialchars($error_message); ?></div>
        <?php endif; ?>
        
        <div class="two-columns">
            <div class="news-column">
                <div class="tabs">
                    <div class="tab-links">
                        <a href="#" class="active">Новости</a>
                        <a href="#">Справочник</a>
                    </div>
                    <button type="button" class="post-button">Разместить новость</button>
                </div>
                
                <div class="tags" id="tagsContainer">
                    <?php
                    $tag_counts = [];
                    foreach ($all_news as $news) {
                        if (!empty($news['tags'])) {
                            $news_tags = explode(',', $news['tags']);
                            foreach ($news_tags as $tag) {
                                $tag = trim($tag);
                                if (!empty($tag)) {
                                    $tag_counts[$tag] = ($tag_counts[$tag] ?? 0) + 1;
                                }
                            }
                        }
                    }
                    
                    arsort($tag_counts);
                    $all_tags_sorted = array_keys($tag_counts);
                    $popular_tags = ['новости', 'мероприятия', 'конкурс', 'спорт', 'культура'];
                    
                    foreach ($popular_tags as $tag) {
                        echo '<a href="#" class="tag filter-tag" data-tag="' . htmlspecialchars($tag) . '">#' . htmlspecialchars($tag) . '</a>';
                    }
                    
                    $displayed = 0;
                    foreach ($all_tags_sorted as $tag) {
                        if (!in_array($tag, $popular_tags) && $displayed < 15) {
                            echo '<a href="#" class="tag filter-tag" data-tag="' . htmlspecialchars($tag) . '">#' . htmlspecialchars($tag) . '</a>';
                            $displayed++;
                        }
                    }
                    ?>
                </div>
                
                <div class="news-list" id="newsList">
                    <?php if (empty($all_news)): ?>
                        <div class="news-item"><p>Новостей пока нет. Будьте первым, кто разместит новость!</p></div>
                    <?php else: ?>
                        <?php foreach ($all_news as $news): ?>
                            <div class="news-item" data-tags="<?php echo htmlspecialchars($news['tags'] ?? ''); ?>">
                                <div class="news-item-header">
                                    <div>
                                        <h3 class="news-title"><?php echo htmlspecialchars($news['title']); ?></h3>
                                        <div class="news-meta">
                                            <span class="news-author"><?php echo htmlspecialchars($news['full_name'] ?? $news['username'] ?? 'Администратор'); ?></span>
                                            <span class="news-date"> • <?php echo date('d.m.Y H:i', strtotime($news['created_at'])); ?></span>
                                        </div>
                                    </div>
                                </div>
                                <?php if (!empty($news['tags'])): ?>
                                    <div class="news-tags">
                                        <?php 
                                        $tags = explode(',', $news['tags']);
                                        foreach ($tags as $tag): 
                                            $tag = trim($tag);
                                            if (!empty($tag)):
                                        ?>
                                            <span class="news-tag">#<?php echo htmlspecialchars($tag); ?></span>
                                        <?php 
                                            endif;
                                        endforeach; 
                                        ?>
                                    </div>
                                <?php endif; ?>
                                <div class="news-content">
                                    <?php echo $news['content']; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="widgets-column">
                <div class="widgets-grid">
                    <?php foreach ($all_widgets as $widget): ?>
                        <div class="widget" data-link="<?php echo htmlspecialchars($widget['link'] ?? ''); ?>" data-content='<?php echo htmlspecialchars($widget['content'], ENT_QUOTES); ?>'>
                            <div class="widget-content">
                                <?php echo $widget['content']; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        
        <!-- Форма добавления новости -->
        <div class="form-container" id="postForm">
            <div class="form-header">
                <h2>Добавить новость</h2>
                <button class="close-form">&times;</button>
            </div>
            
            <form method="POST" action="" class="form-content" id="newsForm" enctype="multipart/form-data">
                <input type="hidden" name="add_news" value="1">
                <input type="hidden" name="content" id="hiddenContent">
                
                <label for="postTitle">Заголовок *</label>
                <input type="text" id="postTitle" name="title" placeholder="Введите заголовок" required>
                
                <label for="postContent">Содержание *</label>
                
                <div class="wysiwyg-toolbar">
                    <button type="button" class="wysiwyg-btn" data-command="bold" title="Жирный"><b>B</b></button>
                    <button type="button" class="wysiwyg-btn" data-command="italic" title="Курсив"><i>I</i></button>
                    <button type="button" class="wysiwyg-btn" data-command="underline" title="Подчёркнутый"><u>U</u></button>
                    <span class="separator"></span>
                    <button type="button" class="wysiwyg-btn" data-command="insertUnorderedList" title="Маркированный список">• </button>
                    <button type="button" class="wysiwyg-btn" data-command="insertOrderedList" title="Нумерованный список">1. </button>
                    <span class="separator"></span>
                    <button type="button" class="wysiwyg-btn" id="uploadImageBtn" title="Загрузить фото с устройства">🖼️</button>
                    <button type="button" class="wysiwyg-btn" data-command="insertTable" title="Вставить таблицу">📊</button>
                    <span class="separator"></span>
                    <button type="button" class="wysiwyg-btn" data-command="createLink" title="Вставить ссылку">🔗</button>
                    <button type="button" class="wysiwyg-btn" data-command="undo" title="Отменить">↩️</button>
                    <button type="button" class="wysiwyg-btn" data-command="redo" title="Повторить">↪️</button>
                </div>
                
                <input type="file" id="imageUploadInput" class="hidden-file-input" accept="image/jpeg,image/png,image/gif,image/webp">
                
                <div id="editor" class="wysiwyg-editor" contenteditable="true"></div>
                
                <label for="postTags">Теги (через запятую)</label>
                <input type="text" id="postTags" name="tags" placeholder="новости, конкурс, мероприятие">
                
                <div class="form-buttons">
                    <button type="submit" class="btn-save">Опубликовать</button>
                    <button type="button" id="cancelBtn" class="btn-cancel">Отмена</button>
                </div>
            </form>
        </div>
    </div>
    
    <script>
        const postButton = document.querySelector('.post-button');
        const newsList = document.getElementById('newsList');
        const postForm = document.getElementById('postForm');
        const closeFormBtn = document.querySelector('.close-form');
        const cancelBtn = document.getElementById('cancelBtn');
        const menuToggleBtn = document.getElementById('menuToggleBtn');
        const fullscreenMenu = document.getElementById('fullscreenMenu');
        const searchInput = document.getElementById('searchInput');
        const editor = document.getElementById('editor');
        const hiddenContent = document.getElementById('hiddenContent');
        const newsForm = document.getElementById('newsForm');
        const imageUploadInput = document.getElementById('imageUploadInput');
        const uploadImageBtn = document.getElementById('uploadImageBtn');
        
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
                loadingMsg.style.cssText = 'background:#f0f0f0; padding:10px; margin:10px 0; border-radius:5px; text-align:center;';
                editor.focus();
                
                const selection = window.getSelection();
                let range;
                if (selection.rangeCount > 0) {
                    range = selection.getRangeAt(0);
                } else {
                    range = document.createRange();
                    range.selectNodeContents(editor);
                    range.collapse(false);
                }
                range.deleteContents();
                range.insertNode(loadingMsg);
                range.collapse(false);
                selection.removeAllRanges();
                selection.addRange(range);
                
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
                        img.style.borderRadius = '8px';
                        img.style.margin = '10px 0';
                        
                        const selection = window.getSelection();
                        let range;
                        if (selection.rangeCount > 0) {
                            range = selection.getRangeAt(0);
                        } else {
                            range = document.createRange();
                            range.selectNodeContents(editor);
                            range.collapse(false);
                        }
                        range.deleteContents();
                        range.insertNode(img);
                        
                        const br = document.createElement('br');
                        range.insertNode(br);
                        
                        range.setStartAfter(br);
                        range.collapse(true);
                        selection.removeAllRanges();
                        selection.addRange(range);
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
        
        function execCommand(command, value = null) {
            document.execCommand(command, false, value);
            editor.focus();
        }
        
        function insertTable() {
            const rows = prompt('Количество строк:', '3');
            const cols = prompt('Количество столбцов:', '3');
            if (rows && cols) {
                let html = '<table border="1" style="border-collapse:collapse; width:100%;">';
                for (let i = 0; i < parseInt(rows); i++) {
                    html += '<tr>';
                    for (let j = 0; j < parseInt(cols); j++) {
                        const tag = i === 0 ? 'th' : 'td';
                        const text = i === 0 ? 'Заголовок' : 'Ячейка';
                        html += `<${tag} style="padding:8px;">${text}</${tag}>`;
                    }
                    html += '</tr>';
                }
                html += '</table><br>';
                execCommand('insertHTML', html);
            }
        }
        
        function insertLink() {
            const url = prompt('Введите URL ссылки:', 'https://');
            if (url) {
                const selectedText = window.getSelection().toString();
                const text = selectedText || prompt('Текст ссылки:', 'Ссылка');
                execCommand('createLink', url);
                if (!selectedText) {
                    const link = editor.querySelector('a:last-of-type');
                    if (link) link.textContent = text;
                }
            }
        }
        
        document.querySelectorAll('.wysiwyg-btn').forEach(btn => {
            if (btn.id === 'uploadImageBtn') return;
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                const cmd = btn.getAttribute('data-command');
                switch(cmd) {
                    case 'bold': execCommand('bold'); break;
                    case 'italic': execCommand('italic'); break;
                    case 'underline': execCommand('underline'); break;
                    case 'insertUnorderedList': execCommand('insertUnorderedList'); break;
                    case 'insertOrderedList': execCommand('insertOrderedList'); break;
                    case 'insertTable': insertTable(); break;
                    case 'createLink': insertLink(); break;
                    case 'undo': execCommand('undo'); break;
                    case 'redo': execCommand('redo'); break;
                }
            });
        });
        
        if (newsForm) {
            newsForm.addEventListener('submit', function(e) {
                hiddenContent.value = editor.innerHTML;
                if (!editor.innerText.trim() && !editor.innerHTML.trim()) {
                    e.preventDefault();
                    alert('Пожалуйста, введите содержание новости');
                }
            });
        }
        
        function openFullscreenImage(imageUrl) {
            const modal = document.createElement('div');
            modal.className = 'fullscreen-modal';
            
            const closeBtn = document.createElement('div');
            closeBtn.className = 'close-modal-btn';
            closeBtn.innerHTML = '✕';
            closeBtn.onclick = function() {
                modal.remove();
            };
            
            const img = document.createElement('img');
            img.src = imageUrl;
            
            modal.appendChild(closeBtn);
            modal.appendChild(img);
            document.body.appendChild(modal);
            
            modal.addEventListener('click', function(e) {
                if (e.target === modal) {
                    modal.remove();
                }
            });
            
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape' && document.body.contains(modal)) {
                    modal.remove();
                }
            });
        }
        
        document.querySelectorAll('.widget').forEach(widget => {
            widget.addEventListener('click', function(e) {
                if (e.target.tagName === 'A') return;
                
                const link = this.getAttribute('data-link');
                const content = this.getAttribute('data-content');
                
                if (link && link.trim() !== '' && link !== '#') {
                    window.open(link, '_blank');
                } else if (content && content.includes('<img')) {
                    const tempDiv = document.createElement('div');
                    tempDiv.innerHTML = content;
                    const img = tempDiv.querySelector('img');
                    if (img && img.src) {
                        openFullscreenImage(img.src);
                    }
                }
            });
        });
        
        function toggleFullscreenMenu() {
            fullscreenMenu.classList.toggle('active');
            menuToggleBtn.classList.toggle('active');
            updateBodyOverflow();
        }
        
        function updateBodyOverflow() {
            const isMenuActive = fullscreenMenu.classList.contains('active');
            const isFormActive = postForm.classList.contains('active');
            if (isMenuActive) document.body.style.overflow = 'hidden';
            else if (isFormActive) document.body.style.overflow = 'auto';
            else document.body.style.overflow = '';
        }
        
        function toggleForm() {
            const isFormActive = postForm.classList.contains('active');
            const newsColumn = document.querySelector('.news-column');
            const widgetsColumn = document.querySelector('.widgets-column');
            
            if (isFormActive) {
                postForm.classList.remove('active');
                postButton.textContent = 'Разместить новость';
                document.getElementById('postTitle').value = '';
                document.getElementById('postTags').value = '';
                editor.innerHTML = '';
                if (newsColumn) newsColumn.style.display = 'block';
                if (widgetsColumn) widgetsColumn.style.display = 'block';
            } else {
                if (fullscreenMenu.classList.contains('active')) {
                    fullscreenMenu.classList.remove('active');
                    menuToggleBtn.classList.remove('active');
                }
                postForm.classList.add('active');
                postButton.textContent = 'Закрыть форму';
                postForm.scrollIntoView({ behavior: 'smooth', block: 'start' });
                if (newsColumn) newsColumn.style.display = 'none';
                if (widgetsColumn) widgetsColumn.style.display = 'none';
                setTimeout(function() {
                    const titleInput = document.getElementById('postTitle');
                    if (titleInput) titleInput.focus();
                }, 300);
            }
            updateBodyOverflow();
        }
        
        if (menuToggleBtn) {
            menuToggleBtn.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                toggleFullscreenMenu();
            });
        }
        
        if (postButton) {
            postButton.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                toggleForm();
            });
        }
        
        if (closeFormBtn) {
            closeFormBtn.addEventListener('click', function(e) {
                e.preventDefault();
                toggleForm();
            });
        }
        
        if (cancelBtn) {
            cancelBtn.addEventListener('click', function(e) {
                e.preventDefault();
                toggleForm();
            });
        }
        
        document.querySelectorAll('.filter-tag').forEach(tag => {
            tag.addEventListener('click', function(e) {
                e.preventDefault();
                const selectedTag = this.getAttribute('data-tag').toLowerCase();
                document.querySelectorAll('.filter-tag').forEach(t => {
                    t.style.backgroundColor = '';
                    t.style.color = '#0079c2';
                });
                this.style.backgroundColor = '#0079c2';
                this.style.color = 'white';
                const newsItems = document.querySelectorAll('.news-item');
                let visibleCount = 0;
                newsItems.forEach(item => {
                    const itemTags = item.getAttribute('data-tags') || '';
                    const tagsArray = itemTags.toLowerCase().split(',').map(t => t.trim());
                    if (itemTags === '' || tagsArray.includes(selectedTag)) {
                        item.style.display = 'block';
                        visibleCount++;
                    } else {
                        item.style.display = 'none';
                    }
                });
                const existingNoResults = document.querySelector('.no-results-message');
                if (existingNoResults) existingNoResults.remove();
                if (visibleCount === 0) {
                    const noResults = document.createElement('div');
                    noResults.className = 'news-item no-results-message';
                    noResults.innerHTML = '<p>Новостей с таким тегом не найдено.</p>';
                    newsList.appendChild(noResults);
                }
            });
            tag.addEventListener('dblclick', function(e) {
                e.preventDefault();
                document.querySelectorAll('.filter-tag').forEach(t => {
                    t.style.backgroundColor = '';
                    t.style.color = '#0079c2';
                });
                document.querySelectorAll('.news-item').forEach(item => {
                    item.style.display = 'block';
                });
                const existingNoResults = document.querySelector('.no-results-message');
                if (existingNoResults) existingNoResults.remove();
            });
        });
        
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                if (fullscreenMenu && fullscreenMenu.classList.contains('active')) {
                    fullscreenMenu.classList.remove('active');
                    if (menuToggleBtn) menuToggleBtn.classList.remove('active');
                    updateBodyOverflow();
                } else if (postForm && postForm.classList.contains('active')) {
                    toggleForm();
                }
            }
        });
        
        const tagsInput = document.getElementById('postTags');
        if (tagsInput) {
            tagsInput.addEventListener('input', function(e) {
                this.value = this.value.replace(/\s+/g, ' ');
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
        
        setTimeout(function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                alert.style.transition = 'opacity 0.5s';
                alert.style.opacity = '0';
                setTimeout(() => {
                    if (alert.parentNode) alert.remove();
                }, 500);
            });
        }, 5000);
    </script>
</body>
</html>