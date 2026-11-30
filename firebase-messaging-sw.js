// Firebase Cloud Messaging Service Worker
// Sanggara Management System - Notifikasi Admin Jadwal Sewa Busana

importScripts('https://www.gstatic.com/firebasejs/10.7.1/firebase-app-compat.js');
importScripts('https://www.gstatic.com/firebasejs/10.7.1/firebase-messaging-compat.js');

// Konfigurasi Firebase dari Firebase Console
const firebaseConfig = {
  apiKey: "AIzaSyBb_5LmJysEFU7SL1AGRg_hzMqbkkzN5Zo",
  authDomain: "sanggara-app.firebaseapp.com",
  projectId: "sanggara-app",
  storageBucket: "sanggara-app.firebasestorage.app",
  messagingSenderId: "608798520914",
  appId: "1:608798520914:web:af90abfb2ac4444a78918b"
};

try {
  firebase.initializeApp(firebaseConfig);
  const messaging = firebase.messaging();

  // Background Push Notification Handler via Firebase SDK
  messaging.onBackgroundMessage(function(payload) {
    console.log('[firebase-messaging-sw.js] Notifikasi latar belakang diterima: ', payload);
    const notificationTitle = payload.notification?.title || payload.data?.title || 'Sanggara: Jadwal Sewa Busana';
    const notificationOptions = {
      body: payload.notification?.body || payload.data?.body || 'Ada pembaruan jadwal pengambilan atau pengembalian barang hari ini.',
      icon: '/image/logo.png',
      badge: '/image/logo.png',
      requireInteraction: true,
      data: {
        url: payload.data?.url || '/pages/booking-tabel.html'
      }
    };

    self.registration.showNotification(notificationTitle, notificationOptions);
  });
} catch (e) {
  console.warn('Firebase Messaging SW initialized in standby mode:', e);
}

// Native Web Push Fallback (Memastikan notifikasi selalu muncul di Firefox & Chrome)
self.addEventListener('push', function(event) {
  if (!event.data) return;
  try {
    const data = event.data.json();
    const notificationTitle = data.notification?.title || data.data?.title || 'Sanggara: Jadwal Sewa Busana';
    const notificationOptions = {
      body: data.notification?.body || data.data?.body || 'Ada pembaruan jadwal sewa.',
      icon: '/image/logo.png',
      badge: '/image/logo.png',
      requireInteraction: true,
      data: {
        url: data.data?.url || data.fcmOptions?.link || '/pages/booking-tabel.html'
      }
    };
    event.waitUntil(self.registration.showNotification(notificationTitle, notificationOptions));
  } catch (err) {
    console.warn('[SW] Push fallback:', err);
  }
});

// Event handler saat notifikasi diklik oleh Admin
self.addEventListener('notificationclick', function(event) {
  event.notification.close();
  const targetUrl = event.notification.data?.url || '/pages/booking-tabel.html';
  
  event.waitUntil(
    clients.matchAll({ type: 'window', includeUncontrolled: true }).then(function(windowClients) {
      for (let i = 0; i < windowClients.length; i++) {
        const client = windowClients[i];
        if (client.url.includes('sanggara') && 'focus' in client) {
          return client.focus();
        }
      }
      if (clients.openWindow) {
        return clients.openWindow(targetUrl);
      }
    })
  );
});
