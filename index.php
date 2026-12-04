<?php
require_once 'models/Tienda.php';
require_once 'models/Titulo.php';

$tienda = new Tienda();
$titulo = new Titulo();

$totalTiendas = count($tienda->listar());
$totalTitulos = count($titulo->listar());

include 'includes/header.php';
?>

<div class="container mt-5">
    <div class="p-5 mb-4 bg-white rounded shadow">
        <h1 class="display-5 fw-bold">📚 Bienvenido a BookManager</h1>
        <p class="fs-5">
            Sistema de gestión de librería para administrar tiendas y títulos.
        </p>
    </div>

    <div class="row g-4">
        <div class="col-md-6">
            <div class="card shadow border-0">
                <div class="card-body text-center p-4">
                    <h2>Tiendas</h2>
                    <h1 class="text-primary"><?= $totalTiendas ?></h1>
                    <p>Tiendas registradas en el sistema</p>
                    <a href="views/tiendas/index.php" class="btn btn-primary">
                        Administrar tiendas
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card shadow border-0">
                <div class="card-body text-center p-4">
                    <h2> Títulos</h2>
                    <h1 class="text-success"><?= $totalTitulos ?></h1>
                    <p>Títulos registrados en el sistema</p>
                    <a href="views/titulos/index.php" class="btn btn-success">
                        Administrar títulos
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
