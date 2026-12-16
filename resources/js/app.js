import './bootstrap';

document.addEventListener('DOMContentLoaded', () => {
    const toggle = document.getElementById('mobile-menu-toggle');
    const nav = document.getElementById('mobile-nav');

    if (toggle && nav) {
        toggle.addEventListener('click', () => {
            const isHidden = nav.hasAttribute('hidden');
            if (isHidden) {
                nav.removeAttribute('hidden');
                toggle.setAttribute('aria-expanded', 'true');
            } else {
                nav.setAttribute('hidden', '');
                toggle.setAttribute('aria-expanded', 'false');
            }
        });
    }
});
