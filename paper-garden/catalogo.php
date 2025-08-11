<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Catálogo | Paper Garden</title>
  <link rel="stylesheet" href="css/base.css">
  <link rel="stylesheet" href="css/header.css">
  <link rel="stylesheet" href="css/catalogo.css">
  <link rel="stylesheet" href="css/footer.css">
  <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@700&display=swap" rel="stylesheet">
</head>

<body id="top">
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


  <!-- CATÁLOGO -->
  <main class="catalogo">
    <h1 class="titulo-catalogo">Catálogo de productos</h1>

    <!-- MENÚ DE FILTRO -->
<div class="contenedor-filtro">
  <div class="filtro-categorias">
    <button class="filtro-toggle" onclick="toggleMenu()">
      <span id="filtro-label">Todos</span>
      <span class="flechita">▶</span>
    </button>
    <ul class="filtro-opciones">
      <li onclick="filtrar('todos')">Todos</li>
      <li onclick="filtrar('ramos')">Ramos</li>
      <li onclick="filtrar('pines')">Pines</li>
      <li onclick="filtrar('aretes')">Aretes</li>
      <li onclick="filtrar('collares')">Collares</li>
    </ul>
  </div>
</div>



    <!-- PRODUCTOS -->
    <div class="grid-productos">
      <div class="producto" data-categoria="ramos">
        <img src="Productos/UTOPIA.png"
            alt="UTOPIA"
            style="cursor: pointer;"
            onclick="window.location.href='productos_html/producto_utopia.php';">
        <h2>UTOPIA</h2>
        <p>$20.000 COP</p>
        <button class="boton-carrito"><img src="Assets/CAR.png" alt="Agregar al carrito"></button>
      </div>
      
  
      <div class="producto" data-categoria="ramos">
        <img src="Productos/TARDES DE AFRICA.png" alt="Producto 2">
        <h2>Mini Girasoles</h2>
        <p>$18.000 COP</p>
        <button class="boton-carrito"><img src="Assets/CAR.png" alt="Agregar al carrito"></button>
      </div>


      <div class="producto" data-categoria="pines">
        <img src="img/producto3.jpg" alt="Producto 3">
        <h2>Corazón Origami</h2>
        <p>$15.000 COP</p>
        <button class="boton-carrito"><img src="Assets/CAR.png" alt="Agregar al carrito"></button>
      </div>


      <div class="producto" data-categoria="ramos">
        <img src="img/producto4.jpg" alt="Producto 4">
        <h2>Fulgor Dorado</h2>
        <p>$25.000 COP</p>
        <button class="boton-carrito"><img src="Assets/CAR.png" alt="Agregar al carrito"></button>
      </div>


      <div class="producto" data-categoria="aretes">
        <img src="img/producto5.jpg" alt="Producto 5">
        <h2>Flor Espiral</h2>
        <p>$22.000 COP</p>
        <button class="boton-carrito"><img src="Assets/CAR.png" alt="Agregar al carrito"></button>
      </div>


      <div class="producto" data-categoria="collares">
        <img src="img/producto6.jpg" alt="Producto 6">
        <h2>Loto Celeste</h2>
        <p>$30.000 COP</p>
        <button class="boton-carrito"><img src="Assets/CAR.png" alt="Agregar al carrito"></button>
      </div>


      <div class="producto" data-categoria="collares">
        <img src="img/producto7.jpg" alt="Producto 7">
        <h2>Rosa Origami</h2>
        <p>$28.000 COP</p>
        <button class="boton-carrito"><img src="Assets/CAR.png" alt="Agregar al carrito"></button>
      </div>


      <div class="producto" data-categoria="aretes">
        <img src="img/producto8.jpg" alt="Producto 8">
        <h2>Girasol Papel</h2>
        <p>$20.000 COP</p>
        <button class="boton-carrito"><img src="Assets/CAR.png" alt="Agregar al carrito"></button>
      </div>


      <div class="producto" data-categoria="pines">
        <img src="img/producto9.jpg" alt="Producto 9">
        <h2>Estrella Floral</h2>
        <p>$16.000 COP</p>
        <button class="boton-carrito"><img src="Assets/CAR.png" alt="Agregar al carrito"></button>
      </div>

    
    </div>
  </main>

  <!-- FOOTER -->
  <footer class="footer">
    <div class="volver-arriba">
      <a href="#top">Volver arriba ↑</a>
    </div>

    <div class="footer-superior">
      <img src="Assets/PAPERGARDEN.png" alt="Logo Paper Garden" class="footer-logo-pg" />
      <a href="https://www.instagram.com/paper_garden.co/" target="_blank">
        <img src="Assets/IG.png" alt="Instagram" class="footer-instagram" />
      </a>
      <p class="footer-nombre">Paper Garden</p>
    </div>

    <div class="footer-contenido">
      <p class="footer-texto">&copy; 2025 PAPER GARDEN | Diseño web: VARTS</p>
      <img src="Assets/VARTS.png" alt="Logo VARTS" class="footer-logo" />
    </div>
  </footer>

  <!-- SCRIPT DE FILTRADO -->
  <script>
    function toggleMenu() {
      const menu = document.getElementById('opcionesFiltro');
      const visible = menu.style.display === 'block';
      menu.style.display = visible ? 'none' : 'block';
    }

    function filtrarCategoria(categoria) {
      const productos = document.querySelectorAll('.producto');
      productos.forEach(prod => {
        const cat = prod.getAttribute('data-categoria');
        prod.style.display = (categoria === 'todos' || categoria === cat) ? 'block' : 'none';
      });
      document.getElementById('opcionesFiltro').style.display = 'none';
    }

    document.addEventListener('click', function (e) {
      const menu = document.getElementById('opcionesFiltro');
      const boton = document.querySelector('.boton-filtro');
      if (!menu.contains(e.target) && !boton.contains(e.target)) {
        menu.style.display = 'none';
      }
    });
  </script>

  <script>
function toggleMenu() {
  const filtro = document.querySelector(".filtro-categorias");
  filtro.classList.toggle("abierto");
}

function filtrar(categoria) {
  const productos = document.querySelectorAll(".producto");
  document.getElementById("filtro-label").textContent = capitalize(categoria);
  document.querySelector(".filtro-categorias").classList.remove("abierto");

  productos.forEach(prod => {
    const cat = prod.getAttribute("data-categoria");
    prod.style.display = (categoria === "todos" || cat === categoria) ? "block" : "none";
  });
}

function capitalize(text) {
  return text.charAt(0).toUpperCase() + text.slice(1);
}
</script>


</body>
</html>
