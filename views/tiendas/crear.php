<?php
require_once __DIR__ . '/../../models/Tienda.php';

$tienda = new Tienda();
$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($tienda->crear($_POST)) {
        header("Location: index.php");
        exit;
    } else {
        $error = "No se pudo registrar la tienda.";
    }
}

include __DIR__ . '/../../includes/header.php';
?>

<div class="container mt-4">
    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h4>Nueva Tienda</h4>
        </div>

        <div class="card-body">
            <?php if ($error): ?>
                <div class="alert alert-danger"><?= $error ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label>ID de tienda</label>
                        <input type="text" name="id_tienda" class="form-control" maxlength="4" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Nombre</label>
                        <input type="text" name="nombre_tienda" class="form-control" maxlength="40" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Dirección</label>
                        <input type="text" name="direcc_tienda" class="form-control" maxlength="40" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Ciudad</label>
                        <input type="text" name="ciudad" class="form-control" maxlength="15" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Estado</label>
                        <input type="text" name="estado" class="form-control" maxlength="2" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>País</label>
                        <input type="text" name="pais" class="form-control" maxlength="3" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Código Postal</label>
                        <input type="text" name="cod_postal" class="form-control" maxlength="5" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Términos</label>
                        <input type="text" name="terminos" class="form-control" maxlength="6" required>
                    </div>
                </div>

                <button type="submit" class="btn btn-success">Guardar Tienda</button>
                <a href="index.php" class="btn btn-secondary">Cancelar</a>
            </form>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
