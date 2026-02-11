<?php
require_once "../config/session.php";
require_once "../config/config.php";
/* ÚLTIMOS 3 PRODUTOS */
$sqlLancamentos = "
    SELECT 
        p.IDProduto,
        p.Nome,
        p.Preço,
        i.URLImagem
    FROM produtos p
    LEFT JOIN imagens i 
        ON i.IDProduto = p.IDProduto
    WHERE p.Estado = 1
      AND p.Stock > 0
    GROUP BY p.IDProduto
    ORDER BY p.IDProduto DESC
    LIMIT 3
";

$stmtLanc = $pdo->prepare($sqlLancamentos);
$stmtLanc->execute();
$lancamentos = $stmtLanc->fetchAll();

?>


<!doctype html>
<html>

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
    <style>
  .hamb-line {
    width: 20px;
    height: 2px;
    background-color: #111;
    transition: all 0.3s ease;
  }

  /* Quando o menu está aberto */
  .menu-open .hamb-line:nth-child(1) {
    transform: rotate(45deg) translate(4px, 4px);
  }

  .menu-open .hamb-line:nth-child(2) {
    opacity: 0;
  }

  .menu-open .hamb-line:nth-child(3) {
    transform: rotate(-45deg) translate(4px, -4px);
  }
</style>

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
       <header class="bg-white shadow-md py-4 px-10 flex items-center justify-between relative">

  <!-- ESQUERDA: BOTÃO UTILIZADOR -->
  <button id="user-button"
  class="relative w-10 h-10 flex flex-col justify-center items-center gap-1
         rounded hover:bg-gray-300 transition z-50">

  <span class="hamb-line"></span>
  <span class="hamb-line"></span>
  <span class="hamb-line"></span>
</button>


  <!-- CENTRO: LOGO -->
  <div class="absolute left-1/2 -translate-x-1/2">
    <img src="/Site/src/assets/imagens/logo.png" class="w-14 h-14">
  </div>

  <!-- DIREITA: PESQUISA -->
    <div class="relative flex items-center gap-2">
  <button id="search-toggle"
    class="w-9 h-9 flex items-center justify-center
           border border-gray-300 rounded-full
           text-gray-500 hover:bg-gray-100 transition">
    🔍
  </button>
    <!--  BOTÃO ADMIN (SÓ PARA ADMIN) -->
    <?php if (isset($_SESSION['user']) && $_SESSION['user']['Permissoes'] === 'Admin'): ?>
        <a href="/Site/src/admin/dashboard.php"
           class="flex items-center justify-center h-10 w-10 rounded-full border border-gray-300 text-gray-600 hover:bg-gray-100 transition"
           title="Área de Administração">
            <!-- Ícone engrenagem -->
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"
                 class="h-5 w-5">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M11.983 4.5a1.5 1.5 0 012.034 0l.35.326a1.5 1.5 0 001.592.293l.447-.149a1.5 1.5 0 011.93.98l.148.447a1.5 1.5 0 001.01 1.01l.447.148a1.5 1.5 0 01.98 1.93l-.149.447a1.5 1.5 0 00.293 1.592l.326.35a1.5 1.5 0 010 2.034l-.326.35a1.5 1.5 0 00-.293 1.592l.149.447a1.5 1.5 0 01-.98 1.93l-.447.148a1.5 1.5 0 00-1.01 1.01l-.148.447a1.5 1.5 0 01-1.93.98l-.447-.149a1.5 1.5 0 00-1.592.293l-.35.326a1.5 1.5 0 01-2.034 0l-.35-.326a1.5 1.5 0 00-1.592-.293l-.447.149a1.5 1.5 0 01-1.93-.98l-.148-.447a1.5 1.5 0 00-1.01-1.01l-.447-.148a1.5 1.5 0 01-.98-1.93l.149-.447a1.5 1.5 0 00-.293-1.592l-.326-.35a1.5 1.5 0 010-2.034l.326-.35a1.5 1.5 0 00.293-1.592l-.149-.447a1.5 1.5 0 01.98-1.93l.447-.148a1.5 1.5 0 001.01-1.01l.148-.447a1.5 1.5 0 011.93-.98l.447.149a1.5 1.5 0 001.592-.293l.35-.326z" />
            </svg>
        </a>
    <?php endif; ?>
  </div>

</header>

<!-- OVERLAY ESCURO -->
<div id="search-overlay"
  class="fixed inset-0 bg-black/60 opacity-0 pointer-events-none
         transition-opacity duration-300 z-40">
</div>

<!-- PAINEL DE PESQUISA -->
<div id="search-panel"
  class="fixed top-0 left-0 w-full bg-white shadow-lg
         transform -translate-y-full transition-transform duration-300
         z-50">

  <div class="max-w-4xl mx-auto px-6 py-8">
    <form action="/Site/src/Admin/search.php" method="GET">
      <input
        id="search-input"
        name="q"
        type="text"
        placeholder="Pesquisar produtos, marcas, categorias..."
        class="w-full border border-gray-300 rounded-full
               px-6 py-4 text-lg
               focus:outline-none focus:ring-2 focus:ring-gray-400"
      >
    </form>
  </div>
</div>
<!-- PAINEL LATERAL -->
<aside id="side-panel"
  class="fixed top-0 left-0 h-full w-64 bg-white shadow-lg
         transform -translate-x-full transition-transform duration-300
         z-40 pt-28 px-6">
    <span class="font-medium text-lg">
        <?= $_SESSION['user']['Nome'] ?? 'Utilizador' ?>
    </span>
  <a href="../Admin/settings.php"
     class="block py-3 text-gray-700 hover:text-black">
    ⚙ Definições
  </a>
  <a href="../Admin/settings.php"
     class="block py-3 text-gray-700 hover:text-black">
    ⚙ Catalogo
  </a>
  <?php if (isset($_SESSION['user'])): ?>
    <a href="../config/logout.php"
       class="block py-3 text-red-500 hover:text-red-700">
      🚪 Logout
    </a>
  <?php else: ?>
    <a href="../pages/Login.php"
       class="block py-3 text-gray-700 hover:text-black">
      🔑 Login
    </a>
  <?php endif; ?>

</aside>

<script>
const userButton = document.getElementById('user-button');
const sidePanel = document.getElementById('side-panel');
const content = document.getElementById('content');

userButton.addEventListener('click', () => {
  sidePanel.classList.toggle('-translate-x-full');
  userButton.classList.toggle('menu-open');
});
</script>
</div>
<!-- NÃO TIRAR -->
<div class="relative w-full h-screen  bg-gray-800">
<div>
<!-- Fundo: vídeo ou imagem. E entra em loop já agora :D-->
  <video autoplay muted loop class="absolute w-full h-full object-cover">
    <source src="/Site/src/assets/videos/japao.mp4" type="video/mp4">
  </video>
</div>
  <!-- Eu coloquei está merda, mas tipo, sei la, parece que muda algo -->
  <div class="absolute w-full h-full bg-black/50"></div>

  <!-- Coisitas Centralzadas (Opcional se deus quiser) -->
<div class="relative z-10 flex flex-col items-center justify-end text-center h-full px-4 pb-24">

  <!-- BOTÕES HERO -->
  <div class="flex gap-10 items-center">

    <!-- SHOP WOMEN -->
    <a href="/Site/src/pages/women.php"
       class="group text-white  uppercase tracking-widest text-lg relative">
      Coleção do video
      <span
        class="absolute left-0 -bottom-2 w-0 h-px bg-white 
               transition-all duration-300 group-hover:w-full">
      </span>
    </a>

    <!-- SHOP MEN -->
    <a href="/Site/src/pages/Loja/loja.php"
       class="group text-white uppercase tracking-widest text-lg relative">
      Loja Geral
      <span
        class="absolute left-0 -bottom-1 w-0 h-px bg-white
               transition-all duration-300 group-hover:w-full">
      </span>
    </a>

  </div>

</div>

</div>
  </div>
<!-- LANÇAMENTOS -->
<section class="bg-gray-100 py-20">
  <div class="max-w-6xl mx-auto px-4">

    <h2 class="text-3xl font-bold text-center mb-12">
      Últimos Lançamentos
    </h2>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

      <?php foreach ($lancamentos as $p): ?>
        <div class="bg-white rounded-lg shadow p-6 flex flex-col">

          <img
            src="<?= $p['URLImagem'] ?: '/Site/src/assets/imagens/placeholder.png' ?>"
            alt="<?= htmlspecialchars($p['Nome']) ?>"
            class="w-full h-40 object-cover rounded mb-4"
          >

          <h3 class="text-xl font-semibold mb-2">
            <?= htmlspecialchars($p['Nome']) ?>
          </h3>

          <span class="text-lg font-bold text-red-500 mb-4">
            €<?= number_format($p['Preço'], 2, ',', '.') ?>
          </span>

          <a
            href="/Site/src/pages/produto.php?id=<?= $p['IDProduto'] ?>"
            class="mt-auto text-red-500 font-semibold hover:text-red-700 transition"
          >
            Ver produto →
          </a>

        </div>
      <?php endforeach; ?>

    </div>

  </div>
</section>
<!-- /LANÇAMENTOS -->

    </div>
  </div>
</section>



    <script>
        // Simular tempo de carregamento (2 segundos)
        window.addEventListener("load", () => {
            setTimeout(() => {
                document.getElementById("loader").style.opacity = "0";
                setTimeout(() => {
                    document.getElementById("loader").style.display = "none";
                    document.getElementById("content").style.opacity = "1";
                }, 500);
            }, 1500);
        });
    </script>
    <script>


</script>
<script>
const searchToggle = document.getElementById('search-toggle');
const searchPanel = document.getElementById('search-panel');
const searchOverlay = document.getElementById('search-overlay');
const searchInput = document.getElementById('search-input');

function openSearch() {
  searchPanel.classList.remove('-translate-y-full');
  searchOverlay.classList.remove('opacity-0', 'pointer-events-none');
  setTimeout(() => searchInput.focus(), 300);
}

function closeSearch() {
  searchPanel.classList.add('-translate-y-full');
  searchOverlay.classList.add('opacity-0', 'pointer-events-none');
  searchInput.value = '';
}

searchToggle.addEventListener('click', () => { if (searchPanel.classList.contains('-translate-y-full')) { openSearch(); } else { closeSearch(); } });

// Fecha ao clicar fora
searchOverlay.addEventListener('click', closeSearch);

// Fecha com ESC
document.addEventListener('keydown', (e) => {
  if (e.key === 'Escape') {
    closeSearch();
  }
});
</script>
</body>

</html>