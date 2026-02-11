<?php
require_once "../config/config.php";

$id = $_GET['id'] ?? null;
if (!$id || !is_numeric($id)) {
    die("Produto inválido.");
}

/* PRODUTO */
$sqlProduto = "
    SELECT IDProduto, Nome, Descrição, Preço, Stock
    FROM produtos
    WHERE IDProduto = :id AND Estado = 'Ativo'
";
$stmt = $pdo->prepare($sqlProduto);
$stmt->execute([':id' => $id]);
$produto = $stmt->fetch();

if (!$produto) {
    die("Produto não encontrado.");
}

/* VARIAÇÕES + CORES */
$sqlVariacoes = "
    SELECT 
        v.IDVariacao,
        v.Tamanho,
        v.Stock,
        c.IDCor,
        c.Cor
    FROM variacoes v
    LEFT JOIN cores c ON v.IDCor = c.IDCor
    WHERE v.IDProduto = :id
";
$stmtVar = $pdo->prepare($sqlVariacoes);
$stmtVar->execute([':id' => $id]);
$variacoes = $stmtVar->fetchAll();

/* CORES E TAMANHOS ÚNICOS */
$cores = [];
$tamanhos = [];

foreach ($variacoes as $v) {
    if (!empty($v['Cor'])) {
        $cores[$v['Cor']] = true;
    }
    if (!empty($v['Tamanho'])) {
        $tamanhos[$v['Tamanho']] = true;
    }
}

$cores = array_keys($cores);
$tamanhos = array_keys($tamanhos);

/* IMAGENS */
$sqlImagens = "
    SELECT URLImagem, TextoAlternativo
    FROM imagens
    WHERE IDProduto = :id
    ORDER BY IDImagem ASC
";
$stmtImg = $pdo->prepare($sqlImagens);
$stmtImg->execute([':id' => $id]);
$imagens = $stmtImg->fetchAll();

$imagemPrincipal = $imagens[0]['URLImagem'] ?? '/Site/src/assets/imagens/placeholder.png';
?>
<!doctype html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($produto['Nome']) ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-white text-black">
  <!-- CENTRO: LOGO -->
  <div class="absolute left-1/2 -translate-x-1/2">
    <img src="/Site/src/assets/imagens/logo.png" class="w-24 h-24">
  </div>
<div class="max-w-6xl mx-auto py-16 px-6">

    <a href="javascript:history.back()" class="text-gray-900 hover:underline mb-8 inline-block">
        ← Voltar
    </a>

    <div class="bg-gray-100 rounded-lg shadow p-8 grid grid-cols-1 md:grid-cols-2 gap-10">

        <!-- IMAGENS -->
        <div>
            <img
                id="imagem-principal"
                src="<?= $imagemPrincipal ?>"
                alt="<?= htmlspecialchars($produto['Nome']) ?>"
                class="w-full h-96 object-cover rounded mb-4 transition-all duration-300"
            >

            <?php if (count($imagens) > 1): ?>
                <div class="flex gap-3">
                    <?php foreach ($imagens as $img): ?>
                        <img
                            src="<?= $img['URLImagem'] ?>"
                            alt="<?= htmlspecialchars($img['TextoAlternativo'] ?? '') ?>"
                            class="w-20 h-20 object-cover rounded border cursor-pointer
                                   hover:border-red-500 transition"
                            onmouseover="trocarImagem('<?= $img['URLImagem'] ?>')"
                            onclick="trocarImagem('<?= $img['URLImagem'] ?>')"
                            onmouseout="resetImagem()"
                        >
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- INFO -->
        <div class="flex flex-col">

            <h1 class="text-3xl font-bold mb-4">
                <?= htmlspecialchars($produto['Nome']) ?>
            </h1>

            <p class="text-gray-700 mb-6 h-40 overflow-y-scroll pr-2">
    <?= nl2br(htmlspecialchars($produto['Descrição'])) ?>
</p>

            <span class="text-3xl font-bold text-red-500 mb-6">
                €<?= number_format($produto['Preço'], 2, ',', '.') ?>
            </span>

            <!-- VARIAÇÕES -->
            <div class="mb-6 space-y-4">

                <div>
                    <label class="block text-sm font-medium mb-1">Cor</label>
                    <select id="cor" class="w-full border rounded px-3 py-2">
                        <option value="">Seleciona a cor</option>
                        <?php foreach ($cores as $cor): ?>
                            <option value="<?= htmlspecialchars($cor) ?>">
                                <?= htmlspecialchars($cor) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Tamanho</label>
                    <select id="tamanho" class="w-full border rounded px-3 py-2">
                        <option value="">Seleciona o tamanho</option>
                        <?php foreach ($tamanhos as $t): ?>
                            <option value="<?= htmlspecialchars($t) ?>">
                                <?= htmlspecialchars($t) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Quantidade</label>
                    <input id="quantidade" type="number" min="1" value="1"
                           class="w-full border rounded px-3 py-2">
                    <p id="stock-msg" class="text-sm mt-1"></p>
                </div>

            </div>

            <button class="mt-auto bg-gray-900 text-white px-6 py-3 rounded hover:bg-red-600 transition">
                Adicionar ao carrinho
            </button>

        </div>
    </div>
</div>

<script>
/* IMAGENS */
const imagemPrincipal = document.getElementById('imagem-principal');
const imagemOriginal = imagemPrincipal.src;

function trocarImagem(src) {
    imagemPrincipal.src = src;
}
function resetImagem() {
    imagemPrincipal.src = imagemOriginal;
}

/* STOCK */
const variacoes = <?= json_encode($variacoes) ?>;
const corSelect = document.getElementById('cor');
const tamanhoSelect = document.getElementById('tamanho');
const quantidadeInput = document.getElementById('quantidade');
const stockMsg = document.getElementById('stock-msg');

function verificarStock() {
    const cor = corSelect.value;
    const tamanho = tamanhoSelect.value;
    const qtd = parseInt(quantidadeInput.value);

    stockMsg.textContent = '';
    stockMsg.className = 'text-sm mt-1';

    if (!cor || !tamanho || !qtd) return;

    const variacao = variacoes.find(v =>
        v.Cor === cor && v.Tamanho === tamanho
    );

    if (!variacao) {
        stockMsg.textContent = 'Combinação indisponível.';
        stockMsg.classList.add('text-red-500');
        return;
    }

    if (qtd > variacao.Stock) {
        stockMsg.textContent = `Stock insuficiente (máx: ${variacao.Stock})`;
        stockMsg.classList.add('text-red-500');
    } else {
        stockMsg.textContent = `Stock disponível: ${variacao.Stock}`;
        stockMsg.classList.add('text-green-600');
    }
}

corSelect.addEventListener('change', verificarStock);
tamanhoSelect.addEventListener('change', verificarStock);
quantidadeInput.addEventListener('input', verificarStock);
</script>

</body>
</html>
