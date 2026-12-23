document.addEventListener('DOMContentLoaded', function () {
    // Initialize Lucide icons
    if (typeof lucide !== 'undefined' && typeof lucide.createIcons === 'function') {
        lucide.createIcons();
    }

    // Bind delete confirmation buttons
    document.querySelectorAll('form[data-confirm-delete]').forEach(function (form) {
        form.addEventListener('submit', function (e) {
            e.preventDefault();
            const label = form.getAttribute('data-confirm-delete') || 'data ini';
            window.SiPahangNotify.confirmDelete(form, label);
        });
    });

    // Loading state for long-running modeling forms (prevent double submit)
    document.querySelectorAll('form[data-loading-submit]').forEach(function (form) {
        form.addEventListener('submit', function () {
            const btn = form.querySelector('button[type="submit"]');
            if (!btn) return;
            const text = form.getAttribute('data-loading-submit') || 'Memproses...';
            btn.disabled = true;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> ' + text;
        });
    });

    // Enable Bootstrap tooltips when sidebar collapsed
    if (typeof bootstrap !== 'undefined' && bootstrap.Tooltip) {
        document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(function (el) {
            new bootstrap.Tooltip(el);
        });
    }
});

