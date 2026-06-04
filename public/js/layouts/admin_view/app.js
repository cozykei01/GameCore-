document.addEventListener('DOMContentLoaded', () => {
    // Interactive Nav hover and click audio
    document.querySelectorAll('[data-sound="hover"]').forEach(el => {
        el.addEventListener('mouseenter', () => {
            if (typeof window.playSfx === 'function') {
                window.playSfx('hover');
            }
        });
    });

    document.querySelectorAll('.js-admin-nav-link').forEach(el => {
        el.addEventListener('click', () => {
            if (typeof window.playSfx === 'function') {
                window.playSfx('click');
            }
        });
    });
});
