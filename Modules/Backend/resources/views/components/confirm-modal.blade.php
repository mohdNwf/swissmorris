<!-- Global Confirm Modal Component -->
<div class="modal fade" id="confirmModal" tabindex="-1" aria-labelledby="confirmModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content" style="border-radius: 16px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.15);">
            <div class="modal-header border-bottom-0 pb-0" style="padding: 20px 24px;">
                <h5 class="modal-title fw-bold text-dark fs-16px" id="confirmModalLabel">{{ 'Confirm Action' }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center" style="padding: 24px;">
                <p class="mb-4 text-secondary fs-14px">{{ 'Are you sure you want to perform this action? This cannot be undone.' }}</p>
                <div class="d-flex justify-content-center gap-2">
                    <button type="button" class="btn btn-light px-3 py-2 fs-13px fw-semibold" style="border-radius: 8px;" data-bs-dismiss="modal">{{ 'Cancel' }}</button>
                    <a href="#" id="confirmModalDeleteBtn" class="btn btn-danger px-3 py-2 fs-13px fw-semibold" style="border-radius: 8px;">{{ 'Confirm' }}</a>
                </div>
            </div>
        </div>
    </div>
</div>
