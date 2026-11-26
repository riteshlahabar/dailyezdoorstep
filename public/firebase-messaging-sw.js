// Import scripts for Firebase
importScripts('https://www.gstatic.com/firebasejs/10.1.0/firebase-app-compat.js')
importScripts('https://www.gstatic.com/firebasejs/10.1.0/firebase-messaging-compat.js')


// Initialize Firebase
const firebaseConfig = {
    apiKey: "",
    authDomain: "",
    projectId: "freshuwater",
    storageBucket: "",
    messagingSenderId: "",
    appId: "",
    measurementId: ""
};

// Initialize Firebase in the service worker
firebase.initializeApp(firebaseConfig);

// Retrieve Firebase Messaging
const messaging = firebase.messaging();

// Handle background messages
messaging.onBackgroundMessage((payload) => {
    console.log('Received background message ', payload);

    const notificationTitle = payload.notification.title;
    const notificationOptions = {
        body: payload.notification.body,
        icon: 'https://t4.ftcdn.net/jpg/05/89/27/21/360_F_589272145_Hy5eWZOPn1EIauaNbHgHRXhHGgJRvV3e.jpg'
    };

        self.registration.showNotification(notificationTitle, notificationOptions).catch(error => {
            console.error('Show Notification Error:', error);
        })

});

self.addEventListener('notificationclick', function(event) {

        clients.openWindow(event.notification.data.url)

});


