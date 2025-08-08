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
    
    function IntitalizeFireBaseMessaging() {
        messaging
            .requestPermission()
            .then(function () {
                console.log("Notification Permission");
                return messaging.getToken();
            })
            .then(function (token) {
                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: BASE_URL + "/user/create_subscribe",
                    type: "POST",
                    data: {
                        token: token
                    },
                    success: function(data) {
                        if (data['status'] == 1) {
                            console.log("RJ18Token : "+token);
                        } else {
                            console.log(data['msg']);
                        }
                    }
                });
            })
            .catch(function (reason) {
                console.log(reason);
            });
    }

    messaging.onMessage(function (payload) {
        console.log(payload);
        const notificationOption={
            body:payload.notification.body,
            icon:payload.notification.icon
        };

        if(Notification.permission==="granted"){
            var notification=new Notification(payload.notification.title,notificationOption);

            notification.onclick=function (ev) {
                ev.preventDefault();
                window.open(payload.notification.click_action,'_blank');
                notification.close();
            }
        }

    });
    messaging.onTokenRefresh(function () {
        messaging.getToken()
            .then(function (newtoken) {
                console.log("New Token : "+ newtoken);
            })
            .catch(function (reason) {
                console.log(reason);
            })
    });
    
    
   IntitalizeFireBaseMessaging();