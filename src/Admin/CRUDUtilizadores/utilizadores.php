<?php
require_once __DIR__ . '/../admin_only.php';
require_once __DIR__ . '/../../config/config.php';

$mensagem = null;

/* ===========================
   BUSCAR UTILIZADORES
   =========================== */
$sqlUtilizadores = "SELECT IDCliente, Nome, Email, NIF FROM utilizadores";
$stmtUtilizadores = $pdo->prepare($sqlUtilizadores);
$stmtUtilizadores->execute();
$Utilizadores = $stmtUtilizadores->fetchAll(PDO::FETCH_ASSOC);

/* ===========================
   PROCESSAR FORMULÁRIOS
   =========================== */
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    try {

        if (!isset($_POST['acao'])) { // Adicionar
            $sql = "INSERT INTO utilizadores (Nome, Email, Password, Permissões, Telefone, NIF)
                    VALUES (:nome, :email, :password, :permissoes, :telefone, :nif)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':nome'       => $_POST['Nome'],
                ':email'      => $_POST['Email'],
                ':password'   => password_hash($_POST['Password'], PASSWORD_DEFAULT),
                ':permissoes' => $_POST['Permissões'],
                ':telefone'   => $_POST['Telefone'],
                ':nif'   => $_POST['NIF'],
            ]);
            $_SESSION['mensagem'] = ['tipo' => 'success', 'texto' => 'Utilizador adicionado com sucesso!'];
        }

        if (isset($_POST['acao']) && $_POST['acao'] === 'atualizar') {

            $stmt = $pdo->prepare("SELECT * FROM utilizadores WHERE IDCliente = ?");
            $stmt->execute([$_POST['IDCliente']]);
            $atual = $stmt->fetch(PDO::FETCH_ASSOC);

            $nome       = !empty($_POST['Nome'])       ? $_POST['Nome']       : $atual['Nome'];
            $email      = !empty($_POST['Email'])      ? $_POST['Email']      : $atual['Email'];
            $telefone   = !empty($_POST['Telefone'])   ? $_POST['Telefone']   : $atual['Telefone'];
            $permissoes = !empty($_POST['Permissões']) ? $_POST['Permissões'] : $atual['Permissões'];
            $nif = !empty($_POST['NIF']) ? $_POST['NIF'] : $atual['NIF'];

            $password = !empty($_POST['Password'])
                ? password_hash($_POST['Password'], PASSWORD_DEFAULT)
                : $atual['Password'];

            $sql = "UPDATE utilizadores SET
                        Nome = :nome,
                        Email = :email,
                        Password = :password,
                        Permissões = :permissoes,
                        Telefone = :telefone
                    WHERE IDCliente = :id";

            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':nome'       => $nome,
                ':email'      => $email,
                ':password'   => $password,
                ':permissoes' => $permissoes,
                ':telefone'   => $telefone,
                ':id'         => $_POST['IDCliente']
            ]);

            $_SESSION['mensagem'] = ['tipo' => 'update', 'texto' => 'Utilizador atualizado com sucesso!'];
        }

        if (isset($_POST['acao']) && $_POST['acao'] === 'eliminar') {
            $sql = "DELETE FROM utilizadores WHERE IDCliente = :id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([':id' => $_POST['IDCliente']]);
            $_SESSION['mensagem'] = ['tipo' => 'delete', 'texto' => 'Utilizador eliminado com sucesso!'];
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
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>L'Élégance de Jour - Gestão de Utilizadores</title>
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

<!-- ================= ADICIONAR ================= -->
<div class="bg-white p-8 rounded-lg shadow-lg max-w-md w-full animate-fade-in">
<h2 class="text-2xl font-bold text-center mb-6">Adicionar Utilizador</h2>

<form method="POST" class="space-y-4">

<div>
<label class="block text-sm font-medium text-gray-700">Nome</label>
<input type="text" name="Nome" required class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
</div>

<div>
<label class="block text-sm font-medium text-gray-700">Email</label>
<input type="email" name="Email" required class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
</div>

<div>
<label class="block text-sm font-medium text-gray-700">Password</label>
<input type="password" name="Password" required class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
</div>
<div>
<label class="block text-sm font-medium text-gray-700">NIF</label>
<input type="text" name="NIF" required class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
</div>
<div>
<label class="block text-sm font-medium text-gray-700">Permissões</label>
<select name="Permissões" required class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
<option value="">-- Selecionar --</option>
<option value="admin">Admin</option>
<option value="cliente">Cliente</option>
<option value="cliente">Funcionario</option>
</select>
</div>

<div>
<label class="block text-sm font-medium text-gray-700">Telefone</label>
<input type="text" name="Telefone" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
</div>

<button class="w-full flex justify-center py-2 px-4 rounded-md shadow-sm text-sm font-medium text-white bg-green-600 hover:bg-green-700">
Guardar
</button>

</form>
</div>

<!-- ================= ATUALIZAR ================= -->
<div class="bg-white p-8 rounded-lg shadow-lg max-w-md w-full animate-fade-in">
<h2 class="text-2xl font-bold text-center mb-6">Atualizar Utilizador</h2>

<form method="POST" class="space-y-4">
<input type="hidden" name="acao" value="atualizar">

<div>
<label class="block text-sm font-medium text-gray-700">Utilizador</label>
<select name="IDCliente" required class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
<option value="">-- Selecionar --</option>
<?php foreach ($Utilizadores as $u): ?>
<option value="<?= $u['IDCliente'] ?>">
<?= htmlspecialchars($u['Nome']) ?> - <?= htmlspecialchars($u['Email']) ?>
</option>
<?php endforeach; ?>
</select>
</div>

<div>
<label class="block text-sm font-medium text-gray-700">Novo Nome</label>
<input type="text" name="Nome" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
</div>

<div>
<label class="block text-sm font-medium text-gray-700">Novo Email</label>
<input type="email" name="Email" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
</div>

<div>
<label class="block text-sm font-medium text-gray-700">Nova Password</label>
<input type="password" name="Password" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
</div>

<div>
<label class="block text-sm font-medium text-gray-700">Permissões</label>
<select name="Permissões" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
<option value="">-- Selecionar --</option>
<option value="admin">Admin</option>
<option value="cliente">Cliente</option>
<option value="cliente">Funcionario</option>
</select>
</div>

<div>
<label class="block text-sm font-medium text-gray-700">Telefone</label>
<input type="text" name="Telefone" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
</div>

<button class="w-full flex justify-center py-2 px-4 rounded-md shadow-sm text-sm font-medium text-white bg-yellow-500 hover:bg-yellow-600">
Atualizar
</button>

</form>
</div>
<!-- ================= ELIMINAR ================= -->
<div class="bg-white p-8 rounded-lg shadow-lg max-w-md w-full animate-fade-in">

    <h2 class="text-2xl font-bold text-center mb-6">
        Eliminar Utilizador
    </h2>

    <form method="POST" class="space-y-4">
        <input type="hidden" name="acao" value="eliminar">
        <input type="hidden" name="IDCliente" id="IDCliente">

        <div>
            <label class="block text-sm font-medium text-gray-700">
                Utilizador
            </label>

            <input
                type="text"
                list="lista-utilizadores"
                id="utilizador_pesquisa"
                placeholder="Pesquisar por NIF, nome ou email..."
                required
                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm
                       focus:ring-indigo-500 focus:border-indigo-500"
            >

            <datalist id="lista-utilizadores">
                <?php foreach ($Utilizadores as $u): ?>
                    <option
                        data-id="<?= $u['IDCliente'] ?>"
                        value="<?= htmlspecialchars($u['NIF']) ?> - <?= htmlspecialchars($u['Nome']) ?> - <?= htmlspecialchars($u['Email']) ?>">
                    </option>
                <?php endforeach; ?>
            </datalist>
        </div>

        <button
            class="w-full flex justify-center py-2 px-4 rounded-md shadow-sm text-sm font-medium
                   text-white bg-red-600 hover:bg-red-700 transition">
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
<a href="/Site/src/Admin/Gerenciadores/gerenciadoresUtilizador.php" class="text-indigo-600 underline">← Voltar</a>
</div>




<script>
window.addEventListener('load', () => {
    document.getElementById('content').classList.remove('opacity-0');
});
</script>
<script>
document.getElementById('utilizador_pesquisa').addEventListener('input', function () {
    const input = this.value;
    const options = document.querySelectorAll('#lista-utilizadores option');
    const hiddenId = document.getElementById('IDCliente');

    hiddenId.value = '';

    options.forEach(option => {
        if (option.value === input) {
            hiddenId.value = option.dataset.id;
        }
    });
});
</script>

</body>
</html>
