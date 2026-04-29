<?php
session_start();
if (!isset($_SESSION['admin'])) { header("Location: admin_login.php"); exit; }
include 'db.php';

if (isset($_GET['del'])) {
    $id = (int)$_GET['del'];
    mysqli_query($conn, "DELETE FROM products WHERE id=$id");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add'])) {
    $n = mysqli_real_escape_string($conn, $_POST['n']);
    $p = $_POST['p'];
    $c = mysqli_real_escape_string($conn, $_POST['c']);
    $i = mysqli_real_escape_string($conn, $_POST['i']);
    mysqli_query($conn, "INSERT INTO products (name, price, category, img) VALUES ('$n', '$p', '$c', '$i')");
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Адмін-панель</title>
    <style>
        body { font-family: sans-serif; margin: 20px; background: #eee; }
        .box { background: #fff; padding: 20px; border-radius: 10px; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 10px; border-bottom: 1px solid #ddd; text-align: left; }
        input { padding: 8px; margin-bottom: 10px; width: 200px; }
    </style>
</head>
<body>
    <h1>Керування товарами PetStore</h1>
    <a href="logout.php">Вийти (<?=$_SESSION['admin']?>)</a> | <a href="index.php">На головну</a>

    <div class="box">
        <h3>Додати товар</h3>
        <form method="POST">
            <input type="text" name="n" placeholder="Назва" required>
            <input type="number" step="0.01" name="p" placeholder="Ціна" required>
            <input type="text" name="c" placeholder="Категорія" required>
            <input type="text" name="i" placeholder="URL картинки" required>
            <button type="submit" name="add" style="background:#2ecc71; color:white; border:none; padding:10px 20px; border-radius:5px;">Зберегти</button>
        </form>
    </div>

    <div class="box">
        <table>
            <tr><th>ID</th><th>Фото</th><th>Назва</th><th>Ціна</th><th>Дії</th></tr>
            <?php
            $res = mysqli_query($conn, "SELECT * FROM products");
            while($r = mysqli_fetch_assoc($res)): ?>
            <tr>
                <td><?=$r['id']?></td>
                <td><img src="<?=$r['img']?>" width="40" height="40" style="object-fit:cover;"></td>
                <td><?=$r['name']?></td>
                <td><?=$r['price']?> ₴</td>
                <td><a href="?del=<?=$r['id']?>" style="color:red;" onclick="return confirm('Видалити?')">Видалити</a></td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>
</body>
</html>