<?php
require_once __DIR__ . '/../admin_only.php';
require_once __DIR__ . '/../../config/config.php';


$mensagem = null; // Mensagem profissional

/* ===========================
   BUSCAR CATEGORIAS
   =========================== */
$sqlCategorias = "SELECT IDCategoria, Nome FROM categorias";
$stmtCategorias = $pdo->prepare($sqlCategorias);
$stmtCategorias->execute();
$Categorias = $stmtCategorias->fetchAll(PDO::FETCH_ASSOC);



/* ===========================
   PROCESSAR FORMULÁRIOS
   =========================== */
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    try {
        if (!isset($_POST['acao'])) { // Adicionar
            $sql = "INSERT INTO categorias (Nome)
                    VALUES (:nome)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':nome'         => $_POST['Nome']
            ]);
            $_SESSION['mensagem'] = ['tipo' => 'success', 'texto' => 'Categoria adicionada com sucesso!'];
        }

        if (isset($_POST['acao']) && $_POST['acao'] === 'atualizar') {
            $sql = "UPDATE categorias SET Nome = :nome WHERE IDCategoria = :idCategoria";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':nome' => $_POST['Nome'],
                ':idCategoria' => $_POST['IDCategoria']
            ]);
            $_SESSION['mensagem'] = ['tipo' => 'update', 'texto' => 'Categoria atualizada com sucesso!'];
        }

        if (isset($_POST['acao']) && $_POST['acao'] === 'eliminar') {
            $sql = "DELETE FROM categorias WHERE IDCategoria = :idCategoria";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([':idCategoria' => $_POST['IDCategoria']]);
            $_SESSION['mensagem'] = ['tipo' => 'delete', 'texto' => 'Categoria eliminada com sucesso!'];
        }

        // Redireciona para a mesma página para evitar reenvio
        header("Location: " . $_SERVER['PHP_SELF']);
        exit;

    } catch (PDOException $e) {
        $_SESSION['mensagem'] = ['tipo' => 'error', 'texto' => 'Erro: ' . $e->getMessage()];
        header("Location: " . $_SERVER['PHP_SELF']);
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>L'Élégance de Jour - Gestão de Categorias</title>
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

<!-- CONTAINER DOS FORMULÁRIOS -->
<div class="flex flex-col lg:flex-row gap-8 justify-center items-start">

    <!-- ================= ADICIONAR PRODUTO ================= -->
    <div class="bg-white p-8 rounded-lg shadow-lg max-w-md w-full animate-fade-in">
        <h2 class="text-2xl font-bold text-center mb-6">Adicionar Categoria</h2>
        <form method="POST" class="space-y-4">

            <div>
                <label class="block text-sm font-medium text-gray-700">Nome da Categoria</label>
                <input type="text" name="Nome" required
                       class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm
                              focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
            </div>
            <button
                class="w-full flex justify-center py-2 px-4 rounded-md shadow-sm
                       text-sm font-medium text-white bg-green-600 hover:bg-green-700
                       focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                Guardar
            </button>
        </form>
    </div>

    <!-- ================= ATUALIZAR PRODUTO ================= -->
    <div class="bg-white p-8 rounded-lg shadow-lg max-w-md w-full animate-fade-in">
        <h2 class="text-2xl font-bold text-center mb-6">Atualizar Categoria</h2>
        <form method="POST" class="space-y-4">
            <input type="hidden" name="acao" value="atualizar">

            <div>
                <label class="block text-sm font-medium text-gray-700">Categoria</label>
                <select name="IDCategoria" required
                        class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm
                               focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                    <option value="">-- Selecionar --</option>
                    <?php foreach ($Categorias as $c): ?>
                        <option value="<?= $c['IDCategoria'] ?>"><?= htmlspecialchars($c['Nome']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Nova Categoria</label>
                <input type="text" name="Nome"
                       class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm
                              focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
            </div>
            <button
                class="w-full flex justify-center py-2 px-4 rounded-md shadow-sm
                       text-sm font-medium text-white bg-yellow-500 hover:bg-yellow-600">
                Atualizar
            </button>
        </form>
    </div>

    <!-- ================= ELIMINAR PRODUTO ================= -->
    <div class="bg-white p-8 rounded-lg shadow-lg max-w-md w-full animate-fade-in">
        <h2 class="text-2xl font-bold text-center mb-6">Eliminar Categoria</h2>
        <form method="POST" class="space-y-4">
            <input type="hidden" name="acao" value="eliminar">

            <div>
                <label class="block text-sm font-medium text-gray-700">Categoria</label>
                <select name="IDCategoria" required
                        class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm
                               focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                    <option value="">-- Selecionar --</option>
                    <?php foreach ($Categorias as $c): ?>
                        <option value="<?= $c['IDCategoria'] ?>"><?= htmlspecialchars($c['Nome']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <button
                class="w-full flex justify-center py-2 px-4 rounded-md shadow-sm
                       text-sm font-medium text-white bg-red-600 hover:bg-red-700">
                Eliminar
            </button>
        </form>
    </div>

</div>

<!-- MENSAGEM PROFISSIONAL -->
<?php
if (isset($_SESSION['mensagem'])) {
    $mensagem = $_SESSION['mensagem'];
    unset($_SESSION['mensagem']); // Remove após mostrar
?>
<div class="flex justify-center mt-8">
    <div class="
        max-w-lg w-full p-4 rounded-lg shadow-md flex items-start gap-3
        <?= $mensagem['tipo'] === 'success' ? 'bg-green-50 border border-green-200 text-green-800' : '' ?>
        <?= $mensagem['tipo'] === 'update'  ? 'bg-yellow-50 border border-yellow-200 text-yellow-800' : '' ?>
        <?= $mensagem['tipo'] === 'delete'  ? 'bg-red-50 border border-red-200 text-red-800' : '' ?>
        <?= $mensagem['tipo'] === 'error'   ? 'bg-red-50 border border-red-300 text-red-800' : '' ?>
        animate-fade-in
    ">
        <div class="mt-0.5">
            <?php if ($mensagem['tipo'] === 'success'): ?>
                
            <?php elseif ($mensagem['tipo'] === 'update'): ?>
                
            <?php elseif ($mensagem['tipo'] === 'delete'): ?>
                
            <?php else: ?>
                
            <?php endif; ?>
        </div>
        <div class="text-sm font-medium">
            <?= htmlspecialchars($mensagem['texto']) ?>
        </div>
    </div>
</div>
<?php } ?>


<!-- VOLTAR -->
<div class="text-center mt-8">
    <a href="/Site/src/Admin/Gerenciadores/gerenciadoresProdutos.php" class="text-indigo-600 hover:text-indigo-500 underline">← Voltar</a>
</div>



<script>
window.addEventListener('load', () => {
    document.getElementById('content').classList.remove('opacity-0');
});
</script>

</body>
</html>
