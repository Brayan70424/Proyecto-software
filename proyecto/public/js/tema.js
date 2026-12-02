// Temas disponibles: claro (por defecto), oscuro y daltonismo.
// La elección se guarda en el navegador (localStorage) para recordarla.
const TEMAS = ['claro', 'oscuro', 'daltonismo'];

function temaGuardado() {
  const tema = localStorage.getItem('tema');

  if (TEMAS.includes(tema)) {
    return tema;
  }

  return 'claro';
}

function marcarBotonesDeTema(tema) {
  for (const boton of document.querySelectorAll('.boton-tema')) {
    boton.setAttribute('aria-pressed', boton.dataset.tema === tema);
  }
}

function aplicarTema(tema) {
  document.documentElement.dataset.tema = tema;
  localStorage.setItem('tema', tema);
  marcarBotonesDeTema(tema);
}

// Se aplica de inmediato (este script va en el <head>) para que la página
// no parpadee en claro antes de pasar al tema elegido.
document.documentElement.dataset.tema = temaGuardado();

document.addEventListener('DOMContentLoaded', function () {
  marcarBotonesDeTema(temaGuardado());

  for (const boton of document.querySelectorAll('.boton-tema')) {
    boton.addEventListener('click', function () {
      aplicarTema(boton.dataset.tema);
    });
  }
});
