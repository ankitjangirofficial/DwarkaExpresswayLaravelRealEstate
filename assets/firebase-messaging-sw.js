importScripts('https://www.gstatic.com/firebasejs/7.14.6/firebase-app.js');
importScripts('https://www.gstatic.com/firebasejs/7.14.6/firebase-messaging.js');

var firebaseConfig = {
      apiKey: "AIzaSyC2ybaUVR1pyc2u9cWf7hTIZ92SI3wtTNA",
      authDomain: "rj18-c5e41.firebaseapp.com",
      databaseURL: "https://rj18-c5e41-default-rtdb.asia-southeast1.firebasedatabase.app",
      projectId: "rj18-c5e41",
      storageBucket: "rj18-c5e41.appspot.com",
      messagingSenderId: "378338937967",
      appId: "1:378338937967:web:01ea52f6746d181b9b119a",
      measurementId: "G-SRZQ2MG8C9"
};

firebase.initializeApp(firebaseConfig);
const messaging=firebase.messaging();

messaging.setBackgroundMessageHandler(function (payload) {
    console.log(payload);
    const notification=JSON.parse(payload);
    const notificationOption={
        body:notification.body,
        icon:notification.icon
    };
    return self.registration.showNotification(payload.notification.title,notificationOption);
});