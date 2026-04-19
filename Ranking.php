<?php
session_start();
if(!isset($_SESSION['id_usuario'])){
    header("Location: Login.html");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ranking</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="CSS/Ranking.css">
</head>
<body>

    <!-- Navbar y menu -->
    <header>
       <nav class="navbar">
        <div class="nav-container">
            <div class="logo">
                <img src="Recursos/Logo2.png" alt="Logo"> </div>

            <ul class="nav-menu">
                <li><a href="Home.php"><i class="fas fa-home"></i></a></li>
                <li><a href="CHAT.php"><i class="fas fa-comments"></i></a></li>
                <li><a href="Perfil.php"><i class="fas fa-user"></i></a></li>
                <li><a href="Ranking.php"><i class="fas fa-trophy"></i></a></li>
                <li><a href="Logout.php"><i class="fas fa-sign-out-alt"></i></a></li>
            </ul>
        </div>
    </header>

    <!-- Ranking -->
    <main class="ranking-container">
        <section class="ranking-header">
            <div class="header-content">
                <div class="trophy-icon">🏆</div>
                <div class="header-text">
                    <h1>RANKING GLOBAL - TOP 10</h1>
                    <p>Los mejores participantes con las puntuaciones más altas en Iterrex!.</p>
                </div>
            </div>
        </section>

        <section class="leaderboard-card">
        <div class="card-header">
            <i class="fas fa-medal"></i> Top 10 Mejores Participantes
        </div>
        <div class="table-responsive">
            <table class="ranking-table">
                <thead>
                    <tr>
                        <th>POSICIÓN</th>
                        <th>PARTICIPANTE</th>
                        <th>PUNTOS TOTALES</th>
                        <th>RANGO</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="pos-cell"><span class="medal gold">1°</span></td>
                        <td class="user-cell">
                            <div class="user-avatar">
                                <i class="fas fa-user-tie"></i> </div>
                            <div class="user-info">
                                <span class="user-name">Fernando</span>
                                <span class="user-email">fernando@gmail.com</span>
                            </div>
                        </td>
                        <td class="points-cell">⭐ 76</td>
                        <td><span class="rank-crown crown-gold">👑 ORO</span></td>
                    </tr>

                    <tr>
                        <td class="pos-cell"><span class="medal silver">2°</span></td>
                        <td class="user-cell">
                            <div class="user-avatar">
                                <i class="fas fa-user"></i> 
                            </div>
                            <div class="user-info">
                                <span class="user-name">Glen</span>
                                <span class="user-email">glen@gmail.com</span>
                            </div>
                        </td>
                        <td class="points-cell">⭐ 34</td>
                        <td><span class="rank-crown crown-silver">👑 PLATA</span></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>
    </main>

   <!-- Footer-->
    <footer class="main-footer">
        <div class="footer-container">
            <nav class="footer-links">
                <a href="#">Acerca de</a> | <a href="#">Prensa</a> | <a href="#">Legal</a>
            </nav>
            <div class="footer-copyright">
                © 2026 Iterrex inc.
            </div>
        </div>
    </footer>

</body>
</html>