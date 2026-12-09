import 'bootstrap';
import 'admin-lte';
import 'bootstrap-icons/font/bootstrap-icons.css';

document.addEventListener('DOMContentLoaded', () => {
    const sidebarToggle = document.querySelector('[data-widget="pushmenu"]');
    const appWrapper = document.querySelector('.app-wrapper');
    const sidebar = document.querySelector('.app-sidebar');
    const sidebarOverlay = document.querySelector('.sidebar-overlay');

    const setDrawer = (open) => {
        appWrapper?.classList.toggle('sidebar-open', open);
        sidebarToggle?.setAttribute('aria-expanded', String(open));
        sidebarOverlay?.classList.toggle('is-visible', open);
        if (window.innerWidth < 992) document.body.classList.toggle('drawer-open', open);
    };

    sidebarToggle?.addEventListener('click', () => setDrawer(!appWrapper?.classList.contains('sidebar-open')));
    sidebarOverlay?.addEventListener('click', () => setDrawer(false));
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && appWrapper?.classList.contains('sidebar-open')) {
            setDrawer(false);
            sidebarToggle?.focus();
        }
    });
    sidebar?.querySelectorAll('a').forEach((link) => link.addEventListener('click', () => {
        if (window.innerWidth < 992) setDrawer(false);
    }));
    window.addEventListener('resize', () => {
        if (window.innerWidth >= 992) {
            document.body.classList.remove('drawer-open');
            sidebarOverlay?.classList.remove('is-visible');
        }
    });

    document.querySelectorAll('.nav-group-toggle').forEach((toggle) => {
        toggle.addEventListener('click', () => {
            const list = document.getElementById(toggle.getAttribute('aria-controls'));
            const expanded = toggle.getAttribute('aria-expanded') === 'true';
            toggle.setAttribute('aria-expanded', String(!expanded));
            list?.classList.toggle('is-collapsed', expanded);
        });
    });
});
