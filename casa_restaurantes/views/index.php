<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}
// Mostrar el modal de éxito tras login/registro/logout SOLO una vez
$showModal = false;
if (!empty($_SESSION['show_success_modal']) && $_SESSION['show_success_modal'] === true) {
  $showModal = 'success';
  unset($_SESSION['show_success_modal']);
  session_write_close();
}
// Mostrar el modal de logout exitoso SOLO si existe la cookie Y NO hay sesión activa
$showLogoutModal = false;
if (
  !empty($_COOKIE['show_logout_modal']) &&
  empty($_SESSION['loggedin']) &&
  empty($_SESSION['admin_loggedin'])
) {
  $showLogoutModal = true;
  setcookie('show_logout_modal', '', time() - 3600, '/'); // Borrar cookie
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <link rel="stylesheet" href="../public/css/modal_message.css">
<?php if ($showModal === 'success' || $showLogoutModal): ?>
<div class="modal-message" id="modalOperacionOk">
  <div class="modal-message-content">
    <p>Operación realizada con éxito.</p>
    <button id="btnOperacionOk">Aceptar</button>
  </div>
</div>
<script>
document.body.style.overflow = 'hidden';
document.getElementById('modalOperacionOk').style.display = 'block';
document.getElementById('btnOperacionOk').onclick = function() {
  document.getElementById('modalOperacionOk').style.display = 'none';
  document.body.style.overflow = 'auto';
};
</script>
<?php endif; ?>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Casa de Restaurantes Génova</title>
    <link rel="stylesheet" href="../public/css/header.css">
    <link rel="stylesheet" href="../public/css/portada.css">
    <link rel="stylesheet" href="../public/css/card.css">
    <link rel="stylesheet" href="../public/css/footer.css">
    <link rel="stylesheet" href="../public/cssfont/fontello.css">
</head>
<body>
<header class="header">
  <div class="menu">
    <label for="menu" class="icon-menu"></label>
  </div>
  <div class="logo">
    <div class="contenedor-logo">
      <img src="../public/img/logo restaurantes.png" alt="logo">
    </div>
    <div class="nomlogo">
      <h1 class="nombrelogo">Casa de Restaurantes Génova</h1>
    </div>
    <ul class="usuario-menu" style="position: absolute; top: 20px; right: 30px;">
      <li>
        <a href="#"><img id="usuarioNavegacion" src="../public/img/usuario.svg" alt="logo de usuario"></a>
        <ul class="Submenu">
          <?php if (isset($_SESSION['loggedin']) || isset($_SESSION['admin_loggedin'])): ?>
            <li><a href="../public/backend/auth/logout.php">Cerrar sesión</a></li>
          <?php else: ?>
            <li><a href="../views/usuario.php">Iniciar Sesión</a></li>
            <li><a href="../views/crear_usuario.php">Registrarme</a></li>
          <?php endif; ?>
        </ul>
      </li>
    </ul>
  </div>
</header>
<input type="checkbox"  name="menu" id="menu">
<div class="contenedor-menu">
    <div class="cont-menu">
        <nav>
            <a href="../views/index.php">Inicio</a>
            <a href="../views/restaurantes.php">Restaurantes</a>
            <a href="../views/nosotros.php">Nosotros</a>
            <a href="../views/sugerencias.php">Sugerencias</a>
        </nav>
        <label for="menu" class="icon-cancel"></label>
    </div>
</div>
<main class="foto-portada">
  <article class="info-portada">
    <p>
      <strong>¡Bienvenido a Casa de Restaurantes Génova!</strong><br>
      Descubre los sabores, aromas y tradiciones que hacen de nuestro municipio un destino único para los amantes de la buena comida. Aquí encontrarás los mejores restaurantes, cafeterías y experiencias gastronómicas de Génova, todo en un solo lugar.
    </p>
  </article>
  </main>
  <div class="content-card">
    <div class="card-flip">
     <div class="card">
       <div class="card-delantera" style="background-image: url(../public/img/comida.png);">
        <div class="bg"></div>
         <div class="contenido-card-delantera">
               <h1>Sabores que enamoran</h1>
         </div>
       </div>
     
  
     <div class="card-atras">
         <div class="contenido-card-atras">
               <h1>Tradición y calidad en cada plato</h1>
               <p>Déjate sorprender por la variedad de restaurantes y panaderías de Génova. Desde el café recién tostado de nuestras fincas hasta los dulces y panes caseros, cada bocado es un homenaje a la tradición y al sabor auténtico de nuestro pueblo.</p>
         </div>
       </div>
     </div>
    </div>
  
    <div class="card-flip">
      <div class="card">
        <div class="card-delantera" style="background-image: url(../public/img/café.png);">
         <div class="bg"></div>
          <div class="contenido-card-delantera">
                <h1>El café que cuenta historias</h1>
          </div>
        </div>
      
   
      <div class="card-atras">
          <div class="contenido-card-atras">
                <h1>El mejor café de la cordillera</h1>
                <p>Prueba una taza de café especial, con notas de panela, chocolate o cítricos. Cada sorbo es el resultado de la pasión de nuestros caficultores y una invitación a sumergirte en la cultura y hospitalidad genovesa.</p>
          </div>
        </div>
      </div>
     </div>
  
     <div class="card-flip">
      <div class="card">
        <div class="card-delantera" style="background-image: url(../public/img/pueblo.png);">
         <div class="bg"></div>
          <div class="contenido-card-delantera">
                <h1>¡Génova te espera!</h1>
          </div>
        </div>
      
   
      <div class="card-atras">
          <div class="contenido-card-atras">
                <h1>Descubre Génova, vive la experiencia</h1>
                <p>Además de su exquisita gastronomía, Génova te invita a explorar paisajes naturales, senderos ecológicos y cascadas escondidas. Ven y vive la calidez de nuestra gente y la belleza de un municipio que lo tiene todo.</p>
            
          </div>
        </div>
      </div>
     </div>
  </div>
 
<footer class="footer">

    <div class="container">

        <div class="footer-row">

            <div class="footer-link">
                <div class="footer-link1">
                 <h4>Derechos Reservados</h4>
                    <ul>    
                        <li><a href="https://www.instagram.com/david_abs65?igsh=emg3eHp20Wt2dzE3">Sergio David Areiza</a></li>
                        <li><a href="https://www.instagram.com/wxxter_nx7?igsh=cHRlNTN5dzEwb2N4">Jose Alejandro Osorio</a></li>
                        <li><a href="https://www.instagram.com/juanjosezapata173?igsh=YjZxdDd0bzkwcnh6">Juan José Zapata</a></li>
                   

                </div>
            </div>
        </div>
    </div>
</footer>
</body>
<!-- http://localhost/CDRG/casa_restaurantes/views/index.html -->
<!--  entrar a la pagina principal -->
</html>