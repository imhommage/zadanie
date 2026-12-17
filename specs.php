<?php include 'conf.php'; $user = currentUser(); ?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Характеристики - BMW X3</title>
    <link rel="stylesheet" href="./css/main.css">
    <style>
        .specs-wrap { max-width: 900px; margin: 80px auto; padding: 0 20px; }
        .specs-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .spec-card { background: rgba(20,20,25,0.6); backdrop-filter: blur(10px); padding: 30px; border-radius: 15px; border: 1px solid rgba(255,255,255,0.08); transition: 0.3s; }
        .spec-card:hover { border-color: rgba(0,102,255,0.3); box-shadow: 0 10px 30px rgba(0,0,0,0.5); }
        .spec-card h3 { color: #0066ff; font-size: 14px; text-transform: uppercase; letter-spacing: 2px; margin-bottom: 10px; }
        .spec-card p { color: #fff; font-size: 24px; font-weight: 700; margin: 0; }
        .spec-card span { color: #888; font-size: 14px; display: block; margin-top: 5px; }
        
        @media (max-width: 768px) { .specs-grid { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
    <div class="top-strip"></div>
    <header class="header">
        <div class="container">
            <div class="header-flex">
                <a href="index.php" class="logo">BMW <span>X3</span></a>
                <ul class="header-links">
                    <li><a class="link" href="dishes.php">Автомобили</a></li>
                    <li><a class="link" href="about.php">О нас</a></li>
                    <li><a class="link" href="specs.php">Характеристики</a></li>
                </ul>
                <ul class="cart">
                    <?php if ($user): ?>
                        <li><span class="user-greet"><?= htmlspecialchars($user['login']) ?></span></li>
                        <li><a href="cart.php" class="cart-link"><img src="./image/Group.svg" alt="cart"><span class="cart-count"><?= cartCount() ?></span></a></li>
                        <li><a href="logout.php" class="button">Выйти</a></li>
                    <?php else: ?>
                        <li><a href="index.php?login=1" class="link">Вход</a></li>
                        <li><a href="index.php?register=1" class="button">Регистрация</a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </header>

    <div class="specs-wrap">
        <h1 class="section-title" style="text-align:center; margin-bottom: 20px;">Характеристики</h1>
        <p class="section-subtitle" style="text-align:center; margin-bottom: 60px;">Технические данные BMW X3</p>
        
        <div class="specs-grid">
            <!-- Блок 1 -->
            <div class="spec-card">
                <h3>Двигатель</h3>
                <p>3.0 л / 286 л.с.</p>
                <span>Дизельный, 6 цилиндров</span>
            </div>
            <!-- Блок 2 -->
            <div class="spec-card">
                <h3>Разгон 0-100 км/ч</h3>
                <p>5.7 сек</p>
                <span>С пакетом M Sport</span>
            </div>
            <!-- Блок 3 -->
            <div class="spec-card">
                <h3>Максимальная скорость</h3>
                <p>245 км/ч</p>
                <span>Электронный ограничитель</span>
            </div>
            <!-- Блок 4 -->
            <div class="spec-card">
                <h3>Привод</h3>
                <p>xDrive</p>
                <span>Интеллектуальный полный привод</span>
            </div>
            <!-- Блок 5 -->
            <div class="spec-card">
                <h3>Крутящий момент</h3>
                <p>620 Нм</p>
                <span>При 1500-2500 об/мин</span>
            </div>
            <!-- Блок 6 -->
            <div class="spec-card">
                <h3>Коробка передач</h3>
                <p>8-ступ. АКПП</p>
                <span>Steptronic</span>
            </div>
        </div>
    </div>

    <footer class="footer">
        <div class="container">
            <div class="footer-bottom" style="border: none; padding-top: 0; justify-content: center;">
                <p>&copy; <?= date('Y') ?> BMW X3. Все права защищены.</p>
            </div>
        </div>
    </footer>

    <div id="snow-container" class="snow-container"></div>
    <script>
        function createSnow() {
            const container = document.getElementById('snow-container'); if(!container) return;
            const snowflake = document.createElement('div'); snowflake.classList.add('snowflake');
            snowflake.innerHTML = ['❅', '❆', '•', '·', '❄'][Math.floor(Math.random() * 5)];
            snowflake.style.fontSize = Math.random() * 15 + 5 + 'px'; snowflake.style.left = Math.random() * 100 + 'vw';
            const duration = Math.random() * 10 + 5 + 's'; snowflake.style.animationDuration = duration;
            snowflake.style.animationDelay = Math.random() * 5 + 's'; snowflake.style.opacity = Math.random() * 0.5 + 0.2;
            container.appendChild(snowflake); setTimeout(() => snowflake.remove(), parseFloat(duration) * 1000 + 5000);
        }
        setInterval(createSnow, 200);
    </script>
</body>
</html>