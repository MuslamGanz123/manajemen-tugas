// Dark Mode Manager
class DarkModeManager {
    constructor() {
        this.darkModeKey = 'darkMode';
        this.init();
    }

    init() {
        // Check saved preference or system preference
        const savedMode = localStorage.getItem(this.darkModeKey);
        const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
        
        if (savedMode === 'dark' || (!savedMode && prefersDark)) {
            this.enableDarkMode();
        }

        // Listen for system theme changes
        window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', (e) => {
            if (!localStorage.getItem(this.darkModeKey)) {
                e.matches ? this.enableDarkMode() : this.disableDarkMode();
            }
        });

        // Create toggle button
        this.createToggleButton();
    }

    enableDarkMode() {
        document.documentElement.classList.add('dark');
        document.body.classList.add('dark');
        localStorage.setItem(this.darkModeKey, 'dark');
    }

    disableDarkMode() {
        document.documentElement.classList.remove('dark');
        document.body.classList.remove('dark');
        localStorage.setItem(this.darkModeKey, 'light');
    }

    toggle() {
        if (document.documentElement.classList.contains('dark')) {
            this.disableDarkMode();
        } else {
            this.enableDarkMode();
        }
    }

    createToggleButton() {
        const button = document.createElement('button');
        button.id = 'darkModeToggle';
        button.innerHTML = document.documentElement.classList.contains('dark') ? '☀️' : '🌙';
        button.setAttribute('aria-label', 'Toggle dark mode');
        button.addEventListener('click', () => {
            this.toggle();
            button.innerHTML = document.documentElement.classList.contains('dark') ? '☀️' : '🌙';
        });
        document.body.appendChild(button);
    }
}

// Initialize dark mode on page load
document.addEventListener('DOMContentLoaded', () => {
    new DarkModeManager();
});
