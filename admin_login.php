<?php
session_start();
include 'db.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $u = mysqli_real_escape_string($conn, $_POST['u']);
    $p = $_POST['p'];
    $res = mysqli_query($conn, "SELECT * FROM admins WHERE username='$u' AND password='$p'");
    if (mysqli_num_rows($res) == 1) {
        $_SESSION['admin'] = $u;
        header("Location: admin_panel.php");
    } else { $err = "Невірний вхід!"; }
}
?>
<!DOCTYPE html>
<html lang="uk">
<head><meta charset="UTF-8"><title>Вхід</title></head>
<body style="font-family:sans-serif; background:#f4f4f4; display:flex; justify-content:center; padding-top:100px;">
    <form method="POST" style="background:#fff; padding:30px; border-radius:10px; box-shadow:0 0 10px rgba(0,0,0,0.1);">
        <h2>Вхід до PetStore Admin</h2>
        <?php if(isset($err)) echo "<p style='color:red'>$err</p>"; ?>
        <input type="text" name="u" placeholder="Логін" required style="display:block; width:100%; margin-bottom:10px; padding:10px; box-sizing:border-box;"><br>
        <input type="password" name="p" placeholder="Пароль" required style="display:block; width:100%; margin-bottom:10px; padding:10px; box-sizing:border-box;"><br>
        <button type="submit" style="width:100%; padding:10px; background:#333; color:#fff; border:none; border-radius:5px; cursor:pointer;">Увійти</button>
    </form>
</body>
</html>