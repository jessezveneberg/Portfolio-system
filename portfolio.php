<?php
include('db.php');

 
$stmt = $pdo->prepare("SELECT * FROM teachers");
$stmt->execute();
$teachers = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Портфоліо вчителів</title>
    
    <style>
   
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}

table, th, td {
    border: 1px solid #ddd;
}

th, td {
    padding: 10px;
    text-align: center;
}

th {
    background-color: #f4f4f4;
    color: #333;
}

td img {
    border-radius: 50%;
}

.container {
    background-color: #fff;
    padding: 30px;
    border-radius: 8px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    width: 100%;
    max-width: 1000px;
    margin: 0 auto;
    text-align: center;
}

h2 {
    font-size: 26px;
    color: #333;
    margin-bottom: 20px;
}

p {
    font-size: 18px;
    color: #555;
    margin-top: 20px;
}
</style>
</head>
<body>
    <div class="container">
        <h2>Портфоліо вчителів</h2>

        <?php if (count($teachers) > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>Ім'я</th>
                        <th>Фото</th>
                        <th>Електронна пошта</th>
                        <th>Біографія</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($teachers as $teacher): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($teacher['name']); ?></td>
                            <td><img src="../uploads/<?php echo htmlspecialchars($teacher['photo']); ?>" alt="Фото" style="width: 80px; height: 80px; border-radius: 50%;"></td>
                            <td><?php echo htmlspecialchars($teacher['email']); ?></td>
                            <td><?php echo nl2br(htmlspecialchars($teacher['bio'])); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>Немає інформації про вчителів.</p>
        <?php endif; ?>
    </div>
</body>
</html>
