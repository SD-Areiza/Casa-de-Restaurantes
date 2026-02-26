
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Crear Usuario</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../public/css/crear_usuario.css">

</head>
<body background-image ="../public/img/logo empresa.png">
    <div class="container">
        <h2>Crear Usuario</h2>
    <form id="form-crear-usuario" action="../public/backend/auth/registrar.php" method="POST">
            <label for="nom_user">Nombre</label>
            <input type="text" id="nom_user" name="nom_user" required>

            <label for="correo_user">Correo Electrónico</label>
            <input type="email" id="correo_user" name="correo_user" required>

            <label for="clave_user">Contraseña</label>
            <input type="password" id="clave_user" name="clave_user" required>

            <div class="form-group">
                <label for="admin_key">Clave de administrador (opcional):</label>
                <input type="password" id="admin_key" name="admin_key" placeholder="Clave para ser admin">
            </div>
            <button href="index.html" type="submit">Crear Usuario</button>
        </form>
        <script>
        document.addEventListener('DOMContentLoaded', function() {
            var adminKey = document.getElementById('admin_key');
            var form = document.getElementById('form-crear-usuario');
            form.addEventListener('submit', function(e) {
                if (adminKey.value === '1s2d3a4b5j6j7') {
                    form.action = '../public/backend/auth/registrar_admin.php';
                } else {
                    form.action = '../public/backend/auth/registrar.php';
                }
            });
        });
        </script>
        </form>
        <script>
        document.addEventListener('DOMContentLoaded', function() {
            var adminKey = document.getElementById('admin_key');
            if (adminKey && esAdmin) {
                adminKey.addEventListener('input', function() {
                    if (this.value === '1s2d3a4b5j6j7') {
                        esAdmin.value = '1';
                    } else {
                        esAdmin.value = '0';
                    }
                });
            }
        });
        </script>
        </form>
    </div>
<!--clave administrador 1s2d3a4b5j6j7 -->
</body>
</html>

