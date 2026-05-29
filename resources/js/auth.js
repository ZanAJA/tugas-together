document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('[data-password-toggle]').forEach(function (btn) {
        const targetId = btn.getAttribute('data-password-toggle');
        const input = document.getElementById(targetId);
        const iconShow = btn.querySelector('[data-icon-show]');
        const iconHide = btn.querySelector('[data-icon-hide]');
        if (!input) return;

        btn.addEventListener('click', function () {
            const isHidden = input.type === 'password';
            input.type = isHidden ? 'text' : 'password';
            if (iconShow && iconHide) {
                iconShow.style.display = isHidden ? 'none' : '';
                iconHide.style.display = isHidden ? '' : 'none';
            }
            btn.setAttribute('aria-label', isHidden ? 'Sembunyikan password' : 'Tampilkan password');
        });
    });
});
