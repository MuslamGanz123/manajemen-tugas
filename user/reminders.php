<?php
require_once __DIR__ . '/../app/init.php';
require_once __DIR__ . '/../app/auth.php';
require_login();

$user_id = $_SESSION['user']['id'];

// Handle settings update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $volume = floatval($_POST['volume'] ?? 0.5);
    $enableSound = isset($_POST['enable_sound']) ? 1 : 0;
    $enableNotifications = isset($_POST['enable_notifications']) ? 1 : 0;
    
    // Store in session for now (could be database in production)
    $_SESSION['reminder_settings'] = [
        'volume' => $volume,
        'enable_sound' => $enableSound,
        'enable_notifications' => $enableNotifications
    ];
    
    $success = 'Settings saved successfully!';
}

$settings = $_SESSION['reminder_settings'] ?? [
    'volume' => 0.5,
    'enable_sound' => 1,
    'enable_notifications' => 1
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reminder Settings - Task Manager</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body class="bg-gradient-to-br from-indigo-500 via-purple-500 to-pink-500 min-h-screen">
    <div class="container mx-auto px-4 py-6 max-w-4xl">
        
        <!-- Header -->
        <header class="glass rounded-2xl shadow-2xl p-6 mb-6">
            <div class="flex justify-between items-center flex-wrap gap-4">
                <div>
                    <h1 class="text-3xl font-bold text-gray-800 flex items-center gap-3">
                        <div class="bg-orange-500 text-white w-12 h-12 rounded-xl flex items-center justify-center text-2xl">
                            🔔
                        </div>
                        Reminder Settings
                    </h1>
                    <p class="text-gray-600 mt-1">Configure your notification preferences</p>
                </div>
                <a href="/user/index.php" class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-6 py-3 rounded-lg font-semibold transition-all">
                    ← Dashboard
                </a>
            </div>
        </header>

        <?php if (isset($success)): ?>
        <div class="bg-green-100 border-l-4 border-green-500 text-green-900 p-4 rounded-lg mb-6 animate-slide-in">
            <strong>✅ Success:</strong> <?= htmlspecialchars($success) ?>
        </div>
        <?php endif; ?>

        <!-- Settings Form -->
        <div class="glass rounded-2xl shadow-2xl overflow-hidden">
            <div class="bg-gradient-to-r from-orange-500 to-red-500 text-white p-6">
                <h2 class="text-2xl font-bold">⚙️ Notification Preferences</h2>
                <p class="opacity-90 mt-1">Customize how you receive task reminders</p>
            </div>

            <div class="p-8">
                <form method="post" class="space-y-8">
                    
                    <!-- Enable Notifications -->
                    <div class="bg-gray-50 border-2 border-gray-200 rounded-lg p-6">
                        <div class="flex items-start gap-4">
                            <input 
                                type="checkbox" 
                                id="enable_notifications" 
                                name="enable_notifications" 
                                class="w-6 h-6 text-blue-500 rounded focus:ring-2 focus:ring-blue-200 mt-1"
                                <?= $settings['enable_notifications'] ? 'checked' : '' ?>
                            >
                            <div class="flex-1">
                                <label for="enable_notifications" class="text-lg font-bold text-gray-800 cursor-pointer">
                                    Enable Browser Notifications
                                </label>
                                <p class="text-gray-600 mt-1">Receive popup notifications when tasks are due</p>
                            </div>
                        </div>
                    </div>

                    <!-- Enable Sound -->
                    <div class="bg-gray-50 border-2 border-gray-200 rounded-lg p-6">
                        <div class="flex items-start gap-4">
                            <input 
                                type="checkbox" 
                                id="enable_sound" 
                                name="enable_sound" 
                                class="w-6 h-6 text-blue-500 rounded focus:ring-2 focus:ring-blue-200 mt-1"
                                <?= $settings['enable_sound'] ? 'checked' : '' ?>
                            >
                            <div class="flex-1">
                                <label for="enable_sound" class="text-lg font-bold text-gray-800 cursor-pointer">
                                    Enable Sound Alerts
                                </label>
                                <p class="text-gray-600 mt-1">Play a sound when reminders trigger</p>
                            </div>
                        </div>
                    </div>

                    <!-- Volume Control -->
                    <div class="bg-gray-50 border-2 border-gray-200 rounded-lg p-6">
                        <label class="text-lg font-bold text-gray-800 block mb-4">
                            🔊 Notification Volume
                        </label>
                        <div class="flex items-center gap-4">
                            <span class="text-gray-600">🔇</span>
                            <input 
                                type="range" 
                                id="volume" 
                                name="volume" 
                                min="0" 
                                max="1" 
                                step="0.1" 
                                value="<?= $settings['volume'] ?>"
                                class="flex-1 h-2 bg-gray-300 rounded-lg appearance-none cursor-pointer"
                            >
                            <span class="text-gray-600">🔊</span>
                            <span id="volumeValue" class="font-bold text-blue-600 w-12 text-center"><?= round($settings['volume'] * 100) ?>%</span>
                        </div>
                        <button 
                            type="button" 
                            id="testSound" 
                            class="mt-4 bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg font-semibold transition-all"
                        >
                            🔊 Test Sound
                        </button>
                    </div>

                    <!-- Permission Status -->
                    <div class="bg-blue-50 border-2 border-blue-200 rounded-lg p-6">
                        <h3 class="text-lg font-bold text-gray-800 mb-3">📱 Permission Status</h3>
                        <div class="space-y-2">
                            <div class="flex justify-between items-center">
                                <span class="text-gray-700">Browser Notifications:</span>
                                <span id="notificationStatus" class="font-semibold">Checking...</span>
                            </div>
                            <button 
                                type="button" 
                                id="requestPermission" 
                                class="w-full bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg font-semibold transition-all hidden"
                            >
                                🔔 Enable Notifications
                            </button>
                        </div>
                    </div>

                    <!-- Save Button -->
                    <div class="flex gap-4 pt-6 border-t border-gray-200">
                        <a href="/user/index.php" class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-800 px-6 py-3 rounded-lg font-semibold text-center transition-all">
                            Cancel
                        </a>
                        <button type="submit" class="flex-1 bg-orange-500 hover:bg-orange-600 text-white px-6 py-3 rounded-lg font-semibold shadow-lg hover:shadow-xl transition-all">
                            💾 Save Settings
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Info Box -->
        <div class="glass rounded-2xl p-6 mt-6">
            <h3 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                <span>💡</span> About Reminders
            </h3>
            <div class="space-y-3 text-sm text-gray-700">
                <p>• Reminders are automatically created 1 hour before your task deadlines</p>
                <p>• Browser notifications work even when the tab is in the background</p>
                <p>• For mobile notifications, install this app as a PWA (Progressive Web App)</p>
                <p>• Sound alerts require the page to be open in your browser</p>
            </div>
        </div>
    </div>

    <script>
        // Volume slider
        const volumeSlider = document.getElementById('volume');
        const volumeValue = document.getElementById('volumeValue');
        
        volumeSlider.addEventListener('input', function() {
            const value = Math.round(this.value * 100);
            volumeValue.textContent = value + '%';
            localStorage.setItem('notificationVolume', this.value);
        });

        // Test sound
        document.getElementById('testSound').addEventListener('click', function() {
            const audio = new Audio('/assets/sounds/notification.mp3');
            audio.volume = parseFloat(volumeSlider.value);
            audio.play().catch(err => {
                alert('Sound file not found. Please add notification.mp3 to /assets/sounds/');
            });
        });

        // Check notification permission
        function checkNotificationPermission() {
            const statusEl = document.getElementById('notificationStatus');
            const requestBtn = document.getElementById('requestPermission');
            
            if (!('Notification' in window)) {
                statusEl.textContent = '❌ Not Supported';
                statusEl.className = 'font-semibold text-red-600';
                return;
            }
            
            const permission = Notification.permission;
            
            if (permission === 'granted') {
                statusEl.textContent = '✅ Enabled';
                statusEl.className = 'font-semibold text-green-600';
                requestBtn.classList.add('hidden');
            } else if (permission === 'denied') {
                statusEl.textContent = '❌ Blocked';
                statusEl.className = 'font-semibold text-red-600';
                requestBtn.classList.add('hidden');
            } else {
                statusEl.textContent = '⚠️ Not Enabled';
                statusEl.className = 'font-semibold text-yellow-600';
                requestBtn.classList.remove('hidden');
            }
        }

        // Request permission
        document.getElementById('requestPermission').addEventListener('click', async function() {
            const permission = await Notification.requestPermission();
            checkNotificationPermission();
            
            if (permission === 'granted') {
                new Notification('Task Manager', {
                    body: 'Notifications enabled successfully!',
                    icon: '/assets/icons/icon-192x192.png'
                });
            }
        });

        // Initialize
        checkNotificationPermission();
    </script>
</body>
</html>
