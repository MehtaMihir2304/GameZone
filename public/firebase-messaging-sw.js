// public/firebase-messaging-sw.js

importScripts("https://www.gstatic.com/firebasejs/9.6.1/firebase-app-compat.js");
importScripts("https://www.gstatic.com/firebasejs/9.6.1/firebase-messaging-compat.js");

firebase.initializeApp({
    apiKey: "AIzaSyBVYQoXy4Os4Nd0onItAjB2VS--hzrqT-U",
    authDomain: "test1-5b3a5.firebaseapp.com",
    projectId: "test1-5b3a5",
    messagingSenderId: "683329976475",
    appId: "1:683329976475:web:dfa64b970c96563e4fae3e"
});

const messaging = firebase.messaging();

messaging.onBackgroundMessage(function (payload) {
    console.log("[firebase-messaging-sw.js] Received background message", payload);

    const notificationTitle = payload.notification.title;
    const notificationOptions = {
        body: payload.notification.body,
        icon: '/logo.png', // optional icon
    };

    self.registration.showNotification(notificationTitle, notificationOptions);
});
