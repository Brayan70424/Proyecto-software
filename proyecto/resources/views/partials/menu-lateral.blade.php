{{-- Menú lateral de todas las pantallas privadas.
     Uso: @include('partials.menu-lateral', ['activo' => 'tareas'])
     $activo puede ser: panel, tareas, calendario, estadisticas o perfil. --}}
@php
  $enlaces = [
    'panel'        => ['Inicio',       'bx-home-alt-2',     route('panel')],
    'tareas'       => ['Mis tareas',   'bx-task',           route('tareas')],
    'calendario'   => ['Calendario',   'bx-calendar',       route('calendario')],
    'estadisticas' => ['Estadísticas', 'bx-bar-chart-alt-2', null],
    'perfil'       => ['Perfil',       'bx-user',           route('perfil')],
  ];
@endphp
<aside class="menu-lateral">
  <a class="marca marca-lateral" href="{{ route('panel') }}">
    <span class="marca-icono"><img src="{{ asset('assets/logo-hoja.png') }}" alt="" class="marca-imagen"></span>
    <span>CalenDay</span>
  </a>

  <p class="etiqueta-menu">Menú</p>
  <nav>
    <ul class="enlaces-menu">
      @foreach ($enlaces as $clave => [$texto, $icono, $url])
        <li>
          @if ($url === null)
            <span class="enlace-menu enlace-menu-inactivo"><i class="bx {{ $icono }}"></i><span>{{ $texto }}</span><span class="etiqueta-pronto">Pronto</span></span>
          @else
          <a class="enlace-menu {{ $activo === $clave ? 'enlace-menu-activo' : '' }}" href="{{ $url }}" @if ($activo === $clave) aria-current="page" @endif>
            <i class="bx {{ $icono }}"></i><span>{{ $texto }}</span>
          </a>
          @endif
        </li>
      @endforeach
    </ul>
  </nav>

  <ul class="enlaces-inferiores">
    <li>@include('partials.selector-tema', ['clase' => 'selector-tema-lateral'])</li>
    <li><button class="enlace-menu" id="boton-cerrar-sesion" type="button"><i class="bx bx-log-out"></i><span>Cerrar sesión</span></button></li>
  </ul>
</aside>
