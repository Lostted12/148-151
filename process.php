<?php
/**
 * Лабораторная работа №15
 * Организация файлового ввода-вывода данных
 */

// Класс для работы с формой и файлами
class Form
{
    // Свойства класса (имена полей формы)
    public string $username;
    public string $email;
    public string $phone;
    public string $description;
    public array $file;
    
    private string $uploadDir = 'uploads/';
    private string $savedFilePath = '';
    
    /**
     * Конструктор — инициализация свойств из POST
     */
    public function __construct()
    {
        $this->username = $_POST['username'] ?? '';
        $this->email = $_POST['email'] ?? '';
        $this->phone = $_POST['phone'] ?? '';
        $this->description = $_POST['description'] ?? '';
        $this->file = $_FILES['file'] ?? [];
    }
    
    /**
     * Валидация данных формы
     */
    public function validate(): array
    {
        $errors = [];
        
        if (empty($this->username)) {
            $errors[] = 'Имя пользователя не указано';
        }
        
        if (empty($this->email) || !filter_var($this->email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Некорректный email';
        }
        
        if (empty($this->phone)) {
            $errors[] = 'Телефон не указан';
        }
        
        if (empty($this->description)) {
            $errors[] = 'Описание не указано';
        }
        
        if (empty($this->file['name'])) {
            $errors[] = 'Файл не выбран';
        } else {
            // Проверка размера файла (5 МБ)
            if ($this->file['size'] > 5 * 1024 * 1024) {
                $errors[] = 'Размер файла превышает 5 МБ';
            }
        }
        
        return $errors;
    }
    
    /**
     * Сохранение файла на сервер
     * @return bool Успешность сохранения
     */
    public function SaveFile(): bool
    {
        // Создаем директорию если не существует
        if (!file_exists($this->uploadDir)) {
            mkdir($this->uploadDir, 0755, true);
        }
        
        // Генерируем уникальное имя файла
        $extension = pathinfo($this->file['name'], PATHINFO_EXTENSION);
        $filename = uniqid() . '_' . time() . '.' . $extension;
        $targetPath = $this->uploadDir . $filename;
        
        // Перемещаем файл
        if (move_uploaded_file($this->file['tmp_name'], $targetPath)) {
            $this->savedFilePath = $targetPath;
            return true;
        }
        
        return false;
    }
    
    /**
     * Удаление файла с сервера
     * @return bool Успешность удаления
     */
    public function DeleteFile(): bool
    {
        if (!empty($this->savedFilePath) && file_exists($this->savedFilePath)) {
            return unlink($this->savedFilePath);
        }
        
        return false;
    }
    
    /**
     * Получение информации о сохранённом файле
     */
    public function getFileInfo(): array
    {
        return [
            'path' => $this->savedFilePath,
            'name' => basename($this->savedFilePath),
            'size' => file_exists($this->savedFilePath) ? filesize($this->savedFilePath) : 0
        ];
    }
    
    /**
     * Сохранение данных в текстовый файл (лог)
     */
    public function saveToLog(): bool
    {
        $logFile = 'uploads/log.txt';
        $logData = sprintf(
            "[%s] Пользователь: %s | Email: %s | Телефон: %s | Файл: %s\n",
            date('Y-m-d H:i:s'),
            $this->username,
            $this->email,
            $this->phone,
            basename($this->savedFilePath)
        );
        
        return file_put_contents($logFile, $logData, FILE_APPEND | LOCK_EX) !== false;
    }
}

// ============================================================================
// ОСНОВНАЯ ЛОГИКА
// ============================================================================

// Создаем экземпляр класса Form с данными из POST
$form = new Form();

// Обрабатываем форму только при POST-запросе
$isPost = $_SERVER['REQUEST_METHOD'] === 'POST';
$errors = [];
$success = false;
$fileDeleted = false;

if ($isPost) {
    // Валидация
    $errors = $form->validate();
    
    if (empty($errors)) {
        // Сохранение файла
        if ($form->SaveFile()) {
            $success = true;
            
            // Сохранение лога
            $form->saveToLog();
            
            // Демонстрация удаления файла (по запросу)
            if (isset($_POST['delete_after'])) {
                $fileDeleted = $form->DeleteFile();
            }
        } else {
            $errors[] = 'Ошибка при сохранении файла';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Результат обработки | Лабораторная 15</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>Результат обработки</h1>
            <p class="subtitle">Лабораторная работа №15</p>
        </header>

        <?php if ($isPost): ?>
            
            <?php if (!empty($errors)): ?>
                <div class="alert alert-error">
                    <h2>Ошибки</h2>
                    <ul>
                        <?php foreach ($errors as $error): ?>
                            <li><?= htmlspecialchars($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <a href="index.php" class="btn btn-secondary">Вернуться к форме</a>
                </div>
            <?php elseif ($success): ?>
                <div class="alert alert-success">
                    <h2>Данные успешно обработаны</h2>
                    
                    <div class="data-block">
                        <h3>Полученные данные</h3>
                        <table class="data-table">
                            <tr>
                                <th>Имя пользователя</th>
                                <td><?= htmlspecialchars($form->username) ?></td>
                            </tr>
                            <tr>
                                <th>Электронная почта</th>
                                <td><?= htmlspecialchars($form->email) ?></td>
                            </tr>
                            <tr>
                                <th>Телефон</th>
                                <td><?= htmlspecialchars($form->phone) ?></td>
                            </tr>
                            <tr>
                                <th>Описание</th>
                                <td><?= nl2br(htmlspecialchars($form->description)) ?></td>
                            </tr>
                        </table>
                    </div>
                    
                    <div class="data-block">
                        <h3>Информация о файле</h3>
                        <?php 
                        $fileInfo = $form->getFileInfo();
                        $sizeKB = round($fileInfo['size'] / 1024, 2);
                        ?>
                        <table class="data-table">
                            <tr>
                                <th>Имя файла</th>
                                <td><?= htmlspecialchars($fileInfo['name']) ?></td>
                            </tr>
                            <tr>
                                <th>Путь</th>
                                <td><?= htmlspecialchars($fileInfo['path']) ?></td>
                            </tr>
                            <tr>
                                <th>Размер</th>
                                <td><?= $sizeKB ?> КБ</td>
                            </tr>
                            <tr>
                                <th>Статус</th>
                                <td>
                                    <?php if ($fileDeleted): ?>
                                        <span class="status deleted">Файл удалён</span>
                                    <?php else: ?>
                                        <span class="status saved">Файл сохранён</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        </table>
                    </div>
                    
                    <div class="form-actions">
                        <a href="index.php" class="btn btn-primary">Новая запись</a>
                        <?php if (!$fileDeleted && file_exists($fileInfo['path'])): ?>
                            <form method="post" action="process.php" style="display:inline;">
                                <input type="hidden" name="delete_after" value="1">
                                <input type="hidden" name="username" value="<?= htmlspecialchars($form->username) ?>">
                                <input type="hidden" name="email" value="<?= htmlspecialchars($form->email) ?>">
                                <input type="hidden" name="phone" value="<?= htmlspecialchars($form->phone) ?>">
                                <input type="hidden" name="description" value="<?= htmlspecialchars($form->description) ?>">
                                <button type="submit" class="btn btn-danger">Удалить файл</button>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endif; ?>
            
        <?php else: ?>
            <div class="alert alert-info">
                <p>Прямой доступ к файлу запрещён. Пожалуйста, заполните форму.</p>
                <a href="index.php" class="btn btn-primary">Перейти к форме</a>
            </div>
        <?php endif; ?>

        <footer>
            <p>Организация файлового ввода-вывода данных</p>
        </footer>
    </div>
</body>
</html>