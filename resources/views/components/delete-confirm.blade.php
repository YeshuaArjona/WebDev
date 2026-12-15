<div class="modal fade" id="deleteConfirmModal" tabindex="-1" aria-labelledby="deleteConfirmTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-3">
            <div class="modal-body p-4">
                {{-- 1. Dialog title --}}
                <h5 class="fw-semibold mb-2" id="deleteConfirmTitle">Delete item?</h5>

                {{-- 2. Message --}}
                <p class="text-muted small mb-4" id="deleteConfirmMessage">
                    Are you sure you want to delete this item?
                </p>

                <div class="d-flex justify-content-end gap-2">
                    {{-- 3. Cancel button --}}
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                        Cancel
                    </button>

                    {{-- 4. Delete button (sends DELETE request) --}}
                    <form id="deleteConfirmForm" method="POST" action="">
                        @csrf
                        @method('DELETE')
                        <button type="submit" id="deleteConfirmSubmit" class="btn btn-danger">
                            Delete
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const modal = document.getElementById('deleteConfirmModal');
    if (!modal) return;

    modal.addEventListener('show.bs.modal', (event) => {
        const trigger = event.relatedTarget;
        if (!trigger) return;

        modal.querySelector('#deleteConfirmForm').action = trigger.dataset.action || '';
        modal.querySelector('#deleteConfirmTitle').textContent = trigger.dataset.title || 'Delete item?';
        modal.querySelector('#deleteConfirmMessage').textContent = trigger.dataset.message || '';
        modal.querySelector('#deleteConfirmSubmit').textContent = trigger.dataset.confirmText || 'Delete';
    });
});
</script>