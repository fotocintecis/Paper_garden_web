<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Producto | Paper Garden</title>

  <!-- Estilos -->
  <link rel="stylesheet" href="../css/base.css">
  <link rel="stylesheet" href="../css/header.css" />
  <link rel="stylesheet" href="../css/footer.css" />
  <link rel="stylesheet" href="../css/producto.css" />
  <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@700&display=swap" rel="stylesheet" />
</head>

<body id="top">
  <!-- HEADER -->
  <header class="cabecera">
    <div class="logo-contenedor">
      <a href="../index.html" class="logo-contenedor">
        <img src="../Assets/PAPERGARDEN.png" alt="Logo Paper Garden" class="logo-img" />
        <p class="marca">Paper Garden</p>
      </a>
    </div>

    <nav class="menu-centro">
      <a href="../index.html">Inicio</a>
      <a href="../catalogo.html">Catálogo</a>
      <a href="../index.html#acerca">Acerca de</a>
    </nav>

    <div class="iconos-derecha">
      <a href="https://www.instagram.com/paper_garden.co/" target="_blank">
        <img src="../Assets/IG.png" alt="Instagram" class="icono" />
      </a>
      <a href="../carrito.html">
        <img src="../Assets/CAR.png" alt="Carrito" class="icono" />
      </a>
      <a href="../usuario.html">
        <img src="../Assets/USER.png" alt="Usuario" class="icono" />
      </a>
    </div>

    <div class="menu-toggle" onclick="toggleMenu()">☰</div>

    <div class="menu-movil" id="menuMovil">
      <a href="../index.html">Inicio</a>
      <a href="../catalogo.html">Catálogo</a>
      <a href="../index.html#acerca">Acerca de</a>
      <div class="iconos-movil">
        <a href="https://www.instagram.com/paper_garden.co/" target="_blank">
          <img src="../Assets/IG.png" alt="Instagram" />
        </a>
        <a href="../carrito.html">
          <img src="../Assets/CAR.png" alt="Carrito" />
        </a>
        <a href="../usuario.html">
          <img src="../Assets/USER.png" alt="Usuario" />
        </a>
      </div>
    </div>
  </header>

  <!-- PRODUCTO -->
  <main class="contenido">
    <div class="producto-destacado">
      <img id="imagen" class="imagen-producto" alt="Imagen producto" />
      <h2 id="nombre" class="nombre-producto"></h2>
      <p id="descripcion" class="descripcion-producto"></p>
      <p id="precio" class="precio-producto"></p>
      <button class="boton-carrito">
        <img src="../Assets/CAR.png" alt="Añadir al carrito" />
      </button>
    </div>
  </main>

  <!-- FOOTER -->
  <footer class="footer">
    <div class="volver-arriba">
      <a href="#top">Volver arriba ↑</a>
    </div>

    <div class="footer-superior">
      <img src="../Assets/PAPERGARDEN.png" alt="Logo Paper Garden" class="footer-logo-pg" />
      <a href="https://www.instagram.com/paper_garden.co/" target="_blank">
        <img src="../Assets/IG.png" alt="Instagram" class="footer-instagram" />
      </a>
      <p class="footer-nombre">Paper Garden</p>
    </div>

    <div class="footer-contenido">
      <p class="footer-texto">&copy; 2025 PAPER GARDEN | Diseño web: VARTS</p>
      <img src="../Assets/VARTS.png" alt="Logo VARTS" class="footer-logo" />
    </div>
  </footer>

</body>
</html>