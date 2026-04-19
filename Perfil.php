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
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <title>Document</title>
</head>
<body class="bg-gray-200 font-medium min-h-screen flex flex-col">
    <header class="bg-[#2e1d7f] text-white h-[80px] w-full fixed top-0 left-0 flex justify-between items-center px-8 shadow-md z-50">
    
    <div class="flex items-center">
        <img src="Recursos/Logo2.png" 
             alt="Logo" 
             class="h-[90px] w-auto object-contain relative z-10 transition-transform hover:scale-105">
    </div>

    <nav>
        <ul class="flex items-center gap-8">
            <li><a href="Home.php" class="hover:text-green-400 transition-colors"><i class="fas fa-home text-2xl"></i></a></li>
            <li><a href="CHAT.php" class="hover:text-green-400 transition-colors"><i class="fas fa-comments text-2xl"></i></a></li>
            <li><a href="Perfil.php" class="hover:text-green-400 transition-colors"><i class="fas fa-user text-2xl"></i></a></li>
            <li><a href="Ranking.php" class="hover:text-green-400 transition-colors"><i class="fas fa-trophy text-2xl"></i></a></li>
            <li><a href="Logout.php" class="hover:text-red-400 transition-colors"><i class="fas fa-sign-out-alt text-2xl"></i></a></li>
        </ul>
    </nav>

</header>
    <main class="flex-1 pt-[100px] pb-10 px-4 md:px-10 w-full max-w-7xl mx-auto">
    
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">

        <div class="bg-white p-6 rounded-xl shadow-lg border border-gray-200">
            <h2 class="text-2xl font-bold text-[#2e1d7f] mb-6 flex items-center">
                <i class="fas fa-id-card mr-2"></i> Información Personal
            </h2>

            <div class="mb-8">
                <label class="block text-gray-600 text-sm font-bold mb-3">Elige tu Avatar</label>
                <div class="flex gap-4 justify-center flex-wrap">
                    <div class="cursor-pointer hover:scale-110 transition-transform">
                        <img src="Recursos/Perfil1.jpeg" class="w-16 h-16 rounded-full border-4 border-green-500 shadow-md">
                    </div>
                    <div class="cursor-pointer hover:scale-110 transition-transform opacity-60 hover:opacity-100">
                        <img src="Recursos/perfil2.jpeg" class="w-16 h-16 rounded-full border-2 border-gray-300">
                    </div>
                    <div class="cursor-pointer hover:scale-110 transition-transform opacity-60 hover:opacity-100">
                        <img src="Recursos/perfil3.jpeg" class="w-16 h-16 rounded-full border-2 border-gray-300">
                    </div>
                    <div class="cursor-pointer hover:scale-110 transition-transform opacity-60 hover:opacity-100">
                        <img src="Recursos/perfil4.jpeg" class="w-16 h-16 rounded-full border-2 border-gray-300">
                    </div>
                     <div class="cursor-pointer hover:scale-110 transition-transform opacity-60 hover:opacity-100">
                        <img src="Recursos/perfil5.jpeg" class="w-16 h-16 rounded-full border-2 border-gray-300">
                    </div>
                </div>
            </div>

            <form class="space-y-4">
                <div>
                    <label class="block text-gray-600 text-sm font-bold mb-1">Nombre de Usuario</label>
                    <div class="flex items-center border rounded-lg px-3 py-2 bg-gray-50 focus-within:ring-2 focus-within:ring-green-500">
                        <i class="fas fa-user text-gray-400 mr-2"></i>
                        <input type="text" value="Kharahk" class="bg-transparent w-full outline-none text-gray-700" placeholder="Tu nombre">
                    </div>
                </div>

                <div>
                    <label class="block text-gray-600 text-sm font-bold mb-1">Correo Electrónico</label>
                    <div class="flex items-center border rounded-lg px-3 py-2 bg-gray-50 focus-within:ring-2 focus-within:ring-green-500">
                        <i class="fas fa-envelope text-gray-400 mr-2"></i>
                        <input type="email" value="samuel.poncerz@uanl.edu.mx" class="bg-transparent w-full outline-none text-gray-700" placeholder="tucorreo@email.com">
                    </div>
                </div>

                <div>
                    <label class="block text-gray-600 text-sm font-bold mb-1">Contraseña</label>
                    <div class="relative flex items-center border rounded-lg px-3 py-2 bg-gray-50 focus-within:ring-2 focus-within:ring-green-500">
                        <i class="fas fa-lock text-gray-400 mr-2"></i>
                        <input type="password" id="passwordInput" value="no seas chismoso" class="bg-transparent w-full outline-none text-gray-700 pr-8">
                        
                        <button type="button" onclick="togglePassword()" class="absolute right-3 text-gray-400 hover:text-green-600 focus:outline-none">
                            <i class="fas fa-eye" id="eyeIcon"></i>
                        </button>
                    </div>
                </div>

                <div class="pt-4">
                    <button type="button" class="w-full bg-[#2e1d7f] text-white font-bold py-3 rounded-lg hover:bg-indigo-900 transition-colors shadow-md">
                        Guardar Cambios
                    </button>
                </div>
            </form>
        </div>


        <div class="flex flex-col gap-6">
            
            <div class="bg-white p-4 rounded-xl shadow border border-gray-200 flex justify-around text-center">
                <div>
                    <span class="block text-2xl font-bold text-green-600">142</span>
                    <span class="text-xs text-gray-500 uppercase font-bold">Puntos Totales</span>
                </div>
                <div>
                    <span class="block text-2xl font-bold text-blue-600">5</span>
                    <span class="text-xs text-gray-500 uppercase font-bold">Misiones</span>
                </div>
                <div>
                    <span class="block text-2xl font-bold text-purple-600">Plata</span>
                    <span class="text-xs text-gray-500 uppercase font-bold">Rango Actual</span>
                </div>
            </div>

            <div class="bg-gradient-to-b from-gray-900 to-gray-800 p-6 rounded-xl shadow-lg border border-gray-700 text-white relative overflow-hidden">
                <h2 class="text-xl font-bold mb-6 flex items-center text-yellow-400">
                    <i class="fas fa-chart-line mr-2"></i> Camino a Predator
                </h2>

                <div class="absolute left-8 top-20 bottom-10 w-1 bg-gray-600"></div>
                <div class="absolute left-8 top-20 w-1 bg-yellow-400 z-0" style="height: 35%;"></div>

                <div class="space-y-8 relative z-10">

                    <div class="flex items-center gap-4 opacity-50 grayscale">
                        <img src="Recursos/Corona5.png" class="w-12 h-12 drop-shadow-lg"> <div>
                            <h3 class="font-bold text-red-500">Apex</h3>
                            <p class="text-xs text-gray-400">500 Puntos</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-4 opacity-50 grayscale">
                        <img src="Recursos/Corona4.png" class="w-12 h-12 drop-shadow-lg"> <div>
                            <h3 class="font-bold text-purple-400">Maestro</h3>
                            <p class="text-xs text-gray-400">400 Puntos</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-4 opacity-50 grayscale">
                        <img src="Recursos/Corona3.png" class="w-12 h-12 drop-shadow-lg"> <div>
                            <h3 class="font-bold text-yellow-300">Oro</h3>
                            <p class="text-xs text-gray-400">300 Puntos</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-4 bg-gray-700/50 p-2 rounded-lg -ml-2 border-l-4 border-blue-400">
                        <img src="Recursos/Corona2.png" class="w-14 h-14 drop-shadow-lg "> <div>
                            <h3 class="font-bold text-blue-300 text-lg">Plata (Tú)</h3>
                            <p class="text-xs text-gray-300">200 Puntos</p>
                            <span class="text-[10px] bg-blue-600 px-2 rounded text-white">En progreso</span>
                        </div>
                    </div>

                    <div class="flex items-center gap-4">
                        <img src="Recursos/Corona1.png" class="w-12 h-12 drop-shadow-lg"> <div>
                            <h3 class="font-bold text-orange-400">Bronce</h3>
                            <p class="text-xs text-gray-400">100 Puntos</p>
                            <i class="fas fa-check-circle text-green-500 text-xs"></i>
                        </div>
                    </div>

                </div>
            </div>

        </div>

    </div>
</main>



 <footer class="bg-gray-800 text-gray-400 text-sm p-2 text-center">
        <p>&copy; 2026 FIFA World Cup App - Políticas de Privacidad</p>
    </footer>
</body>
</html>