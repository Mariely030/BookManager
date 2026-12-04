<?php
require_once __DIR__ . '/../../models/Titulo.php';

$titulo = new Titulo();
$id = $_GET['id'] ?? '';

$datos = $titulo->buscar($id);
$publicadores = $titulo->publicadores();

if (!$datos) {
    die("Título no encontrado.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $_POST['id_titulo'] = $id;

    if ($titulo->actualizar($_POST)) {
        header("Location: index.php");
        exit;
    }
}

include __DIR__ . '/../../includes/header.php';
?>

<div class="container mt-4">
    <div class="card shadow">
        <div class="card-header bg-warning">
            <h4>Editar Título</h4>
        </div>

        <div class="card-body">
            <form method="POST">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label>ID del título</label>
                        <input type="text" class="form-control"
                               value="<?= htmlspecialchars($datos['id_titulo']) ?>" disabled>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Nombre del título</label>
                        <input type="text" name="titulo" class="form-control"
                               value="<?= htmlspecialchars($datos['titulo']) ?>" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Tipo</label>
                        <input type="text" name="tipo" class="form-control"
                               value="<?= htmlspecialchars($datos['tipo']) ?>" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Publicador</label>
                        <select name="id_pub" class="form-select" required>
                            <?php foreach ($publicadores as $pub): ?>
                                <option value="<?= htmlspecialchars($pub['id_pub']) ?>"
                                    <?= $datos['id_pub'] == $pub['id_pub'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($pub['nombre_pub']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label>Precio</label>
                        <input type="number" step="0.01" name="precio" class="form-control"
                               value="<?= htmlspecialchars($datos['precio'] ?? '') ?>">
                    </div>

                    <div class="col-md-4 mb-3">
                        <label>Avance</label>
                        <input type="number" step="0.01" name="avance" class="form-control"
                               value="<?= htmlspecialchars($datos['avance'] ?? '') ?>">
                    </div>

                    <div class="col-md-4 mb-3">
                        <label>Total de ventas</label>
                        <input type="number" name="total_ventas" class="form-control"
                               value="<?= htmlspecialchars($datos['total_ventas'] ?? '') ?>">
                    </div>

                    <div class="col-md-12 mb-3">
                        <label>Notas</label>
                        <textarea name="notas" class="form-control" maxlength="255" required><?= htmlspecialchars($datos['notas']) ?></textarea>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Fecha de publicación</label>
                        <input type="date" name="fecha_pub" class="form-control"
                               value="<?= date('Y-m-d', strtotime($datos['fecha_pub'])) ?>" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Contrato</label>
                        <select name="contrato" class="form-select" required>
                            <option value="1" <?= $datos['contrato'] == '1' ? 'selected' : '' ?>>Sí</option>
                            <option value="0" <?= $datos['contrato'] == '0' ? 'selected' : '' ?>>No</option>
                        </select>
                    </div>
                </div>

                <button type="submit" class="btn btn-warning">Actualizar Título</button>
                <a href="index.php" class="btn btn-secondary">Cancelar</a>
            </form>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
