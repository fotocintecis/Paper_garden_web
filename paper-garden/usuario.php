<?php session_start(); ?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Usuarios | Paper Garden</title>
  <link rel="stylesheet" href="css/base.css" />
  <link rel="stylesheet" href="css/header.css" />
  <link rel="stylesheet" href="css/animaciones.css" />
  <link rel="stylesheet" href="css/footer.css" />
  <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@700&display=swap" rel="stylesheet">
  
  <style>
    .contenedor-usuarios {
      display: flex;
      justify-content: space-around;
      flex-wrap: wrap;
      padding: 2rem;
      gap: 2rem;
    }
    form {
      border: 1px solid #ccc;
      padding: 1.5rem;
      border-radius: 10px;
      max-width: 400px;
      width: 100%;
      background: #fff;
    }
    input {
      width: 100%;
      margin: 0.5rem 0;
      padding: 0.6rem;
      border-radius: 5px;
      border: 1px solid #aaa;
    }
    button {
      padding: 0.7rem;
      width: 100%;
      background: #000;
      color: #fff;
      border: none;
      border-radius: 5px;
      cursor: pointer;
    }
    .mensaje {
      text-align: center;
      margin: 1rem;
      font-weight: bold;
      color: green;
    }
    .error {
      color: red;
    }
  </style>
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

<?php if (isset($_GET['registro']) && $_GET['registro'] == 'exito'): ?>
  <p class="mensaje">Registro exitoso. Ahora puedes iniciar sesión.</p>
<?php elseif (isset($_GET['error'])): ?>
  <p class="mensaje error"><?= htmlspecialchars($_GET['error']) ?></p>
<?php endif; ?>

<div class="contenedor-usuarios">
  <form action="registro.php" method="post">
    <h2>Registro</h2>
    <input type="text" name="nombre" placeholder="Nombre" required>
    <input type="email" name="correo" placeholder="Correo" required>
    <input type="password" name="clave" placeholder="Contraseña" required>
    <button type="submit">Registrarse</button>
  </form>

  <form action="login.php" method="post">
    <h2>Iniciar Sesión</h2>
    <input type="email" name="correo" placeholder="Correo" required>
    <input type="password" name="clave" placeholder="Contraseña" required>
    <button type="submit">Entrar</button>
  </form>
</div>

<?php if (isset($_SESSION['usuario'])): ?>
  <div class="mensaje">
    Has iniciado sesión como: <strong><?= $_SESSION['usuario'] ?></strong>
    <br><a href="logout.php">Cerrar sesión</a>
  </div>
<?php endif; ?>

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

    if (btnDer && btnIzq && slides.length > 0) {
      btnDer.addEventListener("click", () => {
        siguiente();
        reiniciarIntervalo();
      });

      btnIzq.addEventListener("click", () => {
        anterior();
        reiniciarIntervalo();
      });

      intervalo = setInterval(siguiente, 5000);
    }
  </script>

  <script>
    function toggleMenu() {
      document.getElementById('menuMovil').classList.toggle('mostrar');
    }
  </script>

</body>
</html>

</div>
</body>
</html>
