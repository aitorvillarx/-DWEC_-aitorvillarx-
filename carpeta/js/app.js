const formulario = document.getElementById("formulario-grupo");
const nombreInput = document.getElementById("nombre-grupo");
const estiloInput = document.getElementById("estilo-grupo");
const mensaje = document.getElementById("mensaje");
const contador = document.getElementById("contador");
const listaGrupos = document.getElementById("lista-grupos");
const btnResaltar = document.getElementById("btn-resaltar");
const btnLimpiar = document.getElementById("btn-limpiar");
const titulo = document.getElementById("titulo");

function anadirGrupo(nombre, estilo) {
  const li = document.createElement("li");
  li.textContent = nombre + " (" + estilo + ")";
  listaGrupos.appendChild(li);
}

anadirGrupo("Kortatu", "Punk");
anadirGrupo("Zea Mays", "Rock");
anadirGrupo("Esne Beltza", "Folk");
contador.textContent = "Total de grupos: " + listaGrupos.children.length;

formulario.addEventListener("submit", function (event) {
  event.preventDefault();

  const nombre = nombreInput.value.trim();
  const estilo = estiloInput.value;

  if (nombre === "") {
    mensaje.textContent = "Debes escribir un nombre de grupo";
    mensaje.style.color = "red";
  } else {
    anadirGrupo(nombre, estilo);
    nombreInput.value = "";
    contador.textContent = "Total de grupos: " + listaGrupos.children.length;
    mensaje.textContent = "Grupo añadido correctamente";
    mensaje.style.color = "green";
  }
});

btnResaltar.addEventListener("click", function () {
  titulo.className = titulo.className === "destacado" ? "" : "destacado";
});

btnLimpiar.addEventListener("click", function () {
  listaGrupos.innerHTML = "";
  contador.textContent = "Total de grupos: 0";
  mensaje.textContent = "";
});
