<?php
require_once __DIR__ . '/../admin_only.php';
require_once __DIR__ . '/../../config/config.php';

$mensagem = null;

/* ===========================
   BUSCAR PRODUTOS E IMAGENS
   =========================== */
$stmtProdutos = $pdo->prepare("SELECT IDProduto, Nome FROM produtos");
$stmtProdutos->execute();
$produtos = $stmtProdutos->fetchAll(PDO::FETCH_ASSOC);

$stmtImagens = $pdo->prepare("SELECT i.IDImagem, i.IDProduto, i.URLImagem, i.TextoAlternativo, p.Nome 
                               FROM imagens i 
                               JOIN produtos p ON i.IDProduto = p.IDProduto");
$stmtImagens->execute();
$imagens = $stmtImagens->fetchAll(PDO::FETCH_ASSOC);

/* ===========================
   PROCESSAR FORMULÁRIOS
   =========================== */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    try {
        $acao = $_POST['acao'] ?? 'adicionar';

        /* ===== ADICIONAR ===== */
        if ($acao === 'adicionar') {
            if (!isset($_FILES['Imagem']) || $_FILES['Imagem']['error'] !== 0) {
                throw new Exception('Erro no upload da imagem.');
            }

            $idProduto = $_POST['IDProduto'];
            $alt = $_POST['TextoAlternativo'] ?? '';

            // Pasta destino
            $pastaDestino = __DIR__ . '/../../src/assets/imagens/produtos/';
            if (!is_dir($pastaDestino)) mkdir($pastaDestino, 0777, true);

            $extensao = pathinfo($_FILES['Imagem']['name'], PATHINFO_EXTENSION);
            $extensoesPermitidas = ['jpg','jpeg','png','webp'];
            if (!in_array(strtolower($extensao), $extensoesPermitidas)) {
                throw new Exception('Formato de imagem não permitido.');
            }

            $nomeFicheiro = 'produto_' . $idProduto . '_' . time() . '.' . $extensao;
            $caminhoFisico = $pastaDestino . $nomeFicheiro;
            $urlImagem = '/Site/src/assets/imagens/produtos/' . $nomeFicheiro;

            if (!move_uploaded_file($_FILES['Imagem']['tmp_name'], $caminhoFisico)) {
                throw new Exception('Erro ao guardar a imagem.');
            }

            $sql = "INSERT INTO imagens (IDProduto, URLImagem, TextoAlternativo)
                    VALUES (:idProduto, :url, :alt)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':idProduto' => $idProduto,
                ':url' => $urlImagem,
                ':alt' => $alt
            ]);

            $_SESSION['mensagem'] = ['tipo' => 'success', 'texto' => 'Imagem adicionada com sucesso!'];
        }

        /* ===== ATUALIZAR ===== */
        if ($acao === 'atualizar') {
            $idImagem = $_POST['IDImagem'];
            $idProduto = $_POST['IDProduto'];
            $alt = $_POST['TextoAlternativo'] ?? '';

            // Se enviou nova imagem
            if (isset($_FILES['Imagem']) && $_FILES['Imagem']['error'] === 0) {
                $pastaDestino = __DIR__ . '/../../src/assets/imagens/produtos/';
                $extensao = pathinfo($_FILES['Imagem']['name'], PATHINFO_EXTENSION);
                $nomeFicheiro = 'produto_' . $idProduto . '_' . time() . '.' . $extensao;
                $caminhoFisico = $pastaDestino . $nomeFicheiro;
                $urlImagem = '/Site/src/assets/imagens/produtos/' . $nomeFicheiro;

                if (!move_uploaded_file($_FILES['Imagem']['tmp_name'], $caminhoFisico)) {
                    throw new Exception('Erro ao guardar a nova imagem.');
                }

                // Apagar antiga imagem
                $stmtOld = $pdo->prepare("SELECT URLImagem FROM imagens WHERE IDImagem = :id");
                $stmtOld->execute([':id' => $idImagem]);
                $old = $stmtOld->fetch(PDO::FETCH_ASSOC);
                if ($old && file_exists(__DIR__ . '/../../' . $old['URLImagem'])) {
                    unlink(__DIR__ . '/../../' . $old['URLImagem']);
                }

                $sql = "UPDATE imagens SET IDProduto = :idProduto, URLImagem = :url, TextoAlternativo = :alt
                        WHERE IDImagem = :idImagem";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    ':idProduto' => $idProduto,
                    ':url' => $urlImagem,
                    ':alt' => $alt,
                    ':idImagem' => $idImagem
                ]);
            } else {
                // Apenas atualizar texto ou produto
                $sql = "UPDATE imagens SET IDProduto = :idProduto, TextoAlternativo = :alt
                        WHERE IDImagem = :idImagem";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    ':idProduto' => $idProduto,
                    ':alt' => $alt,
                    ':idImagem' => $idImagem
                ]);
            }

            $_SESSION['mensagem'] = ['tipo' => 'update', 'texto' => 'Imagem atualizada com sucesso!'];
        }

        /* ===== ELIMINAR ===== */
        if ($acao === 'eliminar') {
            $idImagem = $_POST['IDImagem'];

            // Apagar ficheiro
            $stmtOld = $pdo->prepare("SELECT URLImagem FROM imagens WHERE IDImagem = :id");
            $stmtOld->execute([':id' => $idImagem]);
            $old = $stmtOld->fetch(PDO::FETCH_ASSOC);
            if ($old && file_exists(__DIR__ . '/../../' . $old['URLImagem'])) {
                unlink(__DIR__ . '/../../' . $old['URLImagem']);
            }

            // Apagar da BD
            $stmt = $pdo->prepare("DELETE FROM imagens WHERE IDImagem = :id");
            $stmt->execute([':id' => $idImagem]);

            $_SESSION['mensagem'] = ['tipo' => 'delete', 'texto' => 'Imagem eliminada com sucesso!'];
        }

        header("Location: " . $_SERVER['PHP_SELF']);
        exit;

    } catch (Exception $e) {
        $_SESSION['mensagem'] = ['tipo' => 'error', 'texto' => $e->getMessage()];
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
    <title>L'Élégance de Jour - Gestão de Imagens</title>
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

<div class="flex flex-col lg:flex-row gap-8 justify-center items-start">

    <!-- ================= ADICIONAR IMAGEM ================= -->
    <div class="bg-white p-8 rounded-lg shadow-lg max-w-md w-full animate-fade-in">
        <h2 class="text-2xl font-bold text-center mb-6">Adicionar Imagem</h2>
        <form method="POST" enctype="multipart/form-data" class="space-y-4">
            <input type="hidden" name="acao" value="adicionar">

            <div>
                <label class="block text-sm font-medium text-gray-700">Produto</label>
                <select name="IDProduto" required
                        class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm">
                    <option value="">-- Selecionar --</option>
                    <?php foreach ($produtos as $p): ?>
                        <option value="<?= $p['IDProduto'] ?>"><?= htmlspecialchars($p['Nome']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Imagem</label>
                <input type="file" name="Imagem" accept="image/*" required
                       class="mt-1 block w-full">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Texto Alternativo</label>
                <input type="text" name="TextoAlternativo" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm">
            </div>

            <button class="w-full py-2 px-4 rounded-md bg-green-600 text-white hover:bg-green-700">Guardar</button>
        </form>
    </div>

    <!-- ================= ATUALIZAR IMAGEM ================= -->
    <div class="bg-white p-8 rounded-lg shadow-lg max-w-md w-full animate-fade-in">
        <h2 class="text-2xl font-bold text-center mb-6">Atualizar Imagem</h2>
        <form method="POST" enctype="multipart/form-data" class="space-y-4">
            <input type="hidden" name="acao" value="atualizar">

            <div>
                <label class="block text-sm font-medium text-gray-700">Imagem Existente</label>
                <select name="IDImagem" required
                        class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm">
                    <option value="">-- Selecionar --</option>
                    <?php foreach ($imagens as $i): ?>
                        <option value="<?= $i['IDImagem'] ?>">
                            <?= htmlspecialchars($i['Nome']) ?> - <?= basename($i['URLImagem']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Novo Produto</label>
                <select name="IDProduto" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm">
                    <option value="">-- Selecionar --</option>
                    <?php foreach ($produtos as $p): ?>
                        <option value="<?= $p['IDProduto'] ?>"><?= htmlspecialchars($p['Nome']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Nova Imagem (opcional)</label>
                <input type="file" name="Imagem" accept="image/*" class="mt-1 block w-full">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Novo Texto Alternativo</label>
                <input type="text" name="TextoAlternativo" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm">
            </div>

            <button class="w-full py-2 px-4 rounded-md bg-yellow-500 text-white hover:bg-yellow-600">Atualizar</button>
        </form>
    </div>

    <!-- ================= ELIMINAR IMAGEM ================= -->
    <div class="bg-white p-8 rounded-lg shadow-lg max-w-md w-full animate-fade-in">
        <h2 class="text-2xl font-bold text-center mb-6">Eliminar Imagem</h2>
        <form method="POST" class="space-y-4">
            <input type="hidden" name="acao" value="eliminar">

            <div>
                <label class="block text-sm font-medium text-gray-700">Imagem</label>
                <select name="IDImagem" required
                        class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm">
                    <option value="">-- Selecionar --</option>
                    <?php foreach ($imagens as $i): ?>
                        <option value="<?= $i['IDImagem'] ?>">
                            <?= htmlspecialchars($i['Nome']) ?> - <?= basename($i['URLImagem']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <button class="w-full py-2 px-4 rounded-md bg-red-600 text-white hover:bg-red-700">Eliminar</button>
        </form>
    </div>

</div>

<!-- MENSAGEM PROFISSIONAL -->
<?php
if (isset($_SESSION['mensagem'])) {
    $mensagem = $_SESSION['mensagem'];
    unset($_SESSION['mensagem']);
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

</body>
</html>
