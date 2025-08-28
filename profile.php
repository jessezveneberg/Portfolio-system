<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit();
}

include('db.php');

$user = $_SESSION['user'];
$stmt = $pdo->prepare("SELECT * FROM teachers WHERE user_id = ?");
$stmt->execute([$user['id']]);
$teacher = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
 
    $name = $_POST['name'];
    $email = $_POST['email'];
    $bio = $_POST['bio'];

    if (isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {
        $photo = $_FILES['photo'];
        $photoName = time() . "_" . basename($photo['name']);
        $targetDir = "../uploads/";
        $targetFile = $targetDir . $photoName;
    
         if (move_uploaded_file($photo['tmp_name'], $targetFile)) {
            echo "Фото завантажено успішно.";
        } else {
            echo "Помилка при завантаженні фото.";
        }
    }
  else {
         $stmt = $pdo->prepare("UPDATE teachers SET name = ?, email = ?, bio = ? WHERE user_id = ?");
        $stmt->execute([$name, $email, $bio, $user['id']]);
    }

     header('Location: profile.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Профіль</title>
    <link rel="stylesheet" href="style.css">
    <style>
     </style>
</head>
<body>
    <div class="container">
        <h2>Профіль користувача</h2>
        <form method="POST" action="profile.php" enctype="multipart/form-data">
            <label for="name">Ім'я:</label>
            <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($teacher['name']); ?>" required>
            
            <label for="email">Електронна пошта:</label>
            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($teacher['email']); ?>" required>
            
            <label for="bio">Біографія:</label>
            <textarea id="bio" name="bio" required><?php echo htmlspecialchars($teacher['bio']); ?></textarea>

            <label for="photo">Фото:</label>
            <input type="file" id="photo" name="photo">

            <button type="submit">Оновити профіль</button>
        </form>

        <h3>Ваш профіль</h3>
        <p>Ім'я: <?php echo htmlspecialchars($teacher['name']); ?></p>
        <p>Електронна пошта: <?php echo htmlspecialchars($teacher['email']); ?></p>
        <p>Фото: <img src="../uploads/<?php echo htmlspecialchars($teacher['photo']); ?>" alt="Фото"></p>
        <div class="bio">
            <p>Біографія: <?php echo nl2br(htmlspecialchars($teacher['bio'])); ?></p>
        </div>
        <p><a href="portfolio.php" class="portfolio-btn">Перейти до портфоліо вчителів</a></p>

        <a href="logout.php" class="logout-btn">Вийти</a>
    </div>
</body>
</html>
