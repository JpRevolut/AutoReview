
<?php
require "/var/www/autoreview-config/conexao.php";

$mensagem = "";
$edicao = null;

// CREATE e UPDATE
if (isset($_POST["cadastrar"]) || isset($_POST["atualizar"])) {

    $nome = trim($_POST["nome"]);
    $nota = $_POST["nota"];
    $marca_id = $_POST["marca_id"];

    if ($nome !== "" && is_numeric($nota) &&
        $nota >= 0 && $nota <= 10 && !empty($marca_id)) {

        if (isset($_POST["cadastrar"])) {

            $sql = "INSERT INTO carros (nome, nota, marca_id)
                    VALUES (?, ?, ?)";

            $stmt = $conexao->prepare($sql);
            $stmt->execute([$nome, $nota, $marca_id]);

        } else {

            $id = $_POST["id"];

            $sql = "UPDATE carros
                    SET nome = ?, nota = ?, marca_id = ?
                    WHERE id = ?";

            $stmt = $conexao->prepare($sql);
            $stmt->execute([$nome, $nota, $marca_id, $id]);
        }

        header("Location: carros.php");
        exit;

    } else {
        $mensagem = "Preencha os campos corretamente.";
    }
}

// DELETE - Excluir carro
if (isset($_POST["excluir"])) {

    $sql = "DELETE FROM carros WHERE id = ?";
    $stmt = $conexao->prepare($sql);
    $stmt->execute([$_POST["id"]]);

    header("Location: carros.php");
    exit;
}

// Buscar carro para edição
if (isset($_GET["editar"])) {

    $sql = "SELECT * FROM carros WHERE id = ?";
    $stmt = $conexao->prepare($sql);
    $stmt->execute([$_GET["editar"]]);

    $edicao = $stmt->fetch(PDO::FETCH_ASSOC);
}

// Buscar marcas cadastradas
$marcas = $conexao->query(
    "SELECT * FROM marcas ORDER BY nome"
)->fetchAll(PDO::FETCH_ASSOC);

// READ - Listar carros com suas marcas
$sql = "SELECT carros.*, marcas.nome AS marca
        FROM carros
        INNER JOIN marcas ON carros.marca_id = marcas.id
        ORDER BY carros.id";

$carros = $conexao->query($sql)->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Gerenciar Carros - AutoReview</title>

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

    <h2>Gerenciar Carros</h2>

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
                <?= $edicao ? "Editar Carro" : "Cadastrar Carro" ?>
            </h4>

            <form method="POST" action="carros.php">

                <?php if ($edicao): ?>
                    <input type="hidden" name="id"
                           value="<?= $edicao["id"] ?>">
                <?php endif; ?>

                <div class="mb-3">
                    <label class="form-label">Nome do carro</label>

                    <input type="text"
                           name="nome"
                           class="form-control"
                           maxlength="100"
                           value="<?= htmlspecialchars($edicao["nome"] ?? "") ?>"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nota</label>

                    <input type="number"
                           name="nota"
                           class="form-control"
                           min="0"
                           max="10"
                           step="0.1"
                           value="<?= $edicao["nota"] ?? "" ?>"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Marca</label>

                    <select name="marca_id"
                            class="form-select" required>

                        <option value="">Selecione uma marca</option>

                        <?php foreach ($marcas as $marca): ?>

                            <option value="<?= $marca["id"] ?>"
                                <?= ($edicao["marca_id"] ?? null) == $marca["id"] ? "selected" : "" ?>>

                                <?= htmlspecialchars($marca["nome"]) ?>

                            </option>

                        <?php endforeach; ?>

                    </select>
                </div>

                <?php if ($edicao): ?>

                    <button type="submit" name="atualizar"
                            class="btn btn-warning">
                        Atualizar
                    </button>

                    <a href="carros.php" class="btn btn-secondary">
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

    <h4>Carros cadastrados</h4>

    <table class="table table-bordered table-striped">

        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Carro</th>
                <th>Marca</th>
                <th>Nota</th>
                <th>Ações</th>
            </tr>
        </thead>

        <tbody>

            <?php foreach ($carros as $carro): ?>

                <tr>
                    <td><?= $carro["id"] ?></td>
                    <td><?= htmlspecialchars($carro["nome"]) ?></td>
                    <td><?= htmlspecialchars($carro["marca"]) ?></td>
                    <td><?= $carro["nota"] ?></td>

                    <td>
                        <a href="?editar=<?= $carro["id"] ?>"
                           class="btn btn-warning btn-sm">
                            Editar
                        </a>

                        <form method="POST"
                              action="carros.php"
                              class="d-inline"
                              onsubmit="return confirm('Deseja excluir este carro?')">

                            <input type="hidden" name="id"
                                   value="<?= $carro["id"] ?>">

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

