<?php 
session_start();
if(!isset($_SESSION['id_usuario'])){
    header("Location: Login.html");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="CSS/Home.css">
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
                <li><a href="Logout.php"><i class="fas fa-sign-in-alt"></i></a></li>
            </ul>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="travel-hero">
    <div class="hero-overlay-container">
        <div class="hero-content-box">
            <h2 class="hero-subtitle">Bienvenidos</h2>
            <h1 class="hero-title">Fanaticos!</h1>
            
            <p class="hero-description">
                El mundial de fútbol es un gran evento deportivo en el que compiten 
                las mejores selecciones nacionales del mundo de este deporte. 
                Se celebra cada cuatro años desde 1930, con la excepción de los años 1942 
                y 1946, en los que se suspendió debido a la Segunda Guerra Mundial.
            </p>
            
            <a href="#" class="btn-read-more">Read More</a>
        </div>
    </div>
    </section>

    <section class="more-info">
    </section>

    <!-- Diseño Separacion -->
   <div class="separador-solido"></div>

    <!-- Mapa Section -->
   <main class="split-container">
        <section class="misiones-side">
            <div class="puntos-status">
                <i class="fas fa-star"></i> <span id="puntos-valor">0</span> Puntos
            </div>

            <div class="card-mision-redondeada">
                <div class="recompensa-tag">+15 pts</div>
                
                <div class="card-body">
                    <div class="mision-icono">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    
                    <span class="mision-label">Misión Actual</span>
                    <h2 class="lugar-titulo">Catedral Metropolitana</h2>
                    
                    <div class="mision-divisor"></div>
                    
                    <p class="mision-pregunta">¿Has logrado llegar a la entrada principal?</p>
                    
                    <button class="btn-confirmar-final" onclick="confirmarVisita()">
                        Confirmar Visita
                    </button>
                </div>
            </div>
        </section>

        <section class="mapa-side">
            <div class="mapa-contenedor">
                <iframe 
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3733.308225381489!2d-103.3496041!3d20.6770425!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x8428b1e607f357ef%3A0x280f2d4f8266453!2sCatedral%20de%20Guadalajara!5e0!3m2!1ses-419!2smx!4v1709945000000!5m2!1ses-419!2smx" 
                    allowfullscreen="" 
                    loading="lazy">
                </iframe>
            </div>
        </section>
    </main>

    <script>
        function confirmarVisita() {
            alert("¡Visita confirmada! Has ganado 15 puntos.");
            
        }
    </script>

    <!-- Frase -->
    <section class="frase-destacada">
    <div class="frase-contenedor">
        <blockquote class="texto-frase">
            "El talento depende de la inspiración, pero el esfuerzo depende de cada uno"
        </blockquote>
        <cite class="autor-frase"> - Pep Guardiola.</cite>
    </div>
    </section>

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