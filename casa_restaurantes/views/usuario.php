        <link rel="stylesheet" href="../public/css/modal_message.css">
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Iniciar Sesión</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../public/css/login.css">
</head>
<body>
    <div class="login-container">
        <h2>Iniciar Sesión</h2>
        <form action="../public/backend/auth/login.php" method="POST">
            <div class="form-group">
                <label for="correo_user">Correo electrónico:</label>
                <input type="email" id="correo_user" name="correo_user" required autocomplete="username">
            </div>
            <div class="form-group">
                <label for="clave_user">Contraseña:</label>
                <input type="password" id="clave_user" name="clave_user" required autocomplete="current-password">
            </div>
            <button type="submit">Iniciar Sesión</button>
        </form>
    </div>
    <div style="text-align:center; margin-top: 30px;">
        <button type="button" onclick="document.getElementById('admin-login-modal').style.display='block'">Iniciar sesión como administrador</button>
    </div>

    <div id="admin-login-modal" style="display:none; position:fixed; top:0; left:0; width:100vw; height:100vh; background:rgba(0,0,0,0.4); z-index:1000;">
        <div style="background:#fff; max-width:350px; margin:80px auto; padding:30px 25px; border-radius:10px; box-shadow:0 8px 25px -22px #000; position:relative;">
            <span style="position:absolute; top:10px; right:18px; font-size:1.5em; cursor:pointer; color:#888;" onclick="document.getElementById('admin-login-modal').style.display='none'">&times;</span>
            <h3>Login Administrador</h3>
            <form action="../public/backend/auth/login.php" method="POST">
                <input type="hidden" name="admin_login" value="1">
                <div class="form-group">
                    <label for="admin_correo">Correo electrónico:</label>
                    <input type="email" id="admin_correo" name="correo_user" required autocomplete="username">
                </div>
                <div class="form-group">
                    <label for="admin_clave">Clave de administrador:</label>
                    <input type="password" id="admin_clave" name="clave_user" required autocomplete="current-password">
                </div>
                <button type="submit">Entrar como admin</button>
            </form>
        </div>
    </div>
</body>
</html>