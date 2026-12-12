<?php
require "/var/www/autoreview-config/conexao.php";

$totalMarcas = $conexao->query(
    "SELECT COUNT(*) FROM marcas"
)->fetchColumn();

$totalCarros = $conexao->query(
    "SELECT COUNT(*) FROM carros"
)->fetchColumn();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>AutoReview - Administração</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="style.css">
</head>

<body>

    <header>
        <h1>AutoReview</h1>
        <p>Painel Administrativo</p>
    </header>

    <main class="container py-5">

        <section class="text-center mb-5">
            <h2>Bem-vindo, administrador!</h2>
            <p>Gerencie as marcas e avaliações de automóveis.</p>
        </section>

        <div class="row g-4">

            <div class="col-md-6">
                <div class="card painel-card shadow-sm">
                    <div class="card-body">

                        <h3>Marcas</h3>

                        <div class="contador">
                            <?= $totalMarcas ?>
                        </div>

                        <p>Marcas cadastradas</p>

                        <a href="marcas.php" class="btn btn-danger">
                            Gerenciar Marcas
                        </a>

                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card painel-card shadow-sm">
                    <div class="card-body">

                        <h3>Automóveis</h3>

                        <div class="contador">
                            <?= $totalCarros ?>
                        </div>

                        <p>Automóveis cadastrados</p>

                        <a href="carros.php" class="btn btn-danger">
                            Gerenciar Carros
                        </a>

                    </div>
                </div>
            </div>

        </div>

        <div class="text-center mt-5">
            <a href="http://autoreview.com.br"
               target="_blank"
               rel="noopener"
               class="btn btn-dark">
                Visualizar site público
            </a>
        </div>

    </main>

    <footer>
        <p>AutoReview - Administração - 2026</p>
    </footer>

</body>
</html>
