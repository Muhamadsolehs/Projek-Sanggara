/**
 * Firebase Cloud Messaging (FCM) Configuration & Client Helper
 * Sanggara Management System
 * File: js/firebase-config.js
 * 
 * PANDUAN PENGISIAN FIREBASE CONSOLE:
 * 1. Buka https://console.firebase.google.com/ lalu buat atau pilih proyek.
 * 2. Masuk ke Project Settings -> General -> Your apps -> Tambahkan Web App.
 * 3. Salin objek firebaseConfig dan tempelkan pada variabel di bawah ini.
 * 4. Masuk ke Project Settings -> Cloud Messaging -> Web configuration -> Generate Key Pair (VAPID Key).
 */

const SANGGARA_FIREBASE_CONFIG = {
  apiKey: "AIzaSy_SANGGARA_DUMMY_KEY_REPLACE_ME",
  authDomain: "sanggara-project.firebaseapp.com",
  projectId: "sanggara-project",
  storageBucket: "sanggara-project.appspot.com",
  messagingSenderId: "123456789012",
  appId: "1:123456789012:web:abcdef123456",
  // VAPID Key untuk Web Push:
  vapidKey: "BEl_REPLACE_WITH_YOUR_FIREBASE_VAPID_PUBLIC_KEY"
};

const FirebaseNotificationManager = {
  config: SANGGARA_FIREBASE_CONFIG,
  messaging: null,
  fcmToken: null,
  isInitialized: false,

  /**
   * Cek apakah konfigurasi Firebase sudah diganti dari nilai dummy
   */
  isConfigured() {
    return this.config.apiKey && !this.config.apiKey.includes('REPLACE_ME');
  },

  /**
   * Inisialisasi Firebase & Service Worker
   */
  async init() {
    if (this.isInitialized) return;

    // 1. Registrasi Service Worker jika didukung
    if ('serviceWorker' in navigator) {
      try {
        const registration = await navigator.serviceWorker.register('/firebase-messaging-sw.js');
        console.log('[Firebase] Service Worker terdaftar:', registration.scope);
      } catch (err) {
        console.warn('[Firebase] Gagal mendaftarkan Service Worker:', err);
      }
    }

    // 2. Inisialisasi Firebase App jika library firebase sudah dimuat
    if (typeof firebase !== 'undefined' && this.isConfigured()) {
      try {
        if (!firebase.apps.length) {
          firebase.initializeApp(this.config);
        }
        this.messaging = firebase.messaging();

        // Listen foreground messages
        this.messaging.onMessage((payload) => {
          console.log('[Firebase] Pesan foreground diterima:', payload);
          this.tampilkanNotifikasiBrowser(
            payload.notification?.title || 'Sanggara Notifikasi',
            payload.notification?.body || 'Pembaruan jadwal sewa busana.',
            payload.data?.url || '/pages/booking-tabel.html'
          );
        });

        this.isInitialized = true;
      } catch (e) {
        console.warn('[Firebase] Gagal inisialisasi SDK Firebase:', e);
      }
    }
  },

  /**
   * Meminta izin notifikasi browser dan mengambil FCM Device Token
   */
  async mintaIzinDanAmbilToken() {
    if (!('Notification' in window)) {
      alert('Browser Anda tidak mendukung Web Notifications.');
      return null;
    }

    const permission = await Notification.requestPermission();
    if (permission !== 'granted') {
      console.warn('[Firebase] Izin notifikasi ditolak oleh pengguna.');
      return null;
    }

    console.log('[Firebase] Izin notifikasi diberikan.');

    // Jika Firebase Messaging siap dan terkonfigurasi
    if (this.messaging && this.isConfigured()) {
      try {
        const currentToken = await this.messaging.getToken({
          vapidKey: this.config.vapidKey
        });

        if (currentToken) {
          this.fcmToken = currentToken;
          console.log('[Firebase] FCM Device Token didapatkan:', currentToken);
          await this.simpanTokenKeServer(currentToken);
          return currentToken;
        }
      } catch (err) {
        console.warn('[Firebase] Gagal mengambil token FCM:', err);
      }
    }

    // Fallback: Catat izin browser aktif
    return 'browser_native_allowed';
  },

  /**
   * Menyimpan FCM token ke database backend Sanggara
   */
  async simpanTokenKeServer(token) {
    try {
      const res = await fetch('http://127.0.0.1:8000/api/notifikasi/save-token', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json'
        },
        body: JSON.stringify({
          token: token,
          device_type: 'web_desktop'
        })
      });
      return await res.json();
    } catch (e) {
      console.warn('Gagal menyimpan token ke server:', e);
    }
  },

  /**
   * Menampilkan Notifikasi Browser Native / Desktop Toast
   */
  tampilkanNotifikasiBrowser(judul, pesan, url = '/pages/booking-tabel.html') {
    if (Notification.permission === 'granted') {
      try {
        const notif = new Notification(judul, {
          body: pesan,
          icon: '/image/logo.png',
          badge: '/image/logo.png',
        });

        notif.onclick = function() {
          window.focus();
          window.location.href = url;
          notif.close();
        };
      } catch (e) {
        console.warn('Gagal menampilkan notifikasi desktop:', e);
      }
    }
  }
};

window.SanggaraFirebase = FirebaseNotificationManager;
