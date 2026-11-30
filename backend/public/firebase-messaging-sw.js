// Firebase Cloud Messaging Service Worker
// Sanggara Management System - Notifikasi Admin Jadwal Sewa Busana

importScripts('https://www.gstatic.com/firebasejs/10.7.1/firebase-app-compat.js');
importScripts('https://www.gstatic.com/firebasejs/10.7.1/firebase-messaging-compat.js');

// Ganti konfigurasi di bawah dengan Firebase Config proyek Anda dari Firebase Console
const firebaseConfig = {
  apiKey: "AIzaSy_SANGGARA_DUMMY_KEY_REPLACE_ME",
  authDomain: "sanggara-project.firebaseapp.com",
  projectId: "sanggara-project",
  storageBucket: "sanggara-project.appspot.com",
  messagingSenderId: "123456789012",
  appId: "1:123456789012:web:abcdef123456"
};

try {
  firebase.initializeApp(firebaseConfig);
  const messaging = firebase.messaging();

  // Background Push Notification Handler
  messaging.onBackgroundMessage(function(payload) {
    console.log('[firebase-messaging-sw.js] Notifikasi latar belakang diterima: ', payload);
    const notificationTitle = payload.notification?.title || 'Sanggara: Jadwal Sewa Busana';
    const notificationOptions = {
      body: payload.notification?.body || 'Ada pembaruan jadwal pengambilan atau pengembalian barang hari ini.',
      icon: payload.notification?.icon || '/image/logo.png',
      badge: '/image/logo.png',
      data: {
        url: payload.data?.url || '/pages/booking-tabel.html'
      }
    };

    self.registration.showNotification(notificationTitle, notificationOptions);
  });
} catch (e) {
  console.warn('Firebase Messaging SW initialized in standby mode:', e);
}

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
