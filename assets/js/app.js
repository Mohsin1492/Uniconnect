const savedTheme = localStorage.getItem('uniconnect-theme');
if (savedTheme === 'dark' || savedTheme === 'light') {
    document.documentElement.dataset.theme = savedTheme;
}

document.addEventListener('DOMContentLoaded', () => {
    const menuToggle = document.querySelector('[data-menu-toggle]');
    const sidebar = document.querySelector('#main-sidebar');
    if (menuToggle && sidebar) {
        const backdrop = document.createElement('button');
        backdrop.type = 'button';
        backdrop.className = 'sidebar-backdrop';
        backdrop.setAttribute('aria-label', 'Close navigation menu');
        document.body.appendChild(backdrop);

        function setMenuOpen(isOpen) {
            document.body.classList.toggle('sidebar-open', isOpen);
            menuToggle.setAttribute('aria-expanded', String(isOpen));
            menuToggle.setAttribute('aria-label', isOpen ? 'Close navigation menu' : 'Open navigation menu');
            sidebar.setAttribute('aria-hidden', String(!isOpen));
        }

        menuToggle.addEventListener('click', () => {
            setMenuOpen(!document.body.classList.contains('sidebar-open'));
        });
        backdrop.addEventListener('click', () => setMenuOpen(false));
        sidebar.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', () => setMenuOpen(false));
        });
        document.addEventListener('keydown', event => {
            if (event.key === 'Escape') setMenuOpen(false);
        });
        setMenuOpen(false);
    }

    const themeToggle = document.querySelector('[data-theme-toggle]');
    if (themeToggle) {
        function updateThemeToggle() {
            const isDark = document.documentElement.dataset.theme === 'dark';
            themeToggle.textContent = isDark ? 'Light theme' : 'Dark theme';
            themeToggle.setAttribute('aria-label', `Switch to ${isDark ? 'light' : 'dark'} theme`);
            themeToggle.setAttribute('aria-pressed', String(isDark));
        }
        themeToggle.addEventListener('click', () => {
            const theme = document.documentElement.dataset.theme === 'dark' ? 'light' : 'dark';
            document.documentElement.dataset.theme = theme;
            localStorage.setItem('uniconnect-theme', theme);
            updateThemeToggle();
        });
        updateThemeToggle();
    }

    const role = document.getElementById('userRole');
    const studentNo = document.getElementById('studentNo');
    const employeeNo = document.getElementById('employeeNo');
    function updateRoleFields() {
        if (!role || !studentNo || !employeeNo) return;
        const isStudent = role.value === 'student';
        studentNo.classList.toggle('hidden', !isStudent);
        employeeNo.classList.toggle('hidden', isStudent);
    }
    if (role) {
        role.addEventListener('change', updateRoleFields);
        updateRoleFields();
    }
    const emailInput = document.querySelector('input[name="email"]');
    const passwordInput = document.querySelector('input[name="password"]');
    document.querySelectorAll('[data-demo-email]').forEach(button => {
        button.addEventListener('click', () => {
            if (!emailInput || !passwordInput) return;
            emailInput.value = button.dataset.demoEmail;
            passwordInput.value = button.dataset.demoPassword;
            document.querySelectorAll('[data-demo-email]').forEach(option => {
                option.setAttribute('aria-pressed', String(option === button));
            });
        });
    });
    document.querySelectorAll('[data-confirm]').forEach(form => {
        form.addEventListener('submit', event => {
            if (!confirm(form.dataset.confirm)) event.preventDefault();
        });
    });
});
