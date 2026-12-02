@extends('layouts.app')

@section('titulo', 'Perfil')

@section('contenido')
  <div class="aplicacion">
    @include('partials.menu-lateral', ['activo' => 'perfil'])

    <div class="zona-principal">
      @include('partials.barra-superior')

      <main class="contenido-principal">
        <section class="encabezado-pagina">
          <div>
            <span class="sobre-titulo">Tu información</span>
            <h1>Perfil</h1>
            <p>Haz que este espacio se sienta tuyo.</p>
          </div>
        </section>

        <div class="perfil-disposicion">
          <section class="tarjeta-perfil">
            <span class="avatar-grande">{{ mb_substr($usuario->nombre, 0, 1) }}</span>
            <h2>{{ $usuario->nombre }}</h2>
            <p>{{ $usuario->correo }}</p>

            <div class="dato-perfil">
              <strong>{{ $completadas }}</strong>
              <span>{{ $completadas === 1 ? 'tarea completada' : 'tareas completadas' }} en total</span>
            </div>
          </section>

          <section class="tarjeta">
            <header class="encabezado-tarjeta">
              <div>
                <span class="sobre-titulo">Datos personales</span>
                <h2>Tu información</h2>
              </div>
            </header>

            @if (session('exito'))
              <p class="nota-exito" role="status"><i class="bx bx-check-circle"></i> {{ session('exito') }}</p>
            @endif

            <form method="POST" action="{{ route('perfil.update') }}" novalidate>
              @csrf
              @method('PUT')

              <div class="campos-en-fila">
                <div class="campo">
                  <label for="nombre">Nombre completo</label>
                  <input id="nombre" name="nombre" type="text" maxlength="100" value="{{ old('nombre', $usuario->nombre) }}" autocomplete="name" required>
                  @error('nombre')
                    <small class="error-campo">{{ $message }}</small>
                  @enderror
                </div>

                <div class="campo">
                  <label for="correo">Correo electrónico</label>
                  <input id="correo" name="correo" type="email" maxlength="150" value="{{ old('correo', $usuario->correo) }}" autocomplete="email" required>
                  @error('correo')
                    <small class="error-campo">{{ $message }}</small>
                  @enderror
                </div>
              </div>

              <div class="acciones-ventana">
                <a class="boton-secundario" href="{{ route('perfil') }}">Cancelar</a>
                <button class="boton-principal" type="submit">Guardar cambios</button>
              </div>
            </form>
          </section>
        </div>
      </main>
    </div>
  </div>

  <script src="{{ asset('js/sesion.js') }}"></script>
  <script>
    document.getElementById('boton-cerrar-sesion').addEventListener('click', cerrarSesion);
  </script>
@endsection
