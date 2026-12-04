<?php
require_once __DIR__ . '/../../models/Titulo.php';

$titulo = new Titulo();
$publicadores = $titulo->publicadores();
$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($titulo->crear($_POST)) {
        header("Location: index.php");
        exit;
    } else {
        $error = "No se pudo registrar el título.";
    }
}

include __DIR__ . '/../../includes/header.php';
?>

<div class="container mt-4">
    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h4>Nuevo Título</h4>
        </div>

        <div class="card-body">
            <?php if ($error): ?>
                <div class="alert alert-danger"><?= $error ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label>ID del título</label>
                        <input type="text" name="id_titulo" class="form-control" maxlength="6" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Nombre del título</label>
                        <input type="text" name="titulo" class="form-control" maxlength="60" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Tipo</label>
                        <input type="text" name="tipo" class="form-control" maxlength="15" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Publicador</label>
                        <select name="id_pub" class="form-select" required>
                            <option value="">Seleccionar publicador</option>
                            <?php foreach ($publicadores as $pub): ?>
                                <option value="<?= htmlspecialchars($pub['id_pub']) ?>">
                                    <?= htmlspecialchars($pub['nombre_pub']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label>Precio</label>
                        <input type="number" step="0.01" name="precio" class="form-control">
                    </div>

                    <div class="col-md-4 mb-3">
                        <label>Avance</label>
                        <input type="number" step="0.01" name="avance" class="form-control">
                    </div>

                    <div class="col-md-4 mb-3">
                        <label>Total de ventas</label>
                        <input type="number" name="total_ventas" class="form-control">
                    </div>

                    <div class="col-md-12 mb-3">
                        <label>Notas</label>
                        <textarea name="notas" class="form-control" maxlength="255" required></textarea>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Fecha de publicación</label>
                        <input type="date" name="fecha_pub" class="form-control" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Contrato</label>
                        <select name="contrato" class="form-select" required>
                            <option value="1">Sí</option>
                            <option value="0">No</option>
                        </select>
                    </div>
                </div>

                <button type="submit" class="btn btn-success">Guardar Título</button>
                <a href="index.php" class="btn btn-secondary">Cancelar</a>
            </form>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
