<?php
require_once __DIR__ . '/../admin_only.php';
require_once __DIR__ . '/../../config/config.php';

$mensagem = null;

/* ===========================
   BUSCAR PRODUTOS
   =========================== */
$sqlProdutos = "SELECT IDProduto, Nome FROM produtos";
$stmtProdutos = $pdo->prepare($sqlProdutos);
$stmtProdutos->execute();
$produtos = $stmtProdutos->fetchAll(PDO::FETCH_ASSOC);

/* ===========================
   BUSCAR CORES
   =========================== */
$sqlCores = "SELECT IDCor, Cor FROM cores";
$stmtCores = $pdo->prepare($sqlCores);
$stmtCores->execute();
$cores = $stmtCores->fetchAll(PDO::FETCH_ASSOC);

/* ===========================
   BUSCAR VARIAÇÕES
   =========================== */
$sqlVariacoes = "
    SELECT v.IDVariacao, p.Nome AS Produto, v.Tamanho, c.Cor, v.Stock
    FROM variacoes v
    JOIN produtos p ON v.IDProduto = p.IDProduto
    JOIN cores c ON v.IDCor = c.IDCor
";
$stmtVariacoes = $pdo->prepare($sqlVariacoes);
$stmtVariacoes->execute();
$variacoes = $stmtVariacoes->fetchAll(PDO::FETCH_ASSOC);

/* ===========================
   PROCESSAR FORMULÁRIOS
   =========================== */
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    try {

        /* ADICIONAR VARIAÇÃO */
        if (!isset($_POST['acao'])) {
            $sql = "INSERT INTO variacoes (IDProduto, Tamanho, IDCor, Stock)
                    VALUES (:produto, :tamanho, :cor, :stock)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':produto' => $_POST['IDProduto'],
                ':tamanho' => $_POST['Tamanho'],
                ':cor'     => $_POST['Cor'],
                ':stock'   => $_POST['Stock']
            ]);
            $_SESSION['mensagem'] = ['tipo' => 'success', 'texto' => 'Variação adicionada com sucesso!'];
        }

        /* ATUALIZAR VARIAÇÃO */
        if (isset($_POST['acao']) && $_POST['acao'] === 'atualizar') {
            $sql = "UPDATE variacoes
                    SET Tamanho = :tamanho, Stock = :stock
                    WHERE IDVariacao = :idVariacao";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':tamanho'    => $_POST['Tamanho'],
                ':stock'      => $_POST['Stock'],
                ':idVariacao' => $_POST['IDVariacao']
            ]);
            $_SESSION['mensagem'] = ['tipo' => 'update', 'texto' => 'Variação atualizada com sucesso!'];
        }

        /* ELIMINAR VARIAÇÃO */
        if (isset($_POST['acao']) && $_POST['acao'] === 'eliminar') {
            $sql = "DELETE FROM variacoes WHERE IDVariacao = :idVariacao";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':idVariacao' => $_POST['IDVariacao']
            ]);
            $_SESSION['mensagem'] = ['tipo' => 'delete', 'texto' => 'Variação eliminada com sucesso!'];
        }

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
    <title>L'Élégance de Jour - Gestão de Variações</title>
    <link rel="icon" type="image/x-icon" href="/Site/src/assets/imagens/favicon.ico">
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(5px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-in {
            animation: fadeIn 0.3s ease-out;
        }
    </style>
</head>

<body class="bg-gray-100 min-h-screen p-6">

<!-- LOGO -->
<div class="text-center mb-8">
    <img src="/Site/src/assets/imagens/logo.png" class="mx-auto h-16">
</div>

<!-- FORMULÁRIOS -->
<div class="flex flex-col lg:flex-row gap-8 justify-center items-start">

<!-- ADICIONAR -->
<div class="bg-white p-8 rounded-lg shadow-lg max-w-md w-full animate-fade-in">
<h2 class="text-2xl font-bold text-center mb-6">Adicionar Variação</h2>

<form method="POST" class="space-y-4">

<div>
<label class="block text-sm font-medium text-gray-700">Produto</label>
<select name="IDProduto" required class="mt-1 block w-full px-3 py-2 border rounded-md">
<option value="">-- Selecionar --</option>
<?php foreach ($produtos as $p): ?>
<option value="<?= $p['IDProduto'] ?>"><?= htmlspecialchars($p['Nome']) ?></option>
<?php endforeach; ?>
</select>
</div>

<div>
<label class="block text-sm font-medium text-gray-700">Tamanho</label>
<input type="text" name="Tamanho" required class="mt-1 block w-full px-3 py-2 border rounded-md">
</div>

<div>
<label class="block text-sm font-medium text-gray-700">Cor</label>
<select name="Cor" required class="mt-1 block w-full px-3 py-2 border rounded-md">
<option value="">-- Selecionar --</option>
<?php foreach ($cores as $c): ?>
<option value="<?= $c['IDCor'] ?>"><?= htmlspecialchars($c['Cor']) ?></option>
<?php endforeach; ?>
</select>
</div>

<div>
<label class="block text-sm font-medium text-gray-700">Stock</label>
<input type="number" name="Stock" min="0" value="1" required class="mt-1 block w-full px-3 py-2 border rounded-md">
</div>

<button class="w-full py-2 bg-green-600 text-white rounded-md hover:bg-green-700">
Guardar
</button>
</form>
</div>

<!-- ATUALIZAR -->
<div class="bg-white p-8 rounded-lg shadow-lg max-w-md w-full animate-fade-in">
<h2 class="text-2xl font-bold text-center mb-6">Atualizar Variação</h2>

<form method="POST" class="space-y-4">
<input type="hidden" name="acao" value="atualizar">

<div>
<label class="block text-sm font-medium text-gray-700">Variação</label>
<select name="IDVariacao" required class="mt-1 block w-full px-3 py-2 border rounded-md">
<option value="">-- Selecionar --</option>
<?php foreach ($variacoes as $v): ?>
<option value="<?= $v['IDVariacao'] ?>">
<?= htmlspecialchars($v['Produto'].' - '.$v['Tamanho'].' - '.$v['Cor']) ?>
</option>
<?php endforeach; ?>
</select>
</div>

<div>
<label class="block text-sm font-medium text-gray-700">Novo Tamanho</label>
<input type="text" name="Tamanho" class="mt-1 block w-full px-3 py-2 border rounded-md">
</div>

<div>
<label class="block text-sm font-medium text-gray-700">Novo Stock</label>
<input type="number" name="Stock" class="mt-1 block w-full px-3 py-2 border rounded-md">
</div>

<button class="w-full py-2 bg-yellow-500 text-white rounded-md hover:bg-yellow-600">
Atualizar
</button>
</form>
</div>

<!-- ELIMINAR -->
<div class="bg-white p-8 rounded-lg shadow-lg max-w-md w-full animate-fade-in">
<h2 class="text-2xl font-bold text-center mb-6">Eliminar Variação</h2>

<form method="POST" class="space-y-4">
<input type="hidden" name="acao" value="eliminar">

<div>
<label class="block text-sm font-medium text-gray-700">Variação</label>
<select name="IDVariacao" required class="mt-1 block w-full px-3 py-2 border rounded-md">
<option value="">-- Selecionar --</option>
<?php foreach ($variacoes as $v): ?>
<option value="<?= $v['IDVariacao'] ?>">
<?= htmlspecialchars($v['Produto'].' - '.$v['Tamanho'].' - '.$v['Cor']) ?>
</option>
<?php endforeach; ?>
</select>
</div>

<button class="w-full py-2 bg-red-600 text-white rounded-md hover:bg-red-700">
Eliminar
</button>
</form>
</div>

</div>

<!-- MENSAGEM -->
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
<a href="/Site/src/Admin/Gerenciadores/gerenciadoresProdutos.php" class="text-indigo-600 underline">← Voltar</a>
</div>



<script>
window.addEventListener('load', () => {
    document.getElementById('content').classList.remove('opacity-0');
});
</script>

</body>
</html>
