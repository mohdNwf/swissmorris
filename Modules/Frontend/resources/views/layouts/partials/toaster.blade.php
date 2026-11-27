@if (session('success') || session('error'))
    <div class="toast-container position-fixed top-0 end-0 p-4 site-toast-container">
        <div id="flashToast" class="toast site-toast {{ session('success') ? 'site-toast--success' : 'site-toast--error' }}"
            role="alert" aria-live="assertive" aria-atomic="true" data-bs-delay="4000">
            <div class="d-flex py-2">
                <div class="toast-body">{{ session('success') ?? session('error') }}</div>
                <button type="button" class="btn-close btn-close-white me-3 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        </div>
    </div>
@endif
