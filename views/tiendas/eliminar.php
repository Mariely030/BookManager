<?php
require_once __DIR__ . '/../../models/Tienda.php';

$tienda = new Tienda();

$id = $_GET['id'] ?? '';

if ($id != '') {
    $tienda->eliminar($id);
}

header("Location: index.php");
exit;
?>
