/**
 * Printova Global App UI & Theme Interactions
 */

// Theme Management Helper
const ThemeManager = {
    STORAGE_KEY: 'printova_theme',

    init() {
        this.applyTheme(this.getStoredTheme());
        this.updateButtons();

        // Listen for OS theme preference changes
        window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', (e) => {
            if (!localStorage.getItem(this.STORAGE_KEY)) {
                this.applyTheme(e.matches ? 'dark' : 'light');
                this.updateButtons();
            }
        });
    },

    getStoredTheme() {
        const stored = localStorage.getItem(this.STORAGE_KEY);
        if (stored === 'dark' || stored === 'light') {
            return stored;
        }
        return window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
    },

    applyTheme(theme) {
        if (theme === 'dark') {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    },

    toggle() {
        const isDark = document.documentElement.classList.contains('dark');
        const nextTheme = isDark ? 'light' : 'dark';
        localStorage.setItem(this.STORAGE_KEY, nextTheme);
        this.applyTheme(nextTheme);
        this.updateButtons();
    },

    updateButtons() {
        const isDark = document.documentElement.classList.contains('dark');
        document.querySelectorAll('.theme-toggle-btn').forEach(btn => {
            const darkIcon = btn.querySelector('.theme-icon-dark');
            const lightIcon = btn.querySelector('.theme-icon-light');
            const label = btn.querySelector('.theme-label-text');

            if (isDark) {
                if (darkIcon) darkIcon.classList.remove('hidden');
                if (lightIcon) lightIcon.classList.add('hidden');
                if (label) label.textContent = 'الوضع النهاري';
            } else {
                if (darkIcon) darkIcon.classList.add('hidden');
                if (lightIcon) lightIcon.classList.remove('hidden');
                if (label) label.textContent = 'الوضع الليلي';
            }
        });
    }
};

// Initialize Theme Immediately
ThemeManager.init();

document.addEventListener('DOMContentLoaded', () => {
    // Re-sync theme buttons on DOM ready
    ThemeManager.updateButtons();

    // Attach click handlers to all theme toggle buttons
    document.querySelectorAll('.theme-toggle-btn').forEach(btn => {
        btn.addEventListener('click', (e) => {
            e.preventDefault();
            ThemeManager.toggle();
        });
    });

    // Mobile Menu Toggle
    const menuBtn = document.getElementById('mobile-menu-btn');
    const mobileMenu = document.getElementById('mobile-menu');
    if (menuBtn && mobileMenu) {
        menuBtn.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });
    }

    // Flash Alert Dismiss
    document.querySelectorAll('.alert-dismiss-btn').forEach(btn => {
        btn.addEventListener('click', (e) => {
            const alert = e.target.closest('.alert-box');
            if (alert) {
                alert.style.opacity = '0';
                alert.style.transform = 'translateY(-10px)';
                setTimeout(() => alert.remove(), 200);
            }
        });
    });

    // Auto dismiss flash after 6 seconds
    setTimeout(() => {
        document.querySelectorAll('.alert-auto-dismiss').forEach(alert => {
            alert.style.opacity = '0';
            alert.style.transform = 'translateY(-10px)';
            setTimeout(() => alert.remove(), 200);
        });
    }, 6000);
});

// Expose ThemeManager globally
window.ThemeManager = ThemeManager;
