<?php
/* in.php — Главная страница приложения */

require_once __DIR__ . '/YandexDisk.php';

$diskService = new YandexDiskService();
$files = [];
$errorMessage = '';
$successMessage = '';

// Обработка действий
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        if (isset($_POST['action'])) {
            switch ($_POST['action']) {
                case 'upload':
                    // Загрузка
                    if (!isset($_FILES['file_to_upload'])
                        || $_FILES['file_to_upload']['error'] !== UPLOAD_ERR_OK
                    ) {
                        throw new Exception('Не выбран файл.');
                    }

                    $localPath = $_FILES['file_to_upload']['tmp_name'];
                    $diskPath = '/' . basename($_FILES['file_to_upload']['name']);

                    if ($diskService->uploadFile($localPath, $diskPath)) {
                        $successMessage = 'Файл успешно загружен!';
                    } else {
                        $errorMessage = 'Ошибка загрузки.';
                    }
                    break;

                case 'delete':
                    // Удаление
                    $filePath = $_POST['file_path'] ?? '';

                    if ($filePath === '') {
                        throw new Exception('Не указан файл.');
                    }

                    if ($diskService->deleteFile($filePath)) {
                        $successMessage = 'Файл удален!';
                    } else {
                        $errorMessage = 'Ошибка удаления.';
                    }
                    break;
            }
        }
    } catch (Throwable $e) {
        $errorMessage = $e->getMessage();
    }
}

// Получаем список файлов
try {
    $files = $diskService->getFiles();
} catch (Throwable $e) {
    $errorMessage = 'Не удалось получить список файлов: ' . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Яндекс.Диск CRUD</title>
    <style>
        body { font-family: sans-serif; margin: 20px; background-color: pink; }
        .container { max-width: 900px; margin: auto; }
        .file-list, .upload-form { margin-bottom: 20px; padding: 15px; border: 1px solid #ccc; border-radius: 5px; }
        .file-list ul { list-style: none; padding: 0; }
        .file-list li { margin-bottom: 10px; display: flex; justify-content: space-between; align-items: center; }
        .file-list li span { margin-right: 10px; }
        .error { color: red; font-weight: bold; margin-bottom: 15px; }
        .success { color: green; font-weight: bold; margin-bottom: 15px; }
        input[type="file"], input[type="text"], button { padding: 10px; margin-right: 5px; border: 1px solid #ccc; border-radius: 3px; }
        button { background-color: #4CAF50; color: white; cursor: pointer; }
        button.delete-btn { background-color: #f44336; }
        button:hover { opacity: 0.9; }
        .file-item { flex-grow: 1; }
        .file-actions form { display: inline; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Работа с Яндекс.Диском</h1>

        <?php if (!empty($errorMessage)): ?>
            <div class="error"><?= htmlspecialchars($errorMessage) ?></div>
        <?php endif; ?>

        <?php if (!empty($successMessage)): ?>
            <div class="success"><?= htmlspecialchars($successMessage) ?></div>
        <?php endif; ?>

        <!-- Форма загрузки файла (Create) -->
        <div class="upload-form">
            <h2>Загрузить файл</h2>
            <form action="in.php" method="post" enctype="multipart/form-data">
                <input type="hidden" name="action" value="upload">
                <input type="file" name="file_to_upload" required>
                <button type="submit">Загрузить</button>
            </form>
        </div>

        <!-- Список файлов (Read) -->
        <div class="file-list">
            <h2>Файлы на Яндекс.Диске</h2>
            <?php if (!empty($files['items'])): ?>
                <ul>
                    <?php foreach ($files['items'] as $item): ?>
                        <li>
                            <span class="file-item">
                                <?= htmlspecialchars($item['name']) ?>
                                <?php if ($item['type'] === 'dir'): ?> (Папка) <?php endif; ?>
                            </span>
                            <div class="file-actions">
                                <!-- Форма удаления файла (Delete) -->
                                <form action="in.php" method="post" style="display: inline;">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="file_path" value="<?= htmlspecialchars($item['path']) ?>">
                                    <button type="submit" class="delete-btn">Удалить</button>
                                </form>
                            </div>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <p>На Яндекс.Диске пока нет файлов.</p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>