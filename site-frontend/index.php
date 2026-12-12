<?php
require "/var/www/autoreview-config/conexao.php";

$sql = "SELECT carros.nome, carros.nota, marcas.nome AS marca
        FROM carros
        INNER JOIN marcas ON carros.marca_id = marcas.id
        ORDER BY carros.nota DESC";

$carros = $conexao->query($sql)->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>AutoReview - Avaliações de Automóveis</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="style.css">
</head>

<body>

    <header>
        <h1>AutoReview</h1>
        <p>Avaliações de automóveis</p>
    </header>

    <main class="container py-5">

        <section class="text-center mb-5">
            <h2>Bem-vindo ao AutoReview!</h2>
            <p>Confira as avaliações dos automóveis cadastrados em nossa plataforma.</p>
        </section>

        <h3 class="mb-4">Automóveis avaliados</h3>

        <?php if (empty($carros)): ?>

            <div class="alert alert-info">
                Nenhum automóvel cadastrado.
            </div>

        <?php else: ?>

            <div class="row g-4">

                <?php foreach ($carros as $carro): ?>

                    <div class="col-md-6 col-lg-4">

                        <div class="card carro-card h-100 shadow-sm">

                            <div class="card-body">

                                <span class="badge bg-dark mb-3">
                                    <?= htmlspecialchars($carro["marca"]) ?>
                                </span>

                                <h4 class="card-title">
                                    <?= htmlspecialchars($carro["nome"]) ?>
                                </h4>

                                <p class="text-secondary">
                                    Avaliação do automóvel
                                </p>

                                <div class="nota">
                                    <?= number_format($carro["nota"], 1, ",", ".") ?>
                                    <small>/ 10</small>
                                </div>

                                <div class="progress mt-3">
                                    <div class="progress-bar bg-danger"
                                         role="progressbar"
                                         style="width: <?= $carro["nota"] * 10 ?>%"
                                         aria-valuenow="<?= $carro["nota"] ?>"
                                         aria-valuemin="0"
                                         aria-valuemax="10">
                                    </div>
                                </div>

                            </div>

                        </div>

                    </div>

                <?php endforeach; ?>

            </div>

        <?php endif; ?>

    </main>

    <footer>
        <p>AutoReview - 2026</p>
    </footer>

</body>
</html>
