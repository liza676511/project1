<?php

$upload_dir = 'uploads/';
if (!file_exists($upload_dir)) {
    mkdir($upload_dir, 0777, true);
}

$response = ['success' => false, 'url' => '', 'error' => ''];

if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
    $file = $_FILES['image'];
    $file_ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $allowed_types = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

    if (in_array($file_ext, $allowed_types)) {
        $file_name = time() . '_' . rand(1000, 9999) . '.' . $file_ext;
        $file_path = $upload_dir . $file_name;

        if (move_uploaded_file($file['tmp_name'], $file_path)) {
            $response['success'] = true;
            $response['url'] = $file_path;
        } else {
            $response['error'] = 'Не удалось сохранить файл';
        }
    } else {
        $response['error'] = 'Неподдерживаемый тип файла';
    }
} else {
    $response['error'] = 'Файл не загружен';
}

header('Content-Type: application/json');
echo json_encode($response);
?>