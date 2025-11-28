<!-- Global modal for popups -->
<div class="modal fade" id="globalModal" tabindex="-1" aria-hidden="true">
	<div class="modal-dialog modal-dialog-centered">
		<div class="modal-content">
			<div class="modal-header" id="globalModalHeader">
				<h5 class="modal-title" id="globalModalTitle">Mensaje</h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<div class="modal-body" id="globalModalBody"></div>
			<div class="modal-footer">
				<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
			</div>
		</div>
	</div>
</div>

<!-- Confirm modal for destructive actions -->
<div class="modal fade" id="confirmModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-warning text-dark">
        <h5 class="modal-title">Confirmar acción</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body" id="confirmModalBody">¿Estás seguro?</div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
        <a href="#" id="confirmModalYes" class="btn btn-danger">Eliminar</a>
      </div>
    </div>
  </div>
</div>

<script>
// Utility to show the global modal with a title and message. type: 'success'|'error'|'info'
function showGlobalModal(title, message, type) {
		var titleEl = document.getElementById('globalModalTitle');
		var bodyEl = document.getElementById('globalModalBody');
		var headerEl = document.getElementById('globalModalHeader');

		titleEl.textContent = title || 'Mensaje';
		bodyEl.innerHTML = message || '';

		// Reset header classes
		headerEl.className = 'modal-header';
		if (type === 'success') headerEl.classList.add('bg-success','text-white');
		else if (type === 'error') headerEl.classList.add('bg-danger','text-white');
		else if (type === 'info') headerEl.classList.add('bg-primary','text-white');

		var modal = new bootstrap.Modal(document.getElementById('globalModal'));
		modal.show();
}

// Show confirm modal and redirect to url if confirmed
function confirmAction(message, url, yesText) {
    var body = document.getElementById('confirmModalBody');
    var yesBtn = document.getElementById('confirmModalYes');
    body.textContent = message || '¿Confirmar?';
    yesBtn.textContent = yesText || 'Sí';
    yesBtn.href = url;
    var modal = new bootstrap.Modal(document.getElementById('confirmModal'));
    modal.show();
}

// On load, check URL params for message or error and show modal
(function() {
	try {
		var params = new URLSearchParams(window.location.search);
		if (params.has('message')) {
			var msg = params.get('message');
			showGlobalModal('Éxito', msg, 'success');
			// remove message param from URL without reloading
			params.delete('message');
			history.replaceState(null, '', window.location.pathname + (params.toString() ? ('?' + params.toString()) : ''));
		} else if (params.has('error')) {
			var err = params.get('error');
			showGlobalModal('Error', err, 'error');
			params.delete('error');
			history.replaceState(null, '', window.location.pathname + (params.toString() ? ('?' + params.toString()) : ''));
		}
	} catch (e) {
		// ignore if URL parsing fails
		console.error(e);
	}
})();
</script>

</body>
</html>
