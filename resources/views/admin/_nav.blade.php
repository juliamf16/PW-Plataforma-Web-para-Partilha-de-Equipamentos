{{-- Separadores da gestão + erros (ex.: não se pode apagar) --}}
<nav class="filters" aria-label="Gestão">
    <a href="{{ route('admin.equipments.index') }}" class="chip {{ request()->routeIs('admin.equipments.*') ? 'chip-active' : '' }}">Equipamentos</a>
    <a href="{{ route('admin.users.index') }}" class="chip {{ request()->routeIs('admin.users.*') ? 'chip-active' : '' }}">Utilizadores</a>
    <a href="{{ route('admin.reservations.index') }}" class="chip {{ request()->routeIs('admin.reservations.*') ? 'chip-active' : '' }}">Reservas</a>
    <a href="{{ route('admin.records.index') }}" class="chip {{ request()->routeIs('admin.records.*') ? 'chip-active' : '' }}">Registos</a>
</nav>

@foreach ($errors->all() as $error)
    <p class="form-error">{{ $error }}</p>
@endforeach
