<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>EcoConecta</title>
   <link rel="icon" href="img/logoecto(semcorte).jpg">
    <!-- Ícones -->
    <script src="https://kit.fontawesome.com/20745541bf.js" crossorigin="anonymous"></script>

    <!-- CSS Global -->
    <link rel="stylesheet" href="css/style.css">

    <!-- JS Global -->
    <script src="js/app.js" defer></script>
</head>

<body>

<header class="eco-header">
    
<div class="header-container">


        <!-- LOGO -->
        <a href="index.php" class="logo-area">
            <img src="img/logoecto(comcorte).png" class="logo" alt="EcoConecta">
        </a>

        <!-- MENU -->
        <nav class="nav-area">
            <ul class="nav-list">
                <li><a href="index.php">Início</a></li>
                <li><a href="sobre.php">Sobre</a></li>
                <li><a href="marketplace.php">Marketplace</a></li>
                <li><a href="emprego.php">Emprego</a></li>
            </ul>
        </nav>

        <!-- ÍCONES -->
        <div class="header-icons">
            <a href="login.php" class="login-btn">
                <i class="fa-solid fa-right-to-bracket"></i>
            </a>

            <button class="dark-toggle" onclick="toggleDarkMode()">
                <i class="fa-solid fa-moon" id="darkIcon"></i>
            </button>
        </div>

    </div>
</header>

<script>
(function() {
    const key = "theme_preference";
    const root = document.documentElement;
    const btn = document.getElementById("darkToggle");
    const icon = document.getElementById("darkIcon");

    function applyTheme(mode, animated = false) {
        if (animated) {
            btn.classList.add("animate");
        }

        setTimeout(() => {
            if (mode === "dark") {
                root.classList.add("dark-mode");
                icon.classList.remove("fa-moon");
                icon.classList.add("fa-sun");
            } else {
                root.classList.remove("dark-mode");
                icon.classList.remove("fa-sun");
                icon.classList.add("fa-moon");
            }

            if (animated) {
                btn.classList.remove("animate");
                btn.classList.add("animate-end");
                setTimeout(() => btn.classList.remove("animate-end"), 180);
            }

            try { localStorage.setItem(key, mode); } catch(e){}
        }, animated ? 200 : 0);
    }

    function initTheme() {
        let saved = null;
        try { saved = localStorage.getItem(key); } catch(e){}

        if (saved) {
            applyTheme(saved);
            return;
        }

        const sys = window.matchMedia("(prefers-color-scheme: dark)").matches;
        applyTheme(sys ? "dark" : "light");
    }

    btn.addEventListener("click", () => {
        const isDark = root.classList.contains("dark-mode");
        applyTheme(isDark ? "light" : "dark", true);
    });

    initTheme();
})();
</script>
