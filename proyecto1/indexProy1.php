<?php
require_once 'controlador/ProductoController.php';
// Página de bienvenida al curso
// Muestra información básica del servidor y la hora actual.
// Archivo: proyecto1/indexProy1.php

// Ajuste de zona horaria si no está definida en el servidor
if (!ini_get('date.timezone')) {
	date_default_timezone_set('UTC');
}

$now = date('Y-m-d H:i:s');
$server = isset($_SERVER['SERVER_NAME']) ? $_SERVER['SERVER_NAME'] : 'Servidor';
$phpv = PHP_VERSION;
echo "<script>console.log('Servicio del Proyecto1 echo con PHP. Levantado!');</script>";


$controller = new ProductoController();
$action = isset($_GET['action']) ? $_GET['action'] : 'index';
$id = isset($_GET['id']) ? $_GET['id'] : null;
switch ($action) {
    case 'create':
        $controller->create();
        break;
    case 'update':
        $controller->update();
        break;
    case 'delete':
        $controller->delete($id);
        break;
    case 'view':
        $producto = $controller->read($id);
        // Si no existe, redirigir mostrando popup de error
        if (!$producto) {
            header('Location: indexProy1.php?error=Producto no encontrado');
            exit;
        }
        include 'vista/header.php';
        include 'vista/view.php';
        include 'vista/footer.php';
        break;
    default:
        $controller->index();
        break;
}
?>

