<div class="mb-4">
    <h4 class="mb-3">Buscar Producto por ID</h4>
    <form action="indexProy1.php" method="GET" class="row g-2 align-items-center">
        <input type="hidden" name="action" value="view">
        <div class="col-auto">
            <label class="visually-hidden" for="searchId">ID</label>
            <input id="searchId" type="number" name="id" class="form-control" placeholder="ID" required>
        </div>
        <div class="col-auto">
            <button type="submit" class="btn btn-outline-primary">Buscar</button>
        </div>
    </form>
</div>

<?php if (isset($producto) && $producto): ?>
    <div class="card mb-3">
        <div class="card-header">Detalles del Producto</div>
        <div class="card-body">
            <p class="mb-1"><strong>ID:</strong> <?php echo htmlspecialchars($producto['id'], ENT_QUOTES, 'UTF-8'); ?></p>
            <p class="mb-1"><strong>Nombre:</strong> <?php echo htmlspecialchars($producto['nombre'], ENT_QUOTES, 'UTF-8'); ?></p>
            <p class="mb-1"><strong>Tipo:</strong> <?php echo htmlspecialchars($producto['tipo'], ENT_QUOTES, 'UTF-8'); ?></p>
            <p class="mb-1"><strong>Descripción:</strong> <?php echo htmlspecialchars($producto['descripcion'], ENT_QUOTES, 'UTF-8'); ?></p>
            <p class="mb-0"><strong>Precio:</strong> $<?php echo htmlspecialchars($producto['precio'], ENT_QUOTES, 'UTF-8'); ?></p>
        </div>
    </div>
<?php elseif (isset($producto)): ?>
    <div class="alert alert-warning">Producto no encontrado.</div>
<?php endif; ?>
