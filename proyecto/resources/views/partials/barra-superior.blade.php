{{-- Barra superior para las pantallas que se dibujan desde el servidor (perfil y estadísticas) --}}
<header class="barra-superior">
  <form class="buscador" role="search" action="{{ route('tareas') }}" method="get">
    <i class="bx bx-search"></i>
    <input id="buscador-tareas" type="search" name="busqueda" placeholder="Buscar tareas..." aria-label="Buscar tareas">
  </form>

  @include('partials.selector-tema', ['clase' => 'selector-tema-barra'])

  <a class="perfil-usuario" href="{{ route('perfil') }}">
    <span class="avatar-usuario">{{ mb_substr(auth()->user()->nombre, 0, 1) }}</span>
    <span class="datos-usuario">
      <strong>{{ auth()->user()->nombre }}</strong>
      <span>{{ auth()->user()->correo }}</span>
    </span>
  </a>
</header>
