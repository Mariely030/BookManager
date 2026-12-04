<?php
require_once __DIR__ . '/../../models/Titulo.php';

$titulo = new Titulo();

$id = $_GET['id'] ?? '';

if ($id != '') {
    $titulo->eliminar($id);
}

header("Location: index.php");
exit;
?>
