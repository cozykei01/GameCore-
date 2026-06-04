document.addEventListener('DOMContentLoaded', () => {
    const adminNavLinks = document.querySelectorAll('.js-admin-nav-link');
    adminNavLinks.forEach(link => {
        link.addEventListener('click', (e) => {
            // Remove active classes
            document.querySelectorAll('.admin-sidebar .menu-item').forEach(item => {
                item.classList.remove('active');
                const sq = item.querySelector('.bullet-square');
                if (sq) sq.classList.remove('filled');
            });

            // Set active
            const parentItem = link.closest('.menu-item');
            if (parentItem) {
                parentItem.classList.add('active');
                const sq = parentItem.querySelector('.bullet-square');
                if (sq) sq.classList.add('filled');
            }

            // Update path breadcrumb in navbar
            const linkText = link.querySelector('.link-text').textContent;
            const pathCurrent = document.getElementById('admin-path-current');
            if (pathCurrent) {
                pathCurrent.textContent = linkText;
            }

            if (typeof window.logTerminal === 'function') {
                window.logTerminal(`ADMIN DIRECT ROUTE LOADED: SYSTEM:/${linkText.toLowerCase()}`);
            }
        });
    });
});
