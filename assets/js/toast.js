// Toast Notification System
class ToastManager {
    constructor() {
        this.container = this.createContainer();
    }

    createContainer() {
        let container = document.getElementById('toast-container');
        if (!container) {
            container = document.createElement('div');
            container.id = 'toast-container';
            container.className = 'fixed top-4 right-4 z-50 space-y-3';
            document.body.appendChild(container);
        }
        return container;
    }

    show(message, type = 'info', duration = 3000) {
        const toast = document.createElement('div');
        toast.className = `toast-item animate-slide-in shadow-lg rounded-lg p-4 min-w-[300px] max-w-md ${this.getTypeClass(type)}`;
        
        const icon = this.getIcon(type);
        
        toast.innerHTML = `
            <div class="flex items-center gap-3">
                <div class="text-2xl">${icon}</div>
                <div class="flex-1">
                    <p class="font-semibold text-sm">${message}</p>
                </div>
                <button onclick="this.parentElement.parentElement.remove()" class="text-gray-500 hover:text-gray-700">
                    ✕
                </button>
            </div>
        `;
        
        this.container.appendChild(toast);
        
        // Auto remove after duration
        setTimeout(() => {
            toast.style.opacity = '0';
            toast.style.transform = 'translateX(100%)';
            setTimeout(() => toast.remove(), 300);
        }, duration);
    }

    getTypeClass(type) {
        const types = {
            success: 'bg-green-100 border-l-4 border-green-500 text-green-900',
            error: 'bg-red-100 border-l-4 border-red-500 text-red-900',
            warning: 'bg-yellow-100 border-l-4 border-yellow-500 text-yellow-900',
            info: 'bg-blue-100 border-l-4 border-blue-500 text-blue-900'
        };
        return types[type] || types.info;
    }

    getIcon(type) {
        const icons = {
            success: '✅',
            error: '❌',
            warning: '⚠️',
            info: 'ℹ️'
        };
        return icons[type] || icons.info;
    }

    success(message, duration) {
        this.show(message, 'success', duration);
    }

    error(message, duration) {
        this.show(message, 'error', duration);
    }

    warning(message, duration) {
        this.show(message, 'warning', duration);
    }

    info(message, duration) {
        this.show(message, 'info', duration);
    }
}

// Global toast instance
const toast = new ToastManager();
