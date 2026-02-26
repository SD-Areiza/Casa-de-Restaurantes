<!DOCTYPE html>
<html lang="es">
<head>
		<meta charset="UTF-8" />
		<meta http-equiv="X-UA-Compatible" content="IE=edge" />
		<meta
			name="viewport"
			content="width=device-width, initial-scale=1.0"
		/>
		<title>restaurante</title>
		<link rel="stylesheet" href="../public/css/restaurantes.css">
		<link rel="stylesheet" href="../public/cssfont/fontello.css">
	</head>
	<body>
        <header class="header">
            <div class="menu">
                <label for="menu" class="icon-menu"></label>
            </div>
            <div class="logo">
               <div class="contenedor-logo">
                <center><img src="../public/img/logo restaurantes.png" alt="logo"></center>
               </div>
               <div class="nomlogo">
                <center><h1 class="nombrelogo">Casa de Restaurantes Génova</h1></center>

               </div>
        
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

    <main class="main-content">
        <div id="restaurantes-list" class="container-items"></div>
    </main>
    <script>
    fetch('../public/backend/restaurantes_list.php')
        .then(response => response.json())
        .then(data => {
            const cont = document.getElementById('restaurantes-list');
            if (data.length === 0) {
                cont.innerHTML = '<p>No hay restaurantes registrados.</p>';
                return;
            }
            cont.innerHTML = data.map(r => `
                <div class="restaurant-card">
                    <img src="../public/img/${r.foto ? r.foto : 'comida.png'}" alt="Imagen del restaurante" onerror="this.src='../public/img/comida.png'">
                    <div class="restaurant-info">
                        <h2>${r.nom_rest}</h2>
                        <p>Dirección: ${r.direc_rest}</p>
                        <p>Teléfono: ${r.num_rest}</p>
                        <a href="https://www.google.com/maps/search/?api=1&query=${encodeURIComponent(r.direc_rest)}" target="_blank" style="display:inline-block;margin-top:10px;">
                            <button type="button" style="background:#4CAF50;color:#fff;border:none;padding:8px 16px;border-radius:5px;cursor:pointer;">Ver en Google Maps</button>
                        </a>
                    </div>
                </div>
            `).join('');
        });
    </script>
</body>
</html>

