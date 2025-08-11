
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
