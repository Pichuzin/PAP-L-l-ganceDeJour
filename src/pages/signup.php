
<?php
require_once __DIR__ . '/../config/config.php';

$mensagem = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["Email"]);
    $password = password_hash($_POST["Password"], PASSWORD_DEFAULT);
    $Nome = trim($_POST["Nome"]);

    $sql = "INSERT INTO Utilizadores (Email, Password, Nome) VALUES (?, ?, ?)";
    $stmt = $pdo->prepare($sql);

    try {
        $stmt->execute([$email, $password, $Nome]);
        $mensagem = "
        <div class='mt-4 p-4 bg-green-100 text-green-800 border border-green-300 rounded-md text-sm text-center'>
            ✅ Registo efetuado com sucesso!
            <a href='Login.php' class='text-blue-600 underline font-medium'>Entrar</a>
        </div>";
    } catch (PDOException $e) {
        $mensagem = "
        <div class='mt-4 p-4 bg-red-100 text-red-800 border border-red-300 rounded-md text-sm text-center'>
            ❌ Erro ao registar utilizador
        </div>";
    }
}
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/css/output.css">
    <title>L'Élégance de Jour - Registar</title>
    <link rel="icon" type="image/x-icon" href="/Site/src/assets/imagens/logo.png"> 
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 flex items-center justify-center min-h-screen p-4">

 <div id="content"
        class="opacity-0 transition-opacity duration-700 bg-white p-8 rounded-lg shadow-lg max-w-md w-full">
        <div class="text-center mb-6">
            <img src="/Site/src/assets/imagens/logo.png"  alt="L'Élégance de Jour" class="mx-auto h-16">
        </div>
        <h2 class="text-2xl font-bold text-center mb-4">Registar</h2>

    <form method="POST" class="space-y-5">
        <div>
                <label for="Nome" class="block text-sm font-medium text-gray-700">Nome</label>
                <input type="Nome" id="Nome" name="Nome" required
                    class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
            </div>

            <div>
                <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                <input type="email" id="Email" name="Email" required
                    class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
            </div>

     <div>
                <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                <input type="password" id="Password" name="Password" required
                    class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
            </div>

             

        <button type="submit"
            class="w-full bg-blue-600 text-white py-2 rounded-md hover:bg-blue-700">
            Enviar
        </button>
        <div class="mt-6 text-center">
            <p class="text-sm text-gray-600"> Do you already have an account? <a href="/Site/src/pages/Login.php"
                    class="font-medium text-indigo-600 hover:text-indigo-500">Login</a></p>
        </div>

        <!-- 👇 Mensagem aparece AQUI em baixo -->
        <?= $mensagem ?>
    </form>
</div>
<script>
            // Fade-in effect for the content
            window.addEventListener('load', function () {
                document.getElementById('content').classList.remove('opacity-0');
            });
             document.getElementById('signin-btn').addEventListener('click', function () {
                // Replace 'dashboard.html' with the actual path to your target page
                window.location.href = "C:/xampp/htdocs/Site/src/PaginaInicial.php";
            });
        </script>

</body>
</html>
