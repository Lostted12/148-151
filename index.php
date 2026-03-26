<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Файловый обмен | Лабораторная 15</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>Файловый обмен</h1>
            <p class="subtitle">Лабораторная работа №15</p>
        </header>

        <form method="post" action="process.php" enctype="multipart/form-data" class="data-form">
            <div class="form-group">
                <label for="username">Имя пользователя</label>
                <input type="text" id="username" name="username" required 
                       placeholder="Введите имя" autocomplete="off">
            </div>

            <div class="form-group">
                <label for="email">Электронная почта</label>
                <input type="email" id="email" name="email" required 
                       placeholder="example@mail.com" autocomplete="off">
            </div>

            <div class="form-group">
                <label for="phone">Телефон</label>
                <input type="tel" id="phone" name="phone" required 
                       placeholder="+7 (999) 000-00-00" autocomplete="off">
            </div>

            <div class="form-group">
                <label for="description">Описание</label>
                <textarea id="description" name="description" rows="4" required 
                          placeholder="Введите описание..."></textarea>
            </div>

            <div class="form-group">
                <label for="file">Файл для загрузки</label>
                <div class="file-input-wrapper">
                    <input type="file" id="file" name="file" required>
                    <span class="file-placeholder">Выберите файл...</span>
                </div>
                <small class="hint">Максимальный размер: 5 МБ</small>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Отправить данные</button>
                <button type="reset" class="btn btn-secondary">Очистить форму</button>
            </div>
        </form>

        <footer>
            <p>Организация файлового ввода-вывода данных</p>
        </footer>
    </div>

    <script>
        // Отображение имени выбранного файла
        document.getElementById('file').addEventListener('change', function(e) {
            const fileName = e.target.files[0]?.name || 'Выберите файл...';
            document.querySelector('.file-placeholder').textContent = fileName;
        });
    </script>
</body>
</html>