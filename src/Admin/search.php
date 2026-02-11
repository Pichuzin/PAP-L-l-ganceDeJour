<?php
require_once "../config/config.php";

$query = trim($_GET['q'] ?? '');
$produtos = [];

if ($query !== '') {
    $sql = "
        SELECT 
            p.IDProduto,
            p.Nome,
            p.Preço,
            GROUP_CONCAT(i.URLImagem ORDER BY i.IDImagem) AS Imagens
        FROM produtos p
        LEFT JOIN imagens i ON i.IDProduto = p.IDProduto
        WHERE p.Estado = 1
          AND p.Stock > 0
          AND (p.Nome LIKE :q OR p.Descrição LIKE :q)
        GROUP BY p.IDProduto
    ";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([':q' => "%$query%"]);
    $produtos = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>
<!doctype html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Pesquisa</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-white text-black">

<!-- RESULTADOS -->
<main class="max-w-6xl mx-auto py-16 px-6">

<?php if ($query === ''): ?>
    <p class="text-center text-gray-500">
        Introduz algo para pesquisar.
    </p>

<?php else: ?>
    <h1 class="text-2xl font-bold mb-10">
        Resultados para:
        <span class="text-red-500"><?= htmlspecialchars($query) ?></span>
    </h1>

    <?php if (count($produtos) === 0): ?>
        <p class="text-gray-600">Nenhum produto encontrado.</p>
    <?php else: ?>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-10">

        <?php foreach ($produtos as $p): ?>

            <?php
            $imgs = $p['Imagens'] ? explode(',', $p['Imagens']) : [];
            $img1 = $imgs[0] ?? '/Site/src/assets/imagens/placeholder.png';
            $img2 = $imgs[1] ?? $img1; // se não houver 2ª imagem
            ?>

            <div class="group bg-white rounded-lg shadow overflow-hidden relative">

                <!-- BADGE -->
                <span class="absolute top-3 left-3 bg-black text-white text-xs px-3 py-1 rounded z-10">
                    LIMITED EDITION
                </span>

                <!-- IMAGEM -->
                <div class="relative w-full h-56 overflow-hidden">
                    <img
                        src="<?= $img1 ?>"
                        alt="<?= htmlspecialchars($p['Nome']) ?>"
                        class="absolute inset-0 w-full h-full object-cover transition-opacity duration-500 group-hover:opacity-0"
                    >

                    <img
                        src="<?= $img2 ?>"
                        alt="<?= htmlspecialchars($p['Nome']) ?>"
                        class="absolute inset-0 w-full h-full object-cover opacity-0 transition-opacity duration-500 group-hover:opacity-100"
                    >
                </div>

                <!-- INFO -->
                <div class="p-6 flex flex-col">
                    <h2 class="text-lg font-semibold mb-2">
                        <?= htmlspecialchars($p['Nome']) ?>
                    </h2>

                    <span class="text-xl font-bold text-red-500 mb-4">
                        €<?= number_format($p['Preço'], 2, ',', '.') ?>
                    </span>

                    <a href="/Site/src/pages/produto.php?id=<?= $p['IDProduto'] ?>"
                       class="mt-auto text-red-500 font-semibold hover:text-red-700">
                        Ver produto →
                    </a>
                </div>

            </div>

        <?php endforeach; ?>

    </div>

    <?php endif; ?>
<?php endif; ?>

</main>

</body>
</html>
