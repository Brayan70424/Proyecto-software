{{-- Botones para cambiar de tema. Uso: @include('partials.selector-tema', ['clase' => 'selector-tema-lateral']) --}}
<div class="selector-tema {{ $clase ?? '' }}" role="group" aria-label="Apariencia">
  <button class="boton-tema" type="button" data-tema="claro" aria-label="Modo claro" title="Modo claro" aria-pressed="false"><i class="bx bx-sun"></i></button>
  <button class="boton-tema" type="button" data-tema="oscuro" aria-label="Modo oscuro" title="Modo oscuro" aria-pressed="false"><i class="bx bx-moon"></i></button>
  <button class="boton-tema" type="button" data-tema="daltonismo" aria-label="Modo daltonismo" title="Modo daltonismo" aria-pressed="false"><i class="bx bx-show"></i></button>
</div>
