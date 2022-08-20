// Your web app's Firebase configuration
  // For Firebase JS SDK v7.20.0 and later, measurementId is optional
  var firebaseConfig = {
    apiKey: "AIzaSyCpuGvLS7tR9dWg-OkUuJWeBj2pRWIz0uU",
    authDomain: "megapp1-5568f.firebaseapp.com",
    projectId: "megapp1-5568f",
    storageBucket: "megapp1-5568f.appspot.com",
    messagingSenderId: "665731071957",
    appId: "1:665731071957:web:0e6f4295c7c4ddf681475c",
    measurementId: "G-XQZHR938V8"
  };
  //prueba 2 token 871DE957-E917-46D0-A841-64EB9C55C346
  // Initialize Firebase
  firebase.initializeApp(firebaseConfig);
  const messaging =firebase.messaging();


  window.onload=function(){
    pedirPermiso();
    document.getElementById("autorizar").addEventListener('click',function(){
        pedirPermiso();
    });
    let enableForegroundNotification=true;
    messaging.onMessage(function(payload){
        console.log("mensaje recibido");
        if(enableForegroundNotification){
            const {title, ...options}=JSON.parse(payload.data.notification);
            navigator.serviceWorker.getRegistrations().then( registration =>{
                registration[0].showNotification(title, options);
            });
        }
    });

    function pedirPermiso(){
        messaging.requestPermission()
        .then(function(){
            console.log("Se han haceptado las notificaciones");
            hideAlert();
            return messaging.getToken();
        }).then(function(token){
            //console.log(token);
            guardarToken(token);
        }).catch(function(err){
            console.log('No se ha recibido el permiso');
            showAlert();
        });
    }
    function guardarToken(token){
        console.log(token);
        /*var formData=new FormData();
        formData.append('token',token);
        axios.post('./php/guardarToken.php',formData).then( respuesta=>{
            console.log(respuesta);
        }).catch( e=>{
            console.log(e);
        });*/
        $.ajax({
          url:"https://test.megapp10.com/api/v1/notification/suscription",
          type:"POST",
          headers: { 
            "Accept" : "application/json; charset=utf-8",
            "Content-Type": "application/json; charset=utf-8"
          },
          data:'{ "tokenDevice": "'+token+'" }',
          //dataType:"json",
          success: function (data) {
            console.log(data);
          }
        });
    }
    function showAlert(){
        document.querySelector("#alertaError").classList.remove('d-none');
    }
    function hideAlert(){
        document.querySelector("#alertaError").classList.add('d-none');
    }
  }//llave on load