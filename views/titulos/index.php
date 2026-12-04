<?php
require_once __DIR__ . '/../../models/Titulo.php';

$titulo = new Titulo();
$titulos = $titulo->listar();

include __DIR__ . '/../../includes/header.php';
?>

<div class="container-fluid">
    <h1 class="h3 mb-4">Gestión de Títulos</h1>

    <a href="crear.php" class="btn btn-primary mb-3">+ Nuevo Título</a>

    <div class="card shadow">
        <div class="card-body table-responsive">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Título</th>
                        <th>Tipo</th>
                        <th>Publicador</th>
                        <th>Precio</th>
                        <th>Ventas</th>
                        <th>Fecha</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($titulos as $fila): ?>
                    <tr>
                        <td><?= htmlspecialchars($fila['id_titulo']) ?></td>
                        <td><?= htmlspecialchars($fila['titulo']) ?></td>
                        <td><?= htmlspecialchars($fila['tipo']) ?></td>
                        <td><?= htmlspecialchars($fila['nombre_pub']) ?></td>
                        <td><?= htmlspecialchars($fila['precio'] ?? '') ?></td>
                        <td><?= htmlspecialchars($fila['total_ventas'] ?? '') ?></td>
                        <td><?= htmlspecialchars($fila['fecha_pub']) ?></td>
                        <td>
                            <a href="editar.php?id=<?= urlencode($fila['id_titulo']) ?>" class="btn btn-warning btn-sm">Editar</a>
                            <a href="eliminar.php?id=<?= urlencode($fila['id_titulo']) ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar este título?')">Eliminar</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
