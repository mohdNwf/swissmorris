@if (session('success') || session('error'))
                    <div class="toast-container position-fixed top-0 end-0 p-4" style="z-index: 9999;">
                        <div id="flashToast" class="toast align-items-center text-white {{ session('success') ? 'bg-success' : 'bg-danger' }} border-0 shadow-lg" role="alert" aria-live="assertive" aria-atomic="true" data-bs-delay="4000" style="border-radius: 12px; backdrop-filter: blur(8px); background-color: {{ session('success') ? 'rgba(15, 118, 110, 0.95)' : 'rgba(220, 38, 38, 0.95)' }} !important;">
                            <div class="d-flex py-2">
                                <div class="toast-body d-flex align-items-center gap-3">
                                    <div class="bg-white rounded-circle p-1 d-inline-flex text-success" style="color: {{ session('success') ? 'var(--admin-primary) !important' : '#dc2626 !important' }}">
                                        <i class="bi {{ session('success') ? 'bi-check-lg' : 'bi-exclamation-lg' }} fs-5"></i>
                                    </div>
                                    <div>
                                        <div class="fw-bold" style="font-size: 14px;">{{ session('success') ? 'Success' : 'Error' }}</div>
                                        <div style="font-size: 13px; opacity: 0.9;">{{ session('success') ?? session('error') }}</div>
                                    </div>
                                </div>
                                <button type="button" class="btn-close btn-close-white me-3 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                            </div>
                        </div>
                    </div>
                    <script>
                        document.addEventListener('DOMContentLoaded', function() {
                            var toastEl = document.getElementById('flashToast');
                            if (toastEl) {
                                var toast = new bootstrap.Toast(toastEl);
                                toast.show();
                            }
                        });
                    </script>
                @endif