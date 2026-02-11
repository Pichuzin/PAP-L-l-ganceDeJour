
<?php
require_once "../config/session.php";
checkLogin();
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/css/output.css">
    <title>L'Élégance de Jour</title>
    <link rel="icon" type="image/x-icon" href="/Site/src/imagens/favicon.ico">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = { darkMode: 'class' }
    </script>
</head>

<body class="bg-white text-black">
    <!-- FAKE LOADING SCREEN (PRETO) -->
    <div id="loader"
        class="fixed inset-0 flex flex-col items-center justify-center bg-black text-white z-50 transition-opacity duration-100">
        <img src="/Site/src/assets/imagens/logo2.png" alt="L'Élégance de Jour" class="w-28 h-28 mb-6 animate-pulse">
        <div class="w-10 h-10 border-4 border-gray-700 border-t-white rounded-full animate-spin"></div>
        <p class="mt-4 text-sm text-gray-300 tracking-widest uppercase">A carregar...</p>
    </div>

    <!-- CONTEÚDO PRINCIPAL (BRANCO) -->
    <div id="content" class="opacity-0 transition-opacity duration-700">
        <!-- HEADER -->
        <header class="bg-white shadow-md py-6 px-10 relative flex items-center">
            <!-- Logo no centro -->
            <div class="absolute left-1/2 transform -translate-x-1/2">
                <img src="/Site/src/assets/imagens/logo.png" alt="L'Élégance de Jour" class="w-16 h-16">
            </div>
    <div class="flex-grow text-right">
                <a href="/Site/src/pages/index.php"
                    class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600 transition duration-300">Main Page</a>
            </div>
        </header>

        <!-- CONTEÚDO DA PÁGINA -->
        <main class="p-10">
            <h1 class="text-3xl font-bold mb-6">Configurações da Conta</h1>
            <!-- Conteúdo das configurações aqui -->
        </main>
    <p>Coloque as suas Preferencias,  
          <?php 
          // Se existir $_SESSION['user'], exibe a parte do email antes do @
          if(isset($_SESSION['user']['Nome'])){
              echo explode('@', $_SESSION['user']['Nome'])[0];
          } else {
              echo "Usuário";
          }
        ?>
    </p>
</body>

<script>
        // Simular tempo de carregamento (2 segundos)
        window.addEventListener("load", () => {
            setTimeout(() => {
                document.getElementById("loader").style.opacity = "0";
                setTimeout(() => {
                    document.getElementById("loader").style.display = "none";
                    document.getElementById("content").style.opacity = "1";
                }, 700);
            }, 2500);
        });
        </script>
</html>
