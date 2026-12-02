@extends('layouts.app')

@section('titulo', 'Estadísticas')

@section('contenido')
  <div class="aplicacion">
    @include('partials.menu-lateral', ['activo' => 'estadisticas'])

    <div class="zona-principal">
      @include('partials.barra-superior')

      <main class="contenido-principal">
        <section class="encabezado-pagina">
          <div>
            <span class="sobre-titulo">Tu ritmo, en perspectiva</span>
            <h1>Estadísticas</h1>
            <p>Conoce tus avances y celebra cada logro.</p>
          </div>
        </section>

        <div class="tarjetas-estadisticas">
          <section class="tarjeta-dato tarjeta-dato-destacada">
            <span class="etiqueta-dato">Tasa de finalización</span>
            <strong class="numero-dato">{{ $tasa }}%</strong>
            <span class="texto-dato">de todas tus tareas</span>
          </section>

          <section class="tarjeta tarjeta-dato">
            <span class="etiqueta-dato"><span class="punto punto-pendiente"></span> Pendientes</span>
            <strong class="numero-dato">{{ $conteos['Pendiente'] }}</strong>
            <span class="texto-dato">tareas por empezar</span>
          </section>

          <section class="tarjeta tarjeta-dato">
            <span class="etiqueta-dato"><span class="punto punto-en-progreso"></span> En progreso</span>
            <strong class="numero-dato">{{ $conteos['En progreso'] }}</strong>
            <span class="texto-dato">tareas en curso</span>
          </section>

          <section class="tarjeta tarjeta-dato">
            <span class="etiqueta-dato"><span class="punto punto-completada"></span> Completadas</span>
            <strong class="numero-dato">{{ $conteos['Completada'] }}</strong>
            <span class="texto-dato">tareas terminadas</span>
          </section>
        </div>

        <section class="tarjeta">
          <header class="encabezado-tarjeta">
            <div>
              <span class="sobre-titulo">Distribución</span>
              <h2>Tareas por estado</h2>
            </div>
            <span class="contador">{{ $total }} {{ $total === 1 ? 'tarea' : 'tareas' }}</span>
          </header>

          @if ($total === 0)
            <p class="mensaje-vacio">Aún no tienes tareas. <a class="enlace-ver-todas-inline" href="{{ route('tareas') }}">Crea la primera en Mis tareas</a>.</p>
          @else
            @php
              $barras = [
                'Pendiente'   => ['Pendientes',  'pendiente'],
                'En progreso' => ['En progreso', 'en-progreso'],
                'Completada'  => ['Completadas', 'completada'],
              ];
            @endphp
            <div class="grafico-barras" role="img" aria-label="Tareas por estado: {{ $conteos['Pendiente'] }} pendientes, {{ $conteos['En progreso'] }} en progreso, {{ $conteos['Completada'] }} completadas">
              @foreach ($barras as $estado => [$nombre, $clase])
                @php $porcentaje = (int) round($conteos[$estado] / $total * 100); @endphp
                <div class="barra-columna">
                  <span class="barra-valor">{{ $conteos[$estado] }} <small>({{ $porcentaje }}%)</small></span>
                  <div class="barra-caja">
                    <div class="barra-relleno barra-{{ $clase }}" style="height: {{ $porcentaje }}%"></div>
                  </div>
                  <span class="barra-nombre"><span class="punto punto-{{ $clase }}"></span> {{ $nombre }}</span>
                </div>
              @endforeach
            </div>
          @endif
        </section>
      </main>
    </div>
  </div>

  <script src="{{ asset('js/sesion.js') }}"></script>
  <script>
    document.getElementById('boton-cerrar-sesion').addEventListener('click', cerrarSesion);
  </script>
@endsection
