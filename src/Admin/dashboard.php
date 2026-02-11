<?php require_once __DIR__ . '/../admin/admin_only.php';
require_once __DIR__ . '/../config/config.php';
 ?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/x-icon" href="/Site/src/assets/imagens/favicon.ico">
</head>
<body class="bg-white text-black">
        <!-- HEADER -->
        <header class="bg-white shadow-md py-6 px-10 relative flex items-center">
            <!-- Logo no centro -->
            <div class="absolute left-1/2 transform -translate-x-1/2">
                <img src="/Site/src/assets/imagens/logo.png" alt="L'Élégance de Jour" class="w-16 h-16">
            </div>
        </header>



<div class="min-h-screen bg-gray-100 flex justify-center pt-12 px-6">
  <div class="max-w-5xl w-full">
    <h1 class="text-center text-2xl font-bold mb-8">⚙️ Painel de Administração</h1>

    <div class="grid grid-cols-1 sm:grid-cols-1 md:grid-cols-1 gap-6 justify-center">
      <a href="/Site/src/Admin/Gerenciadores/gerenciadoresProdutos.php" 
         class="flex items-center justify-center gap-2 p-6 bg-white rounded-lg shadow-md hover:bg-gray-50 hover:shadow-lg transition cursor-pointer text-center">
         <span class="text-2xl"></span> Painel dos Produto
      </a>
      <a href="/Site/src/Admin/Gerenciadores/gerenciadoresUtilizador.php" 
         class="flex items-center justify-center gap-2 p-6 bg-white rounded-lg shadow-md hover:bg-gray-50 hover:shadow-lg transition cursor-pointer text-center">
         <span class="text-2xl"></span> Painel dos Utilizadores
      </a>
      <a href="#" 
         class="flex items-center justify-center gap-2 p-6 bg-white rounded-lg shadow-md hover:bg-gray-50 hover:shadow-lg transition cursor-pointer text-center">
         <span class="text-2xl"></span> Gerir Encomendas
      </a>
            <!-- VOLTAR -->
<div class="text-center mt-8">
<a href="/Site/src/pages/index.php" class="text-indigo-600 underline">← Voltar</a>
</div>
    </div>
  </div>
</div>
</body>
</html>
