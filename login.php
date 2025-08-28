<?php
include('db.php');
include('functions.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    $user = authenticateUser($username, $password);
    if ($user) {
        session_start();
        $_SESSION['user'] = $user;
        header('Location: profile.php');
        exit();
    } else {
        $error_message = "Невірне ім'я користувача або пароль!";
    }
}
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Вхід</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Вхід</h2>
        <form method="POST" action="login.php">
            <label for="username">Ім'я користувача:</label>
            <input type="text" id="username" name="username" required>
            
            <label for="password">Пароль:</label>
            <input type="password" id="password" name="password" required>
            
            <?php if (isset($error_message)): ?>
                <p class="error-message"><?php echo $error_message; ?></p>
            <?php endif; ?>
            
            <button type="submit">Увійти</button>
        </form>
        <p>Немає акаунта? <a href="register.php">Створити</a></p>

    </div>
</body>
</html>
