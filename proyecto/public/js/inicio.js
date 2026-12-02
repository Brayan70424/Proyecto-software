function contarPorEstado(tareas, estado) {
  return tareas.filter(function (tarea) {
    return tarea.estado === estado;
  }).length;
}

function pintarProgreso(tareasDeHoy) {
  const completadas = contarPorEstado(tareasDeHoy, 'Completada');
  let porcentaje = 0;
  let titulo = 'Sigue avanzando';

  if (tareasDeHoy.length > 0) {
    porcentaje = Math.round((completadas / tareasDeHoy.length) * 100);
  }

  if (tareasDeHoy.length === 0) {
    titulo = 'Día libre';
  } else if (porcentaje === 100) {
    titulo = '¡Día completado!';
  }

  document.getElementById('tareas-completadas-hoy').textContent = completadas;
  document.getElementById('tareas-totales-hoy').textContent = tareasDeHoy.length;
  document.getElementById('porcentaje-progreso').textContent = porcentaje + '%';
  document.getElementById('titulo-progreso').textContent = titulo;
  document.getElementById('anillo-progreso').style.setProperty('--porcentaje', porcentaje);
}

function pintarMiniCalendario(hoy) {
  const fecha = textoAFecha(hoy);
  const contenedor = document.getElementById('mini-calendario');
  const iniciales = ['L', 'M', 'X', 'J', 'V', 'S', 'D'];

  document.getElementById('titulo-mini-calendario').textContent = nombreDelMes(fecha.getFullYear(), fecha.getMonth());
  contenedor.innerHTML = '';

  for (const inicial of iniciales) {
    const celda = document.createElement('span');
    celda.className = 'mini-dia-semana';
    celda.textContent = inicial;
    contenedor.appendChild(celda);
  }

  for (const dia of celdasDelMes(fecha.getFullYear(), fecha.getMonth())) {
    const celda = document.createElement('span');

    if (dia !== null) {
      celda.textContent = textoAFecha(dia).getDate();

      if (tareasDelDia(dia).length > 0) {
        celda.classList.add('mini-dia-con-tareas');
      }

      if (dia === hoy) {
        celda.classList.add('mini-dia-hoy');
      }
    }

    contenedor.appendChild(celda);
  }
}

function actualizarInicio() {
  const hoy = fechaDeHoy();
  const todas = listarTareas();
  const tareasDeHoy = tareasDelDia(hoy);

  document.getElementById('saludo-usuario').textContent = usuarioActual().nombre;
  document.getElementById('fecha-de-hoy').textContent = fechaLarga(hoy);
  document.getElementById('contador-hoy').textContent = tareasDeHoy.length + ' tareas';
  document.getElementById('cantidad-pendiente').textContent = contarPorEstado(todas, 'Pendiente');
  document.getElementById('cantidad-en-progreso').textContent = contarPorEstado(todas, 'En progreso');
  document.getElementById('cantidad-completada').textContent = contarPorEstado(todas, 'Completada');

  pintarProgreso(tareasDeHoy);
  pintarLista('lista-tareas-hoy', tareasDeHoy, 'No tienes tareas para hoy.');
  pintarMiniCalendario(hoy);
  pintarRecordatorios(hoy);
}

// Los dos paneles de recordatorio: tareas vencidas y pendientes de hoy.
const MAXIMO_VENCIDAS = 5;

function pintarRecordatorios(hoy) {
  const vencidas = tareasVencidas(hoy);
  const pendientes = tareasPendientesHoy(hoy);
  const enlace = document.getElementById('enlace-vencidas');

  document.getElementById('contador-vencidas').textContent = vencidas.length + (vencidas.length === 1 ? ' vencida' : ' vencidas');
  document.getElementById('contador-pendientes-hoy').textContent = pendientes.length + (pendientes.length === 1 ? ' tarea' : ' tareas');

  pintarLista('lista-tareas-vencidas', vencidas.slice(0, MAXIMO_VENCIDAS), 'No tienes tareas vencidas.');
  pintarLista('lista-tareas-pendientes-hoy', pendientes, '¡Estás al día con lo de hoy!');

  // Si hay más de las que caben en el panel, se ofrece ver el resto en Mis tareas
  enlace.hidden = vencidas.length <= MAXIMO_VENCIDAS;
  enlace.textContent = 'Ver todas (' + vencidas.length + ')';
}

prepararPagina(actualizarInicio);
