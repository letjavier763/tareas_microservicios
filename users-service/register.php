<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Registro</title>
<style>
    body {
        font-family: Arial, sans-serif;
        background: #f0f2f5;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
        margin: 0;
    }
    .container {
        background: #fff;
        padding: 40px;
        border-radius: 10px;
        box-shadow: 0 8px 20px rgba(0,0,0,0.1);
        width: 350px;
        text-align: center;
    }
    h2 {
        margin-bottom: 25px;
        color: #333;
    }
    input {
        width: 100%;
        padding: 12px 15px;
        margin: 10px 0;
        border-radius: 6px;
        border: 1px solid #ccc;
        font-size: 16px;
        box-sizing: border-box;
    }
    button {
        width: 100%;
        padding: 12px;
        margin-top: 15px;
        border: none;
        border-radius: 6px;
        background-color: #3498db;
        color: #fff;
        font-size: 16px;
        cursor: pointer;
        transition: background 0.3s ease;
    }
    button:hover {
        background-color: #2980b9;
    }
    .message {
        margin-top: 15px;
        font-size: 14px;
        color: red;
    }
</style>
</head>
<body>

<div class="container">
    <h2>Crear Cuenta</h2>
    <input type="text" id="name" placeholder="Nombre" required>
    <input type="email" id="email" placeholder="Correo" required>
    <input type="password" id="password" placeholder="Contraseña" required>
    <button onclick="register()">Registrarse</button>
    <div class="message" id="msg"></div>
</div>

<script>
function register() {
    const name = document.getElementById('name').value.trim();
    const email = document.getElementById('email').value.trim();
    const password = document.getElementById('password').value.trim();
    const msg = document.getElementById('msg');
    msg.innerText = '';

    if(!name || !email || !password){
        msg.innerText = 'Todos los campos son obligatorios';
        return;
    }

    fetch('../api_gateway.php?service=users', {
    method:'POST',
    headers:{'Content-Type':'application/json'},
    body: JSON.stringify({ action:'register', name, email, password })
})

    .then(res => res.json())
    .then(data => {
        if(data.success){
            alert('Usuario creado correctamente. Redirigiendote...');
            window.location.href = 'index.php';
        } else {
            msg.innerText = data.error || 'Error al registrar';
        }
    })
    .catch(err => {
        msg.innerText = 'Error de conexión al servidor';
        console.error(err);
    });
}
</script>

</body>
</html>
