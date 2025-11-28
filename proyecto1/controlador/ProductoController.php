<?php

require_once __DIR__ . '/../modelo/Producto.php';

class ProductoController {
    private $db;
    private $producto;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->producto = new Producto($this->db);
    }

    // Mostrar la vista principal
    public function index() {
        include __DIR__ . '/../vista/header.php';

        // Mostrar botón para abrir el formulario de registro.
        // El formulario solo se incluye si se accede con ?show=form
        echo '<div class="container"><div class="mb-3">';
        echo '<a href="indexProy1.php?show=form" class="btn btn-success">Registrar</a>';
        echo '</div></div>';

        if (isset($_GET['show']) && $_GET['show'] === 'form') {
            // Si se pasa un id en la query, obtener el producto para editar
            $producto = null;
            if (isset($_GET['id']) && is_numeric($_GET['id'])) {
                $producto = $this->read((int)$_GET['id']);
            }
            include __DIR__ . '/../vista/form.php';
        }

        include __DIR__ . '/../vista/view.php';
        include __DIR__ . '/../vista/list.php';
        include __DIR__ . '/../vista/footer.php';
    }

    // Crear producto
    public function create() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->producto->nombre = $_POST['nombre'];
            $this->producto->tipo = $_POST['tipo'];
            $this->producto->descripcion = $_POST['descripcion'];
            $this->producto->precio = $_POST['precio'];
            if ($this->producto->create()) {
                header('Location: indexProy1.php?message=Producto creado exitosamente');
            } else {
                header('Location: indexProy1.php?error=Error al crear producto');
            }
        }
    }

    // Leer un producto por ID
    public function read($id) {
        $this->producto->id = $id;
        $stmt = $this->producto->readOne();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Actualizar producto
    public function update() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->producto->id = $_POST['id'];
            $this->producto->nombre = $_POST['nombre'];
            $this->producto->tipo = $_POST['tipo'];
            $this->producto->descripcion = $_POST['descripcion'];
            $this->producto->precio = $_POST['precio'];
            if ($this->producto->update()) {
                header('Location: indexProy1.php?message=Producto actualizado exitosamente');
            } else {
                header('Location: indexProy1.php?error=Error al actualizar producto');
            }
        }
    }

    // Eliminar producto
    public function delete($id) {
        $this->producto->id = $id;
        if ($this->producto->delete()) {
            header('Location: indexProy1.php?message=Producto eliminado exitosamente');
        } else {
            header('Location: indexProy1.php?error=Error al eliminar producto');
        }
    }
}
?>
