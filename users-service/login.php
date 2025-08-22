<input type="email" id="email" placeholder="Correo">
<input type="password" id="password" placeholder="Contraseña">
<button onclick="login()">Iniciar Sesión</button>

<script>
function login(){
    const email = document.getElementById('email').value;
    const password = document.getElementById('password').value;

    fetch('api_gateway.php?service=users', {
        method:'POST',
        headers:{'Content-Type':'application/json'},
        body: JSON.stringify({action:'login', email, password})
    })
    .then(res=>res.json())
    .then(data=>{
        if(data.success){
            window.location.href='dashboard.php';
        } else {
            alert(data.error);
        }
    });
}
</script>
