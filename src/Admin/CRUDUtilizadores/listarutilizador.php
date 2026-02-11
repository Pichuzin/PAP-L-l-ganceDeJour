<?php
require_once __DIR__ . '/../admin_only.php';
require_once __DIR__ . '/../../config/config.php';

/* ===========================
   PESQUISA
   =========================== */
$pesquisa = $_GET['pesquisa'] ?? '';

$sql = "SELECT IDCliente, Nome, Email, Permissões, Telefone, NIF 
        FROM utilizadores";

$params = [];

if (!empty($pesquisa)) {
    $sql .= " WHERE Nome LIKE :pesquisa
              OR Email LIKE :pesquisa
              OR NIF LIKE :pesquisa";
    $params[':pesquisa'] = "%$pesquisa%";
}

$sql .= " ORDER BY IDCliente DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$utilizadores = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>L'Élégance de Jour - Listar Utilizadores</title>
    <link rel="icon" type="image/x-icon" href="/Site/src/assets/imagens/favicon.ico">
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(5px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-in { animation: fadeIn 0.3s ease-out; }
    </style>
</head>

<body class="bg-gray-100 min-h-screen p-6">

<!-- LOGO -->
<div class="text-center mb-8">
    <img src="/Site/src/assets/imagens/logo.png" class="mx-auto h-16">
</div>

<!-- CONTAINER -->
<div class="bg-white p-8 rounded-lg shadow-lg animate-fade-in">

    <h2 class="text-2xl font-bold text-center mb-6">Lista de Utilizadores</h2>

    <!-- PESQUISA -->
    <form method="GET" class="mb-6 flex justify-center">
        <input
            type="text"
            name="pesquisa"
            placeholder="Pesquisar por nome, email ou NIF..."
            value="<?= htmlspecialchars($pesquisa) ?>"
            class="w-full max-w-md px-4 py-2 border border-gray-300 rounded-l-md focus:outline-none focus:ring-2 focus:ring-indigo-500"
        >
        <button
            type="submit"
            class="px-4 py-2 bg-indigo-600 text-white rounded-r-md hover:bg-indigo-500 transition"
        >
             Pesquisar
        </button>
    </form>

    <?php if (count($utilizadores) > 0): ?>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">

                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">ID</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nome</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Email</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">NIF</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Permissões</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Telefone</th>
                    </tr>
                </thead>

                <tbody class="bg-white divide-y divide-gray-200">
                    <?php foreach ($utilizadores as $u): ?>
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4 text-sm text-gray-700"><?= $u['IDCliente'] ?></td>
                            <td class="px-6 py-4 text-sm text-gray-700"><?= htmlspecialchars($u['Nome']) ?></td>
                            <td class="px-6 py-4 text-sm text-gray-700"><?= htmlspecialchars($u['Email']) ?></td>
                            <td class="px-6 py-4 text-sm text-gray-700"><?= htmlspecialchars($u['NIF']) ?></td>
                            <td class="px-6 py-4 text-sm text-gray-700">
                                <?php if ($u['Permissões'] === 'Admin'): ?>
                                    <span class="px-2 py-1 text-xs font-semibold bg-indigo-100 text-indigo-700 rounded">
                                        Admin
                                    </span>
                                <?php elseif ($u['Permissões'] === 'Funcionario'): ?>
                                    <span class="px-2 py-1 text-xs font-semibold bg-gray-100 text-green-700 rounded">
                                        Funcionario
                                    </span>
                                <?php else: ?>
                                    <span class="px-2 py-1 text-xs font-semibold bg-gray-100 text-gray-700 rounded">
                                        Cliente
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-700"><?= htmlspecialchars($u['Telefone']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="text-center text-gray-500">
            Nenhum utilizador encontrado.
        </div>
    <?php endif; ?>

</div>

<!-- VOLTAR -->
<div class="text-center mt-8">
    <a href="/Site/src/Admin/Gerenciadores/gerenciadoresUtilizador.php"
       class="text-indigo-600 hover:text-indigo-500 underline">
        ← Voltar
    </a>
</div>

</body>
</html>

