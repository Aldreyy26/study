self.addEventListener('install', function(e) {
    self.skipWaiting();
});

self.addEventListener('activate', function(e) {
    console.log('Service Worker Activated');
});

self.addEventListener('message', function(event) {
    const reminder = event.data;
    const reminderTime = new Date(reminder.time).getTime();
    const delay = reminderTime - Date.now();

    if (delay > 0) {
        setTimeout(() => {
            self.registration.showNotification(reminder.title, {
                body: reminder.body,
                icon: reminder.icon
            });
        }, delay);
    }
});
