<?php

function set_flash($type, $message)
{
    $_SESSION['flash'] = [
        'type' => $type,
        'message' => $message
    ];
}

function flash()
{
    if (!isset($_SESSION['flash'])) {
        return;
    }

    $type = $_SESSION['flash']['type'];
    $message = $_SESSION['flash']['message'];

    $bg = 'bg-gradient-info';
    $icon = 'ni ni-bell-55';

    if ($type === 'success') {
        $bg = 'bg-gradient-success';
        $icon = 'ni ni-check-bold';
    } elseif ($type === 'danger') {
        $bg = 'bg-gradient-danger';
        $icon = 'ni ni-fat-remove';
    } elseif ($type === 'warning') {
        $bg = 'bg-gradient-warning';
        $icon = 'ni ni-notification-70';
    }

    echo '
    <div class="position-fixed top-0 end-0 p-3" style="z-index: 9999;">
        <div 
            id="flashToast"
            class="toast show ' . $bg . ' text-white border-0 shadow"
            role="alert"
            aria-live="assertive"
            aria-atomic="true"
        >
            <div class="toast-header bg-transparent text-white border-0">
                <i class="' . $icon . ' me-2 text-white"></i>
                <strong class="me-auto text-white">Notifikasi</strong>
                <button 
                    type="button" 
                    class="btn-close btn-close-white ms-2 mb-1" 
                    data-bs-dismiss="toast" 
                    aria-label="Close">
                </button>
            </div>

            <div class="toast-body text-white">
                ' . e($message) . '
            </div>
        </div>
    </div>

    <script>
        setTimeout(function () {
            const toastEl = document.getElementById("flashToast");

            if (toastEl) {
                toastEl.classList.remove("show");

                setTimeout(function () {
                    toastEl.remove();
                }, 500);
            }
        }, 3000);
    </script>
    ';

    unset($_SESSION['flash']);
}