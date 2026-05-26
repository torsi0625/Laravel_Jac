<nav class="side-menu" aria-label="Menu gestionale">
    <h2>gestionale</h2>
    <a href="{{ url('/studenti') }}" class="{{ request()->is('studenti') ? 'active' : '' }}">Studenti</a>
    <a href="{{ url('/professori') }}" class="{{ request()->is('professori') ? 'active' : '' }}">Professori</a>
</nav>
