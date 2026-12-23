(function () {
    const toggleBtn = document.getElementById('sidebarToggle');
    const backdrop = document.getElementById('sidebarBackdrop');
    const body = document.body;

    if (!toggleBtn) return;

    const isMobile = () => window.innerWidth < 992;

    if (!isMobile() && localStorage.getItem('sipahang_sidebar_collapsed') === '1') {
        body.classList.add('sidebar-collapsed');
    }

    toggleBtn.addEventListener('click', function () {
        if (isMobile()) {
            body.classList.toggle('sidebar-mobile-open');
        } else {
            body.classList.toggle('sidebar-collapsed');
            localStorage.setItem(
                'sipahang_sidebar_collapsed',
                body.classList.contains('sidebar-collapsed') ? '1' : '0'
            );
        }
    });

    if (backdrop) {
        backdrop.addEventListener('click', function () {
            body.classList.remove('sidebar-mobile-open');
        });
    }

    window.addEventListener('resize', function () {
        if (!isMobile()) {
            body.classList.remove('sidebar-mobile-open');
        }
    });
})();

