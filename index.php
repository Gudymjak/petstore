<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>PetStore — Магазин</title>
    <style>
        :root { --accent: #ff6b6b; --bg: #f8f9fa; --card: #fff; }
        body { font-family: 'Segoe UI', sans-serif; background: var(--bg); margin: 0; padding-bottom: 50px;}
        header { background: var(--accent); color: white; padding: 15px 5%; display: flex; justify-content: space-between; align-items: center; position: sticky; top: 0; z-index: 1000; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .container { padding: 30px 5%; }
        .search-box { padding: 12px; border-radius: 25px; border: 1px solid #ddd; width: 300px; outline: none; }
        .grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 25px; }
        .card { background: var(--card); padding: 15px; border-radius: 15px; text-align: center; box-shadow: 0 5px 15px rgba(0,0,0,0.05); transition: 0.3s; }
        .card:hover { transform: translateY(-5px); box-shadow: 0 8px 25px rgba(0,0,0,0.1); }
        .card img { width: 100%; height: 180px; object-fit: cover; border-radius: 10px; }
        .btn { background: var(--accent); color: white; border: none; padding: 10px 20px; border-radius: 8px; cursor: pointer; font-weight: bold; transition: 0.2s; }
        .btn:hover { opacity: 0.9; }
        
        #cart-modal { display: none; position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%); background: white; padding: 30px; border-radius: 20px; box-shadow: 0 0 40px rgba(0,0,0,0.2); z-index: 2000; width: 350px; }
        .overlay { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.6); z-index: 1500; }
        .cart-item { display: flex; justify-content: space-between; margin-bottom: 10px; border-bottom: 1px solid #eee; padding-bottom: 5px; }
    </style>
</head>
<body>

<header>
    <h1 style="margin:0;">🐶 PetStore</h1>
    <div style="display:flex; gap:15px; align-items:center;">
        <input type="text" id="search" placeholder="Шукати товари..." class="search-box">
        <button class="btn" style="background:#fff; color:var(--accent);" onclick="toggleCart()">🛒 Кошик (<span id="cart-count">0</span>)</button>
        <a href="admin_login.php" class="btn" style="background:#333; text-decoration:none;">Адмін</a>
    </div>
</header>

<div class="container">
    <div class="grid" id="product-grid">
        <?php
        $res = mysqli_query($conn, "SELECT * FROM products");
        while($row = mysqli_fetch_assoc($res)): ?>
            <div class="card" data-name="<?= strtolower($row['name']) ?>">
                <img src="<?= $row['img'] ?>" alt="фото">
                <h3><?= $row['name'] ?></h3>
                <p style="color:#777;"><?= $row['category'] ?></p>
                <p style="font-size:1.3rem; font-weight:bold; color:var(--accent);"><?= $row['price'] ?> ₴</p>
                <button class="btn" onclick="addToCart('<?= addslashes($row['name']) ?>', <?= $row['price'] ?>)">Додати у кошик</button>
            </div>
        <?php endwhile; ?>
    </div>
</div>

<div class="overlay" id="overlay" onclick="toggleCart()"></div>
<div id="cart-modal">
    <h2 style="text-align:center;">Ваш кошик</h2>
    <div id="cart-items"></div>
    <div style="margin-top:20px;">
        <p style="font-size:1.2rem; display:flex; justify-content:space-between;"><strong>Разом:</strong> <strong><span id="total-price">0</span> ₴</strong></p>
        <button class="btn" style="background:#2ecc71; width:100%; padding:15px; font-size:1.1rem;" onclick="pay()">Оплатити</button>
        <button class="btn" style="background:#999; width:100%; margin-top:10px;" onclick="toggleCart()">Закрити</button>
    </div>
</div>

<script>
    let cart = [];
    function addToCart(n, p) { cart.push({n, p}); updateCart(); }
    function updateCart() {
        document.getElementById('cart-count').innerText = cart.length;
        document.getElementById('cart-items').innerHTML = cart.map(i => `<div class='cart-item'><span>${i.n}</span><b>${i.p} ₴</b></div>`).join('') || 'Кошик порожній';
        document.getElementById('total-price').innerText = cart.reduce((s, i) => s + i.p, 0);
    }
    function toggleCart() {
        const m = document.getElementById('cart-modal'), o = document.getElementById('overlay');
        m.style.display = o.style.display = (m.style.display === 'block' ? 'none' : 'block');
    }
    function pay() {
        if(cart.length > 0) {
            alert("Оплата успішна! Кошик очищено.");
            cart = []; updateCart(); toggleCart();
        }
    }
    document.getElementById('search').addEventListener('input', (e) => {
        let v = e.target.value.toLowerCase();
        document.querySelectorAll('.card').forEach(c => c.style.display = c.dataset.name.includes(v) ? 'block' : 'none');
    });
</script>
</body>
</html>