<div class="modal-overlay" id="deleteConfirmModal" onclick="closeDeleteModalOnOverlay(event)">
    <div class="modal delete-confirm-modal" role="dialog" aria-modal="true" aria-labelledby="deleteModalTitle">
        <div class="delete-modal-body">
            <div class="delete-icon-ring">
                <div class="delete-icon">
                    <i class="ti ti-trash"></i>
                </div>
            </div>
            <h3 class="delete-confirm-title" id="deleteModalTitle">Konfirmasi Hapus</h3>
            <p class="delete-confirm-text" id="deleteModalText"></p>

            <div class="delete-preview-card" id="deletePreviewCard"></div>

            <div class="delete-warning-note">
                <i class="ti ti-alert-triangle"></i>
                <span>Tindakan ini bersifat permanen dan tidak dapat dibatalkan.</span>
            </div>
        </div>
        <div class="modal-footer delete-modal-footer">
            <button type="button" class="btn-modal-cancel" onclick="closeDeleteModal()">
                <i class="ti ti-x"></i> Batal
            </button>
            <button type="button" class="btn-delete" id="deleteConfirmBtn">
                <i class="ti ti-trash"></i> Ya, Hapus
            </button>
        </div>
    </div>
</div>
