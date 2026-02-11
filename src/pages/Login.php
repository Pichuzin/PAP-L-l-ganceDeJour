<?php
session_start();
require_once __DIR__ . '/../config/config.php';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['Email'];
    $password = $_POST['Password'];

    $stmt = $pdo->prepare("SELECT * FROM Utilizadores WHERE Email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['Password'])) {
        $_SESSION['user'] = [
            'IDCliente' => $user['IDCliente'],
            'Nome' => $user['Nome'], 
            'Email' => $user['Email'],
            'Permissoes' => $user['Permissões']
        ];
        header("Location: ../pages/index.php");
        exit;
    }

    
}
?>

<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/css/output.css">
    <title>L'Élégance de Jour - Login</title>
    <link rel="icon" type="image/x-icon" href="/Site/src/imagens/logo.png"> 
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 flex items-center justify-center min-h-screen">
    <!-- CONTEÚDO PRINCIPAL (BRANCO) -->
    <div id="content"
        class="opacity-0 transition-opacity duration-700 bg-white p-8 rounded-lg shadow-lg max-w-md w-full">
        <div class="text-center mb-6">
            <img src="/Site/src/assets/imagens/logo.png"  alt="L'Élégance de Jour" class="mx-auto h-16">
        </div>
        <h2 class="text-2xl font-bold text-center mb-4">Login</h2>
        <form  action="#" method="POST" class="space-y-4">
            <div>
                <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                <input type="email" id="Email" name="Email" autocomplete="email" required
                    class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
            </div>
            <div>
                <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                <input type="password" id="Password" name="Password" autocomplete="current-password" required
                    class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
            </div>
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <input id="remember-me" name="remember-me" type="checkbox"
                        class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                    <label for="remember-me" class="ml-2 block text-sm text-gray-900">Remember me</label>
                </div>
                <div class="text-sm">
                    <a href="#" class="font-medium text-indigo-600 hover:text-indigo-500">Forgot your password?</a>
                </div>
            </div>
            <div>
                <button type="submit" id="signin-btn"
                    class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">Sign
                    in</button>
            </div>
        </form>
        <div class="mt-6 text-center">
            <p class="text-sm text-gray-600">Don't have an account? <a href="/Site/src/pages/signup.php"
                    class="font-medium text-indigo-600 hover:text-indigo-500">Sign up</a></p>
        </div>


        <script>
            // Fade-in effect for the content
            window.addEventListener('load', function () {
                document.getElementById('content').classList.remove('opacity-0');
            });
        </script>
</body>

</html>

