<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
require_once __DIR__ . '/../../models/Tienda.php';

$tienda = new Tienda();
$tiendas = $tienda->listar();

include __DIR__ . '/../../includes/header.php';
?>

<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Gestión de Tiendas</h1>

    <a href="crear.php" class="btn btn-primary mb-3">
        + Nueva Tienda
    </a>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Listado de Tiendas</h6>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Dirección</th>
                            <th>Ciudad</th>
                            <th>Estado</th>
                            <th>País</th>
                            <th>Código Postal</th>
                            <th>Términos</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($tiendas as $fila): ?>
                        <tr>
                            <td><?= htmlspecialchars($fila['id_tienda']) ?></td>
                            <td><?= htmlspecialchars($fila['nombre_tienda']) ?></td>
                            <td><?= htmlspecialchars($fila['direcc_tienda']) ?></td>
                            <td><?= htmlspecialchars($fila['ciudad']) ?></td>
                            <td><?= htmlspecialchars($fila['estado']) ?></td>
                            <td><?= htmlspecialchars($fila['pais']) ?></td>
                            <td><?= htmlspecialchars($fila['cod_postal']) ?></td>
                            <td><?= htmlspecialchars($fila['terminos']) ?></td>
                            <td>
                                <a href="editar.php?id=<?= urlencode($fila['id_tienda']) ?>" class="btn btn-warning btn-sm">Editar</a>
                                <a href="eliminar.php?id=<?= urlencode($fila['id_tienda']) ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Deseas eliminar esta tienda?')">Eliminar</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
