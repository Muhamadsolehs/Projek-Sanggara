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
  apiKey: "AIzaSyBb_5LmJysEFU7SL1AGRg_hzMqbkkzN5Zo",
  authDomain: "sanggara-app.firebaseapp.com",
  projectId: "sanggara-app",
  storageBucket: "sanggara-app.firebasestorage.app",
  messagingSenderId: "608798520914",
  appId: "1:608798520914:web:af90abfb2ac4444a78918b",
  // VAPID Key untuk Web Push:
  vapidKey: "BGp69Qpk27Q5lIwUdaJQXHtBq2DwwtfS2U7eu5mHrl-PxRv8SfHh9UeQUEl4Mf1RdfPhB7n2Pne1_UxfRU2ad5o"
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
   * Muat library Firebase SDK secara dinamis jika belum ada di HTML
   */
  async loadFirebaseScripts() {
    if (typeof firebase !== 'undefined') return true;
    return new Promise((resolve) => {
      const s1 = document.createElement('script');
      s1.src = 'https://www.gstatic.com/firebasejs/10.7.1/firebase-app-compat.js';
      s1.onload = () => {
        const s2 = document.createElement('script');
        s2.src = 'https://www.gstatic.com/firebasejs/10.7.1/firebase-messaging-compat.js';
        s2.onload = () => resolve(true);
        s2.onerror = () => resolve(false);
        document.head.appendChild(s2);
      };
      s1.onerror = () => resolve(false);
      document.head.appendChild(s1);
    });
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

    // 2. Muat SDK Firebase dan inisialisasi
    await this.loadFirebaseScripts();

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
      alert('Izin notifikasi tidak diberikan atau ditolak di browser. Silakan aktifkan izin notifikasi pada ikon gembok di bilah URL browser.');
      return null;
    }

    console.log('[Firebase] Izin notifikasi diberikan.');

    // Tampilkan notifikasi konfirmasi langsung di Windows/Desktop
    this.tampilkanNotifikasiBrowser(
      'Sanggara: Notifikasi Desktop Aktif',
      'Pemberitahuan jadwal pengambilan dan pengembalian barang berhasil diaktifkan!',
      '/pages/dashboard.html'
    );

    // Cek kelengkapan apiKey Firebase
    if (!this.isConfigured()) {
      alert('Izin notifikasi browser BERHASIL diizinkan!\n\nCatatan Penting:\nBaris apiKey di js/firebase-config.js masih berisi dummy. Agar push notifikasi otomatis dari backend Firebase bisa masuk, silakan masukkan apiKey asli dari Firebase Console.');
      return 'browser_native_allowed';
    }

    // Jika Firebase Messaging siap dan terkonfigurasi
    await this.init();
    if (this.messaging) {
      try {
        const currentToken = await this.messaging.getToken({
          vapidKey: this.config.vapidKey
        });

        if (currentToken) {
          this.fcmToken = currentToken;
          console.log('[Firebase] FCM Device Token didapatkan:', currentToken);
          await this.simpanTokenKeServer(currentToken);
          alert('Selamat! Perangkat Anda berhasil terdaftar ke Firebase Cloud Messaging.\nToken FCM tersimpan di server.');
          return currentToken;
        }
      } catch (err) {
        console.warn('[Firebase] Gagal mengambil token FCM:', err);
        alert('Gagal mengambil token FCM dari Firebase: ' + err.message + '\nPastikan apiKey dan VAPID Key sesuai dengan proyek Firebase.');
      }
    }

    return 'browser_native_allowed';
  },

  /**
   * Menyimpan FCM token ke database backend Sanggara
   */
  async simpanTokenKeServer(token) {
    try {
      const apiUrl = (typeof SanggaraAPI !== 'undefined' && SanggaraAPI.baseUrl)
        ? `${SanggaraAPI.baseUrl}/notifikasi/save-token`
        : (window.location.protocol === 'file:' ? 'http://127.0.0.1:8000/api/notifikasi/save-token' : `${window.location.origin}/api/notifikasi/save-token`);
      const res = await fetch(apiUrl, {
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

        notif.onclick = function () {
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
