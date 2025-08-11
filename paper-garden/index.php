<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Paper Garden</title>
  <link rel="stylesheet" href="css/base.css" />
  <link rel="stylesheet" href="css/header.css" />
  <link rel="stylesheet" href="css/animaciones.css" />
  <link rel="stylesheet" href="css/producto.css" />
  <link rel="stylesheet" href="css/footer.css" />
  <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@700&display=swap" rel="stylesheet">
</head>

<body id="top">
  <div class="pagina">
    <!-- CABECERA -->
  <header class="cabecera">
    <div class="logo-contenedor">
      <a href="index.php" class="logo-contenedor">
        <img src="Assets/PAPERGARDEN.png" alt="Logo Paper Garden" class="logo-img" />
        <p class="marca">Paper Garden</p>
      </a>
    </div>

    <!-- Menú para pantallas grandes -->
    <nav class="menu-centro">
      <a href="index.php">Inicio</a>
      <a href="catalogo.php">Catálogo</a>
      <a href="index.php#acerca">Acerca de</a>
    </nav>

    <div class="iconos-derecha">
      <a href="https://www.instagram.com/paper_garden.co/" target="_blank">
        <img src="Assets/IG.png" alt="Instagram" class="icono" />
      </a>
      <a href="carrito.php">
        <img src="Assets/CAR.png" alt="Carrito" class="icono" />
      </a>
      <a href="usuario.php">
        <img src="Assets/USER.png" alt="Usuario" class="icono" />
      </a>
    </div>

    <!-- Ícono de menú hamburguesa (solo móvil) -->
    <div class="menu-toggle" onclick="toggleMenu()">☰</div>

    <!-- Menú desplegable móvil -->
    <div class="menu-movil" id="menuMovil">
      <a href="index.php">Inicio</a>
      <a href="catalogo.php">Catálogo</a>
      <a href="index.php#acerca">Acerca de</a>
      <div class="iconos-movil">
        <a href="https://www.instagram.com/paper_garden.co/" target="_blank">
          <img src="Assets/IG.png" alt="Instagram" />
        </a>
        <a href="carrito.php">
          <img src="Assets/CAR.png" alt="Carrito" />
        </a>
        <a href="usuario.php">
          <img src="Assets/USER.png" alt="Usuario" />
        </a>
      </div>
    </div>
  </header>


    <!-- TEXTO EN CARRUSEL FONDO -->
    <div class="fondo-animado">PRODUCTO ★ DESTACADO ★ FULGOR DORADO</div>

    <!-- PRODUCTO DESTACADO -->
    <main class="contenido">
      <div class="producto-destacado ampliado">
        <img src="Assets/FULGOR DORADO I.png" alt="Producto destacado" class="imagen-producto" />
        <h2 class="nombre-producto">FULGOR DORADO</h2>
        <p class="precio-producto">$20.000 COP</p>
      </div>
    </main>
  </div>


  <section class="carrusel-imagenes">
    <div class="envoltorio-carrusel">
      <button class="flecha izquierda">&#10094;</button>

      <div class="contenedor-slides">
        <img src="Assets/VARTS.png" class="slide activo" alt="Historia 1" />
        <img src="Assets/Origami Japon.png" class="slide" alt="Historia 2" />
        <img src="Assets/FONDO.png" class="slide" alt="Historia 3" />
      </div>

      <button class="flecha derecha">&#10095;</button>
    </div>
  </section>




  <!-- FOOTER -->
  <footer class="footer">
    <div class="volver-arriba">
      <a href="#top">Volver arriba ↑</a>
    </div>

    <div class="footer-superior">
      <img src="Assets/PAPERGARDEN.png" alt="Logo Paper Garden" class="footer-logo-pg" />
      <a href="https://instagram.com/tuusuario" target="_blank">
        <img src="Assets/IG.png" alt="Instagram" class="footer-instagram" />
      </a>
      <p class="footer-nombre">Paper Garden</p>
    </div>

    <div class="footer-contenido">
      <p class="footer-texto">© 2025 PAPER GARDEN | Diseño web: VARTS</p>
      <img src="Assets/VARTS.png" alt="Logo VARTS" class="footer-logo" />
    </div>
  </footer>

  
<script>
  const slides = document.querySelectorAll(".slide");
  const btnIzq = document.querySelector(".flecha.izquierda");
  const btnDer = document.querySelector(".flecha.derecha");
  let indice = 0;
  let intervalo;

  function mostrarSlide(i) {
    slides.forEach((slide, idx) => {
      slide.classList.remove("activo");
      if (idx === i) {
        slide.classList.add("activo");
      }
    });
  }

  function siguiente() {
    indice = (indice + 1) % slides.length;
    mostrarSlide(indice);
  }

  function anterior() {
    indice = (indice - 1 + slides.length) % slides.length;
    mostrarSlide(indice);
  }

  function reiniciarIntervalo() {
    clearInterval(intervalo);
    intervalo = setInterval(siguiente, 5000);
  }

  btnDer.addEventListener("click", () => {
    siguiente();
    reiniciarIntervalo();
  });

  btnIzq.addEventListener("click", () => {
    anterior();
    reiniciarIntervalo();
  });

  intervalo = setInterval(siguiente, 5000);
</script>

<script>
  function toggleMenu() {
    document.getElementById('menuMovil').classList.toggle('mostrar');
  }
</script>

</body>
</html>