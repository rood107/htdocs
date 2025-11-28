<h4 class="mb-3">Lista de Productos</h4>
<div class="table-responsive">
    <table class="table table-striped align-middle">
        <thead>
            <tr>
                <th scope="col">ID</th>
                <th scope="col">Nombre</th>
                <th scope="col">Tipo</th>
                <th scope="col">Descripción</th>
                <th scope="col">Precio</th>
                <th scope="col">Acciones</th>
            </tr>
        </thead>
        <tbody>
        <?php
        $database = new Database();
        $db = $database->getConnection();
        $producto = new Producto($db);
        $stmt = $producto->readAll();
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            echo '<tr>';
            echo '<td>' . htmlspecialchars($row['id'], ENT_QUOTES, 'UTF-8') . '</td>';
            echo '<td>' . htmlspecialchars($row['nombre'], ENT_QUOTES, 'UTF-8') . '</td>';
            echo '<td>' . htmlspecialchars($row['tipo'], ENT_QUOTES, 'UTF-8') . '</td>';
            echo '<td>' . htmlspecialchars($row['descripcion'], ENT_QUOTES, 'UTF-8') . '</td>';
            echo '<td>$' . htmlspecialchars($row['precio'], ENT_QUOTES, 'UTF-8') . '</td>';
            echo '<td>';
            // Update button
            echo '<a href="indexProy1.php?show=form&id=' . urlencode($row['id']) . '" class="btn btn-sm btn-outline-primary me-2">Actualizar</a>';
            // View button
            echo '<a href="indexProy1.php?action=view&id=' . urlencode($row['id']) . '" class="btn btn-sm btn-outline-secondary me-2">Ver</a>';
            echo "<a href=\"#\" class=\"btn btn-sm btn-danger\" onclick=\"confirmAction('¿Eliminar este producto?', 'indexProy1.php?action=delete&id=" . urlencode($row['id']) . "', 'Eliminar'); return false;\">Eliminar</a>";
            echo '</td>';
            echo '</tr>';
        }
        ?>
        </tbody>
    </table>
</div>
