<!-- Navbar Start -->
<nav class="navbar navbar-expand-lg navbar-light bg-white sticky-top shadow-sm">
    <div class="container-fluid">
        <a href="{{ url('/') }}" class="navbar-brand d-flex align-items-center">
            <img src="{{ asset('pagina-web/img/logo.png') }}" alt="Logo" class="img-fluid" style="height: 40px; width: auto; margin-right: 10px;">
            <span class="text-primary h6 m-0">Colegio de <br>Economistas</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarCollapse">
            <ul class="navbar-nav ms-auto">
                <!-- Inicio -->
                <li class="nav-item">
                    <a href="{{ route('home') }}" class="nav-link {{ request()->is('/') ? 'active' : '' }}">Inicio</a>
                </li>

                <!-- Sección Institucional -->
                <li class="nav-item dropdown {{ request()->is('institucional*') ? 'active' : '' }}">
                    <a href="#" class="nav-link dropdown-toggle {{ request()->is('institucional*') ? 'active' : '' }}" data-bs-toggle="dropdown">Institucional</a>
                    <ul class="dropdown-menu">
                        <li><a href="{{ route('mision-vision') }}" class="dropdown-item {{ request()->is('mision-vision') ? 'active' : '' }}">Misión y Visión</a></li>
                        <li><a href="{{ route('resena-historica') }}" class="dropdown-item {{ request()->is('resena-historica') ? 'active' : '' }}">Reseña Histórica</a></li>
                        <li><a href="{{ route('consejo-directivo') }}" class="dropdown-item {{ request()->is('consejo-directivo') ? 'active' : '' }}">Consejo Directivo</a></li>
                        <li><a href="{{ route('mensaje-decano') }}" class="dropdown-item {{ request()->is('mensaje-decano') ? 'active' : '' }}">Mensaje del Decano</a></li>
                        <li><a href="{{ route('ley-economista') }}" class="dropdown-item {{ request()->is('ley-economista') ? 'active' : '' }}">Ley Economista</a></li>
                    </ul>
                </li>

                <!-- Sección Colegiado -->
                <li class="nav-item dropdown {{ request()->is('colegiado*') ? 'active' : '' }}">
                    <a href="#" class="nav-link dropdown-toggle {{ request()->is('colegiado*') ? 'active' : '' }}" data-bs-toggle="dropdown">Colegiado</a>
                    <ul class="dropdown-menu">
                        <li><a href="{{ route('colegiado/consulta-habilitacion') }}" class="dropdown-item {{ request()->is('colegiado/consulta-habilitacion') ? 'active' : '' }}">Consulta Habilitación</a></li>
                        <li><a href="{{ route('colegiado/actividad-deportiva') }}" class="dropdown-item {{ request()->is('colegiado/actividad-deportiva') ? 'active' : '' }}">Actividad Deportiva</a></li>
                    </ul>
                </li>

                <!-- Nuevo Colegiado -->
                <li class="nav-item dropdown {{ request()->is('nuevo-colegiado*') ? 'active' : '' }}">
                    <a href="#" class="nav-link dropdown-toggle {{ request()->is('nuevo-colegiado*') ? 'active' : '' }}" data-bs-toggle="dropdown">Nuevo Colegiado</a>
                    <ul class="dropdown-menu">
                        <li><a href="{{ route('requisitos') }}" class="dropdown-item {{ request()->is('requisitos') ? 'active' : '' }}">Requisitos</a></li>
                        <li><a href="{{ route('colegiaturas-presenciales') }}" class="dropdown-item {{ request()->is('colegiaturas-presenciales') ? 'active' : '' }}">Colegiaturas Presenciales</a></li>
                        <li><a href="{{ route('cronogramas-colegiaturas') }}" class="dropdown-item {{ request()->is('cronogramas-colegiaturas') ? 'active' : '' }}">Cronogramas</a></li>
                    </ul>
                </li>

                <!-- Sección Servicio -->
                <li class="nav-item dropdown {{ request()->is('servicio*') ? 'active' : '' }}">
                    <a href="#" class="nav-link dropdown-toggle {{ request()->is('servicio*') ? 'active' : '' }}" data-bs-toggle="dropdown">Servicio</a>
                    <ul class="dropdown-menu">
                        <li><a href="{{ route('evento-institucional') }}" class="dropdown-item {{ request()->is('evento-institucional') ? 'active' : '' }}">Evento Institucional</a></li>
                        <li><a href="{{ route('bolsa-trabajo') }}" class="dropdown-item {{ request()->is('bolsa-trabajo') ? 'active' : '' }}">Bolsa de Trabajo</a></li>
                        <li><a href="{{ route('revista-economica') }}" class="dropdown-item {{ request()->is('revista-economica') ? 'active' : '' }}">Revista Económica</a></li>
                    </ul>
                </li>

                <!-- Sección Cursos -->
                <li class="nav-item dropdown {{ request()->is('cursos*') ? 'active' : '' }}">
                    <a href="#" class="nav-link dropdown-toggle {{ request()->is('cursos*') ? 'active' : '' }}" data-bs-toggle="dropdown">Cursos</a>
                    <ul class="dropdown-menu">
                        <li><a href="{{ route('cursos-eventos') }}" class="dropdown-item {{ request()->is('cursos-eventos') ? 'active' : '' }}">Cursos y Eventos</a></li>
                        <li><a href="{{ route('diplomados') }}" class="dropdown-item {{ request()->is('diplomados') ? 'active' : '' }}">Diplomados</a></li>
                    </ul>
                </li>

                <!-- Contacto -->
                <li class="nav-item">
                    <a href="{{ route('contacto') }}" class="nav-link {{ request()->is('contacto') ? 'active' : '' }}">Contacto</a>
                </li>
            </ul>

            <!-- Botón Solicitar Colegiatura -->
            <a href="{{ route('solicitar-colegiatura') }}" class="btn btn-primary py-2 px-4 d-none d-lg-block">Consulta <br>Colegiado <i class="fa fa-search ms-3"></i></a>
        </div>
    </div>
</nav>
<!-- Navbar End -->

