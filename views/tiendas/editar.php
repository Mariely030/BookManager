<?php
require_once __DIR__ . '/../../models/Tienda.php';

$tienda = new Tienda();
$id = $_GET['id'] ?? '';

$datos = $tienda->buscar($id);

if (!$datos) {
    die("Tienda no encontrada.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $_POST['id_tienda'] = $id;

    if ($tienda->actualizar($_POST)) {
        header("Location: index.php");
        exit;
    }
}

include __DIR__ . '/../../includes/header.php';
?>

<div class="container mt-4">
    <div class="card shadow">
        <div class="card-header bg-warning">
            <h4>Editar Tienda</h4>
        </div>

        <div class="card-body">
            <form method="POST">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label>ID de tienda</label>
                        <input type="text" class="form-control" value="<?= htmlspecialchars($datos['id_tienda']) ?>" disabled>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Nombre</label>
                        <input type="text" name="nombre_tienda" class="form-control" value="<?= htmlspecialchars($datos['nombre_tienda']) ?>" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Dirección</label>
                        <input type="text" name="direcc_tienda" class="form-control" value="<?= htmlspecialchars($datos['direcc_tienda']) ?>" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Ciudad</label>
                        <input type="text" name="ciudad" class="form-control" value="<?= htmlspecialchars($datos['ciudad']) ?>" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Estado</label>
                        <input type="text" name="estado" class="form-control" value="<?= htmlspecialchars($datos['estado']) ?>" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>País</label>
                        <input type="text" name="pais" class="form-control" value="<?= htmlspecialchars($datos['pais']) ?>" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Código Postal</label>
                        <input type="text" name="cod_postal" class="form-control" value="<?= htmlspecialchars($datos['cod_postal']) ?>" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Términos</label>
                        <input type="text" name="terminos" class="form-control" value="<?= htmlspecialchars($datos['terminos']) ?>" required>
                    </div>
                </div>

                <button type="submit" class="btn btn-warning">Actualizar Tienda</button>
                <a href="index.php" class="btn btn-secondary">Cancelar</a>
            </form>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
