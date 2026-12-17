<?php include 'conf.php'; $user = currentUser(); ?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>О нас - BMW X3</title>
    <link rel="stylesheet" href="./css/main.css">
    <style>
        .about-wrap { max-width: 1000px; margin: 80px auto; padding: 0 20px; }
        .about-text { background: rgba(20,20,25,0.6); backdrop-filter: blur(10px); padding: 40px; border-radius: 20px; border: 1px solid rgba(255,255,255,0.08); margin-bottom: 40px; }
        .about-text h2 { color: #fff; font-size: 32px; margin-bottom: 20px; }
        .about-text p { color: #aaa; font-size: 18px; line-height: 1.8; margin-bottom: 15px; }
        .map-container { border-radius: 20px; overflow: hidden; border: 1px solid rgba(255,255,255,0.08); box-shadow: 0 20px 40px rgba(0,0,0,0.5); }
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

    <div class="about-wrap">
        <h1 class="section-title" style="text-align:center; margin-bottom: 50px;">О Нас</h1>
        
        <div class="about-text">
            <h2>Добро пожаловать в мир BMW</h2>
            <p>Мы — официальный дилерский центр BMW в Москве. Наша миссия — предоставлять автомобили высочайшего класса и сервис, который превосходит ожидания. В нашем шоуруме представлены последние новинки от баварского концерна, включая абсолютно новый BMW X3.</p>
            <p>Мы предлагаем полный спектр услуг: от тест-драйва и подбора индивидуальной комплектации до выгодного кредитования и трейд-ина. Наши эксперты помогут вам найти автомобиль, который идеально подходит вашему стилю жизни.</p>
            <p><b>Ждем вас в нашем шоуруме!</b></p>
        </div>

        <div class="map-container">
            <!-- Вставка Яндекс Карты (Москва, Башня Федерация) -->
            <iframe src="https://yandex.ru/map-widget/v1/?um=constructor%3A9958f8f400c7d90b3c158a3b3668c4b2d312e15d34a5137f5024a5963a87e26b&amp;source=constructor" width="100%" height="500" frameborder="0"></iframe>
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