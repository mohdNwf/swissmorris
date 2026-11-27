<!-- Global Image Preview Modal Component -->
<div class="modal fade" id="globalImagePreviewModal" tabindex="-1" aria-labelledby="globalImagePreviewModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 16px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.15); overflow: hidden;">
            <div class="modal-header border-bottom pb-3" style="padding: 18px 24px;">
                <h5 class="modal-title fw-bold text-dark fs-16px" id="globalImagePreviewModalLabel"><i class="bi bi-image me-2 text-primary"></i>{{ 'Image Preview' }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center p-4" style="background: #f8fafc;">
                <img src="" id="globalImagePreviewTarget" class="img-fluid rounded border shadow-sm" style="max-height: 380px; object-fit: contain; background: #fff;">
            </div>
            <div class="modal-footer border-top py-2 px-4 d-flex justify-content-between align-items-center">
                <small class="text-muted">{{ 'Click outside or close to exit' }}</small>
                <button type="button" class="btn btn-secondary px-3 py-1 fs-13px fw-semibold" style="border-radius: 8px;" data-bs-dismiss="modal">{{ 'Close' }}</button>
            </div>
        </div>
    </div>
</div>
