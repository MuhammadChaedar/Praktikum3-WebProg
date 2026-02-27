// script.js
document.addEventListener('DOMContentLoaded', function () {
    // Logika untuk Auto-dismiss Toast
    var toastEl = document.getElementById('liveToast');
    if (toastEl) {
        var toast = new bootstrap.Toast(toastEl, { delay: 3000 });
        toast.show();
    }
});