<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Форма регистрации на курс</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            line-height: 1.6;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 5px;
            background-color: #f9f9f9;
        }
        h1, h2 {
            color: #333;
        }
        .form-group {
            margin-bottom: 15px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        input[type="text"],
        input[type="email"],
        input[type="date"],
        select,
        textarea {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
        }
        select[multiple] {
            height: 150px;
        }
        textarea {
            height: 100px;
            resize: vertical;
        }
        .checkbox-group {
            margin: 10px 0;
        }
        .checkbox-group label {
            display: inline-block;
            font-weight: normal;
            margin-left: 5px;
        }
        .buttons {
            margin-top: 20px;
        }
        input[type="submit"],
        input[type="reset"] {
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            margin-right: 10px;
        }
        input[type="submit"] {
            background-color: #4CAF50;
            color: white;
        }
        input[type="reset"] {
            background-color: #f44336;
            color: white;
        }
        .result {
            margin-top: 30px;
            padding: 15px;
            border: 1px solid #4CAF50;
            border-radius: 4px;
            background-color: #e8f5e9;
        }
        .course-list {
            list-style-type: none;
            padding-left: 0;
        }
        .course-list li {
            background-color: #e1f5fe;
            margin: 5px 0;
            padding: 5px 10px;
            border-radius: 3px;
            display: inline-block;
            margin-right: 5px;
        }
        .help-text {
            font-size: 12px;
            color: #666;
            margin-top: 5px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Форма регистрации на курс</h1>
        
        <?php
        function clstr($data) {
            return trim(strip_tags($data));
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $first_name = isset($_POST['first_name']) ? clstr($_POST['first_name']) : '';
            $last_name = isset($_POST['last_name']) ? clstr($_POST['last_name']) : '';
            $email = isset($_POST['email']) ? clstr($_POST['email']) : '';
            $birth_date = isset($_POST['birth_date']) ? clstr($_POST['birth_date']) : '';
            
            $courses = isset($_POST['courses']) ? $_POST['courses'] : [];
            if (is_array($courses)) {
                $courses = array_map('clstr', $courses);
                $courses = array_filter($courses);
            } else {
                $courses = [];
            }
            
            $comments = isset($_POST['comments']) ? clstr($_POST['comments']) : '';
            $notifications = isset($_POST['notifications']) ? true : false;
            
            $all_filled = !empty($first_name) && !empty($last_name) && !empty($email) && !empty($courses);
            
            if ($all_filled) {
                echo '<div class="result">';
                echo '<h2>Результат обработки формы</h2>';
                echo "<p>Здравствуйте, <strong>$first_name $last_name</strong>!</p>";
                
                if (!empty($courses)) {
                    echo "<p>Вы выбрали для изучения следующие курсы:</p>";
                    echo "<ul class='course-list'>";
                    foreach ($courses as $course) {
                        echo "<li><strong>$course</strong></li>";
                    }
                    echo "</ul>";
                    echo "<p>Всего выбрано курсов: <strong>" . count($courses) . "</strong></p>";
                }
                
                if (!empty($comments)) {
                    echo "<p>Ваши комментарии: <em>\"$comments\"</em> учтены.</p>";
                } else {
                    echo "<p>Вы не оставили комментариев.</p>";
                }
                
                if ($notifications) {
                    echo "<p>Уведомления будут отправлены на почту: <strong>$email</strong>.</p>";
                } else {
                    echo "<p>Уведомления отправляться не будут.</p>";
                }
                
                if (!empty($birth_date)) {
                    echo "<p>Дата рождения: $birth_date</p>";
                }
                echo '</div>';
            } else {
                echo '<div style="color: red; padding: 10px; background-color: #ffe6e6; border: 1px solid red; margin: 10px 0;">';
                echo 'Пожалуйста, заполните все обязательные поля (Имя, Фамилия, Почта) и выберите хотя бы один курс.';
                echo '</div>';
            }
        }
        ?>
        
        <form method="POST" action="">
            <h2>Личные данные</h2>
            
            <div class="form-group">
                <label for="first_name">Имя*:</label>
                <input type="text" id="first_name" name="first_name" required 
                       value="<?php echo isset($_POST['first_name']) ? htmlspecialchars($_POST['first_name']) : ''; ?>">
            </div>
            
            <div class="form-group">
                <label for="last_name">Фамилия*:</label>
                <input type="text" id="last_name" name="last_name" required
                       value="<?php echo isset($_POST['last_name']) ? htmlspecialchars($_POST['last_name']) : ''; ?>">
            </div>
            
            <div class="form-group">
                <label for="email">Почта*:</label>
                <input type="email" id="email" name="email" required
                       value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
            </div>
            
            <div class="form-group">
                <label for="birth_date">Дата рождения:</label>
                <input type="date" id="birth_date" name="birth_date"
                       value="<?php echo isset($_POST['birth_date']) ? htmlspecialchars($_POST['birth_date']) : ''; ?>">
            </div>
            
            <h2>Регистрация на курс</h2>
            
            <div class="form-group">
                <label for="courses">Выберите курсы* (удерживайте Ctrl для выбора нескольких):</label>
                <select id="courses" name="courses[]" multiple required>
                    <option value="Веб-разработка" <?php echo (isset($_POST['courses']) && in_array('Веб-разработка', $_POST['courses'])) ? 'selected' : ''; ?>>Веб-разработка</option>
                    <option value="PHP программирование" <?php echo (isset($_POST['courses']) && in_array('PHP программирование', $_POST['courses'])) ? 'selected' : ''; ?>>PHP программирование</option>
                    <option value="JavaScript" <?php echo (isset($_POST['courses']) && in_array('JavaScript', $_POST['courses'])) ? 'selected' : ''; ?>>JavaScript</option>
                    <option value="Базы данных" <?php echo (isset($_POST['courses']) && in_array('Базы данных', $_POST['courses'])) ? 'selected' : ''; ?>>Базы данных</option>
                    <option value="Python" <?php echo (isset($_POST['courses']) && in_array('Python', $_POST['courses'])) ? 'selected' : ''; ?>>Python</option>
                    <option value="Java" <?php echo (isset($_POST['courses']) && in_array('Java', $_POST['courses'])) ? 'selected' : ''; ?>>Java</option>
                    <option value="C++" <?php echo (isset($_POST['courses']) && in_array('C++', $_POST['courses'])) ? 'selected' : ''; ?>>C++</option>
                    <option value="Дизайн" <?php echo (isset($_POST['courses']) && in_array('Дизайн', $_POST['courses'])) ? 'selected' : ''; ?>>Дизайн</option>
                </select>
                <div class="help-text">Для выбора нескольких курсов: Windows - удерживайте Ctrl, Mac - удерживайте Command</div>
            </div>
            
            <div class="form-group">
                <label for="comments">Оставьте ваши комментарии:</label>
                <textarea id="comments" name="comments"><?php echo isset($_POST['comments']) ? htmlspecialchars($_POST['comments']) : ''; ?></textarea>
            </div>
            
            <div class="checkbox-group">
                <input type="checkbox" id="notifications" name="notifications" value="1" 
                       <?php echo (isset($_POST['notifications']) && $_POST['notifications'] == '1') ? 'checked' : ''; ?>>
                <label for="notifications">Отправить уведомление на почту</label>
            </div>
            
            <div class="buttons">
                <input type="submit" value="Отправить">
                <input type="reset" value="Очистить">
            </div>
        </form>
    </div>
</body>
</html>