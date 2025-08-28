<?php
include('db.php');
include('functions.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
     if (empty($_POST['username']) || empty($_POST['password']) || empty($_POST['role']) || empty($_FILES['photo']['name'])) {
        $error_message = "Всі поля обов'язкові до заповнення!";
    } else {
        $username = $_POST['username'];
        $password = $_POST['password'];
        $role = $_POST['role'];

         if (strlen($password) < 6) {
            $error_message = "Пароль повинен бути не менше 6 символів!";
        } else {
             $photo = $_FILES['photo'];
            $photoName = time() . "_" . basename($photo['name']);
            $targetDir = $_SERVER['DOCUMENT_ROOT'] . '/uploads/';
            $targetFile = $targetDir . $photoName;

             if (move_uploaded_file($photo['tmp_name'], $targetFile)) {
                 $userId = registerUser($username, $password, $role, $photoName);

                 $stmt = $pdo->prepare("INSERT INTO `teachers` (`user_id`, `name`, `email`, `photo`, `bio`) VALUES (?, ?, ?, ?, ?)");
                $stmt->execute([$userId, $username, $_POST['email'], $photoName, $_POST['bio']]);

                 header('Location: login.php');
                exit();
            } else {
                $error_message = "Помилка при завантаженні фото.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Реєстрація</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Реєстрація</h2>

        <?php if (isset($error_message)): ?>
            <div class="error-message"><?php echo $error_message; ?></div>
        <?php endif; ?>

        <form method="POST" action="register.php" enctype="multipart/form-data">
            <label for="username">Ім'я користувача:</label>
            <input type="text" id="username" name="username" required>
            
            <label for="password">Пароль:</label>
            <input type="password" id="password" name="password" required>
            
            <label for="role">Роль:</label>
            <select name="role" required>
                <option value="director">Директор</option>
                <option value="deputy_director">Заступник директора</option>
                <option value="teacher">Вчитель</option>
            </select>
            
            <label for="email">Електронна пошта:</label>
            <input type="email" id="email" name="email" required>
            
            <label for="bio">Біографія:</label>
            <textarea id="bio" name="bio" required></textarea>

            <label for="photo">Фото:</label>
            <input type="file" id="photo" name="photo" required>
            
            <button type="submit">Зареєструватися</button>
        </form>

        <p>Вже є акаунт? <a href="login.php">Увійти</a></p>
    </div>
</body>
</html>
