<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sugerencias para Restaurantes</title>
    <link rel="stylesheet" href="../public/css/sugerencias.css">
</head>
<header>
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
</header>
<body>

    <div class="container">
        <header>
            <h1>Sugerencias de la comunidad</h1>
        </header>

        <section class="suggestions-section">

            
            <div class="suggestion-card">
                <h2>Sugerencias de Usuarios</h2>
                <p>Echa un vistazo a lo que otros usuarios han sugerido para mejorar la experiencia. </p>
                <button type="button" class="btn" id="ver-sugerencias">Ver Sugerencias de Usuarios</button>
                <div id="lista-sugerencias" style="display:none; margin-top:20px;"></div>
            </div>
            
            
            <div class="suggestion-form">
                <h2>Escribe tu Sugerencia</h2>
                <p>¡Tu opinión es importante! Ayúdanos a mejorar el servicio.</p>
                <form action="../public/backend/sugerencias/submit_sugerencias.php" method="POST">
                    <label for="comentario_sugerencia">Tu sugerencia:</label>
                    <textarea id="comentario_sugerencia" name="comentario_sugerencia" placeholder="Escribe tu sugerencia aquí..." required></textarea>
                    <button type="submit" class="btn">Enviar Sugerencia</button>
                </form>
            </div>

        </section>
    </div>

<script>
document.getElementById('ver-sugerencias').addEventListener('click', function() {
    const lista = document.getElementById('lista-sugerencias');
    if (lista.style.display === 'none') {
        fetch('../public/backend/sugerencias/listar_sugerencias.php')
            .then(res => res.json())
            .then(data => {
                if (data.length === 0) {
                    lista.innerHTML = '<p>No hay sugerencias aún.</p>';
                } else {
                    lista.innerHTML = data.map(s => `
                        <div class="sugerencia-item" style="background:#f0f0f0;padding:10px 15px;margin-bottom:10px;border-radius:6px;">
                            <strong>${s.nom_user}</strong> <span style="color:#888;font-size:0.9em;">(${s.fecha_sugerencia})</span><br>
                            <span>${s.comentario_sugerencia}</span>
                        </div>
                    `).join('');
                }
                lista.style.display = 'block';
            });
    } else {
        lista.style.display = 'none';
    }
});
</script>
</body>
</html>
