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
