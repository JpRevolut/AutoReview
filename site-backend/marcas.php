
<?php
require "/var/www/autoreview-config/conexao.php";

$mensagem = "";
$edicao = null;

// CREATE - Cadastrar marca
if (isset($_POST["cadastrar"])) {
    $nome = trim($_POST["nome"]);

    if ($nome !== "") {
        $sql = "INSERT INTO marcas (nome) VALUES (?)";
        $stmt = $conexao->prepare($sql);
        $stmt->execute([$nome]);

        header("Location: marcas.php");
        exit;
    }
}

// UPDATE - Atualizar marca
if (isset($_POST["atualizar"])) {
    $id = $_POST["id"];
    $nome = trim($_POST["nome"]);

    if ($nome !== "") {
        $sql = "UPDATE marcas SET nome = ? WHERE id = ?";
        $stmt = $conexao->prepare($sql);
        $stmt->execute([$nome, $id]);

        header("Location: marcas.php");
        exit;
    }
}

// DELETE - Excluir marca
if (isset($_POST["excluir"])) {
    $id = $_POST["id"];

    try {
        $sql = "DELETE FROM marcas WHERE id = ?";
        $stmt = $conexao->prepare($sql);
        $stmt->execute([$id]);

        header("Location: marcas.php");
        exit;
    } catch (PDOException $e) {
        $mensagem = "Não foi possível excluir a marca. Verifique se existem carros vinculados a ela.";
    }
}

// Buscar marca para edição
if (isset($_GET["editar"])) {
    $sql = "SELECT * FROM marcas WHERE id = ?";
    $stmt = $conexao->prepare($sql);
    $stmt->execute([$_GET["editar"]]);
    $edicao = $stmt->fetch(PDO::FETCH_ASSOC);
}

// READ - Listar marcas
$sql = "SELECT * FROM marcas ORDER BY id";
$marcas = $conexao->query($sql)->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciar Marcas - AutoReview</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="index.php">
            AutoReview - Administração
        </a>
    </div>
</nav>

<div class="container mt-4">

    <h2>Gerenciar Marcas</h2>

    <a href="index.php" class="btn btn-secondary mb-3">
        Voltar
    </a>

    <?php if ($mensagem): ?>
        <div class="alert alert-warning">
            <?= htmlspecialchars($mensagem) ?>
        </div>
    <?php endif; ?>

    <div class="card mb-4">
        <div class="card-body">

            <h4>
                <?= $edicao ? "Editar Marca" : "Cadastrar Marca" ?>
            </h4>

            <form method="POST" action="marcas.php">

                <?php if ($edicao): ?>
                    <input type="hidden" name="id"
                        value="<?= $edicao["id"] ?>">
                <?php endif; ?>

                <div class="mb-3">
                    <label class="form-label">Nome da marca</label>

                    <input type="text"
                           name="nome"
                           class="form-control"
                           maxlength="100"
                           value="<?= htmlspecialchars($edicao["nome"] ?? "") ?>"
                           required>
                </div>

                <?php if ($edicao): ?>

                    <button type="submit" name="atualizar"
                            class="btn btn-warning">
                        Atualizar
                    </button>

                    <a href="marcas.php" class="btn btn-secondary">
                        Cancelar
                    </a>

                <?php else: ?>

                    <button type="submit" name="cadastrar"
                            class="btn btn-success">
                        Cadastrar
                    </button>

                <?php endif; ?>

            </form>
        </div>
    </div>

    <h4>Marcas cadastradas</h4>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Nome</th>
                <th>Ações</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($marcas as $marca): ?>

                <tr>
                    <td><?= $marca["id"] ?></td>

                    <td><?= htmlspecialchars($marca["nome"]) ?></td>

                    <td>
                        <a href="?editar=<?= $marca["id"] ?>"
                           class="btn btn-warning btn-sm">
                            Editar
                        </a>

                        <form method="POST" class="d-inline"
                              action="marcas.php"
                              onsubmit="return confirm('Deseja excluir esta marca?')">

                            <input type="hidden" name="id"
                                   value="<?= $marca["id"] ?>">

                            <button type="submit" name="excluir"
                                    class="btn btn-danger btn-sm">
                                Excluir
                            </button>

                        </form>
                    </td>
                </tr>

            <?php endforeach; ?>
        </tbody>
    </table>

</div>

</body>
</html>

