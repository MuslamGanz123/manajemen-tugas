// Notification and Reminder System
class TaskNotificationManager {
    constructor() {
        this.checkInterval = 60000; // Check every minute
        this.audio = new Audio('/assets/sounds/notification.mp3');
        this.init();
    }

    async init() {
        // Request notification permission
        if ('Notification' in window && Notification.permission === 'default') {
            await Notification.requestPermission();
        }

        // Start checking for reminders
        this.startReminderCheck();

        // Register service worker for PWA
        if ('serviceWorker' in navigator) {
            navigator.serviceWorker.register('/service-worker.js')
                .then(reg => console.log('Service Worker registered', reg))
                .catch(err => console.log('Service Worker registration failed', err));
        }
    }

    startReminderCheck() {
        setInterval(() => {
            this.checkReminders();
            this.checkStartTimes();
        }, this.checkInterval);
        
        // Check immediately on load
        this.checkReminders();
        this.checkStartTimes();
    }

    async checkReminders() {
        try {
            const response = await fetch('/api/check-reminders.php');
            const data = await response.json();
            
            if (data.reminders && data.reminders.length > 0) {
                data.reminders.forEach(reminder => {
                    this.showNotification(reminder);
                    this.playSound();
                });
            }
        } catch (error) {
            console.error('Error checking reminders:', error);
        }
    }

    async checkStartTimes() {
        try {
            const response = await fetch('/api/check-start-times.php');
            const data = await response.json();
            
            if (data.notifications && data.notifications.length > 0) {
                data.notifications.forEach(notification => {
                    this.showStartNotification(notification);
                    this.playSound();
                    // Show toast notification
                    if (typeof toast !== 'undefined') {
                        toast.info('Time to start working on: ' + notification.body, 5000);
                    }
                });
            }
        } catch (error) {
            console.error('Error checking start times:', error);
        }
    }

    showStartNotification(notification) {
        if ('Notification' in window && Notification.permission === 'granted') {
            const notif = new Notification(notification.title, {
                body: notification.body,
                icon: '/assets/icons/icon-192x192.png',
                badge: '/assets/icons/icon-72x72.png',
                tag: 'start-time-' + notification.id,
                requireInteraction: true,
                vibrate: [200, 100, 200, 100, 200]
            });

            notif.onclick = function() {
                window.focus();
                window.location.href = '/user/edit.php?id=' + notification.id;
                notif.close();
            };
        }
    }

    showNotification(reminder) {
        if ('Notification' in window && Notification.permission === 'granted') {
            const notification = new Notification('Task Reminder', {
                body: reminder.title,
                icon: '/assets/icons/icon-192x192.png',
                badge: '/assets/icons/icon-72x72.png',
                tag: 'task-reminder-' + reminder.id,
                requireInteraction: true,
                vibrate: [200, 100, 200]
            });

            notification.onclick = function() {
                window.focus();
                window.location.href = '/user/edit.php?id=' + reminder.task_id;
                notification.close();
            };
        }
    }

    playSound() {
        const volume = localStorage.getItem('notificationVolume') || 0.5;
        this.audio.volume = parseFloat(volume);
        this.audio.play().catch(err => console.log('Audio play failed:', err));
    }
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', () => {
    const notificationManager = new TaskNotificationManager();
    
    // PWA Install prompt
    let deferredPrompt;
    window.addEventListener('beforeinstallprompt', (e) => {
        e.preventDefault();
        deferredPrompt = e;
        
        // Show install button
        const installBtn = document.getElementById('install-btn');
        if (installBtn) {
            installBtn.style.display = 'block';
            installBtn.addEventListener('click', async () => {
                deferredPrompt.prompt();
                const { outcome } = await deferredPrompt.userChoice;
                console.log(`User response: ${outcome}`);
                deferredPrompt = null;
                installBtn.style.display = 'none';
            });
        }
    });
});
