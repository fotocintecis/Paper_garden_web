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
