   <!-- Navbar Start -->
<nav class="navbar navbar-expand-lg navbar-light bg-white sticky-top p-0">
    <a href="{{ url('/') }}" class="navbar-brand d-flex align-items-center px-4 px-lg-5">
        <img src="{{ asset('pagina-web/img/logo.png') }}" alt="Logo Colegio de Economistas de Puno" style="height: 40px; width: auto; margin-right: 10px;">
        <h6 class="m-0 text-primary">Colegio de Economistas</h6>
    </a>
    <button class="navbar-toggler me-4" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
        <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarCollapse">
        <div class="navbar-nav ms-auto p-4 p-lg-0">
            <!-- Home Link -->
            <a href="{{ url('/') }}" class="nav-item nav-link {{ request()->is('/') ? 'active' : '' }}">Inicio</a>

            <!-- Institutional Dropdown -->
            <div class="nav-item dropdown">
                <a href="#" class="nav-link dropdown-toggle {{ request()->is('mision-vision') || request()->is('resena-histotica') || request()->is('consejo-directivo') || request()->is('mensaje-decano') || request()->is('ley-economista') ? 'active' : '' }}" data-bs-toggle="dropdown">Institucional</a>
                <div class="dropdown-menu fade-up m-0">
                    <a href="{{ url('mision-vision') }}" class="dropdown-item">Misión y Visión</a>
                    <a href="{{ url('resena-histotica') }}" class="dropdown-item">Reseña Histórica</a>
                    <a href="{{ url('consejo-directivo') }}" class="dropdown-item">Consejo Directivo</a>
                    <a href="{{ url('mensaje-decano') }}" class="dropdown-item">Mensaje del Decano</a>
                    <a href="{{ url('ley-economista') }}" class="dropdown-item">Ley del Economista</a>
                </div>
            </div>

            <!-- Collegiate Dropdown -->
            <div class="nav-item dropdown">
                <a href="#" class="nav-link dropdown-toggle {{ request()->is('consulta-habilitacion') || request()->is('actividad-deportiva') ? 'active' : '' }}" data-bs-toggle="dropdown">Colegiado</a>
                <div class="dropdown-menu fade-up m-0">
                    <a href="{{ url('consulta-habilitacion') }}" class="dropdown-item">Consulta Habilitación</a>
                    <a href="{{ url('actividad-deportiva') }}" class="dropdown-item">Actividad Deportiva</a>
                </div>
            </div>

            <!-- New Collegiate Dropdown -->
            <div class="nav-item dropdown">
                <a href="#" class="nav-link dropdown-toggle {{ request()->is('requisitos') || request()->is('colegiaturas-presenciales') || request()->is('cronogramas-colegiaturas') ? 'active' : '' }}" data-bs-toggle="dropdown">Nuevo Colegiado</a>
                <div class="dropdown-menu fade-up m-0">
                    <a href="{{ url('requisitos') }}" class="dropdown-item">Requisitos</a>
                    <a href="{{ url('colegiaturas-presenciales') }}" class="dropdown-item">Colegiaturas Presenciales</a>
                    <a href="{{ url('cronogramas-colegiaturas') }}" class="dropdown-item">Cronogramas</a>
                </div>
            </div>

            <!-- Service Dropdown -->
            <div class="nav-item dropdown">
                <a href="#" class="nav-link dropdown-toggle {{ request()->is('evento-institucional') || request()->is('bolsa-trabajo') || request()->is('revista-economica') ? 'active' : '' }}" data-bs-toggle="dropdown">Servicios</a>
                <div class="dropdown-menu fade-up m-0">
                    <a href="{{ url('evento-institucional') }}" class="dropdown-item">Evento Institucional</a>
                    <a href="{{ url('bolsa-trabajo') }}" class="dropdown-item">Bolsa de Trabajo</a>
                    <a href="{{ url('revista-economica') }}" class="dropdown-item">Revista Económica</a>
                </div>
            </div>

            <!-- Courses Dropdown -->
            <div class="nav-item dropdown">
                <a href="#" class="nav-link dropdown-toggle {{ request()->is('cursos-eventos') || request()->is('diplomados') ? 'active' : '' }}" data-bs-toggle="dropdown">Cursos</a>
                <div class="dropdown-menu fade-up m-0">
                    <a href="{{ url('cursos-eventos') }}" class="dropdown-item">Cursos y Eventos</a>
                    <a href="{{ url('diplomados') }}" class="dropdown-item">Diplomados</a>
                </div>
            </div>

            <!-- Contact Link -->
            <a href="{{ url('contacto') }}" class="nav-item nav-link {{ request()->is('contacto') ? 'active' : '' }}">Contacto</a>
        </div>
        <a href="{{ url('quote') }}" class="btn btn-primary py-4 px-lg-5 d-none d-lg-block">Solicitar Colegiatura <i class="fa fa-arrow-right ms-3"></i></a>
    </div>
</nav>
<!-- Navbar End -->

   
   
   
   
   
   <!-- Navbar Start -->
    {{-- <nav class="navbar navbar-expand-lg bg-white navbar-light sticky-top p-0">
        <a href="index.html" class="navbar-brand d-flex align-items-center px-4 px-lg-5">
            <h2 class="m-0 text-primary">Colegio de Economistas</h2>
        </a>
        <button type="button" class="navbar-toggler me-4" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarCollapse">
            <div class="navbar-nav ms-auto p-4 p-lg-0">
                <a href="index.html" class="nav-item nav-link active">Inicio</a>
                <a href="about.html" class="nav-item nav-link">About</a>
                <a href="service.html" class="nav-item nav-link">Service</a>
                <a href="project.html" class="nav-item nav-link">Project</a>
                <div class="nav-item dropdown">
                    <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Pages</a>
                    <div class="dropdown-menu fade-up m-0">
                        <a href="feature.html" class="dropdown-item">Feature</a>
                        <a href="quote.html" class="dropdown-item">Free Quote</a>
                        <a href="team.html" class="dropdown-item">Our Team</a>
                        <a href="testimonial.html" class="dropdown-item">Testimonial</a>
                        <a href="404.html" class="dropdown-item">404 Page</a>
                    </div>
                </div>
                <a href="contact.html" class="nav-item nav-link">Contact</a>
            </div>
            <a href="" class="btn btn-primary py-4 px-lg-5 d-none d-lg-block">Get A Quote<i class="fa fa-arrow-right ms-3"></i></a>
        </div>
    </nav> --}}
    <!-- Navbar End -->

    <!-- Navbar Start -->
    {{-- <nav class="navbar navbar-expand-lg bg-white navbar-light sticky-top p-0">
        <a href="index.html" class="navbar-brand d-flex align-items-center px-4 px-lg-5">
            <img src="{{ asset('pagina-web/img/logo.png') }}" alt="Logo Colegio de Economistas de Puno"
                style="height: 40px; width: auto; margin-right: 10px;">
            <h6 class="m-0 text-primary">Colegio de Economistas <br> de Puno</h6>
        </a>
        <button type="button" class="navbar-toggler me-4" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarCollapse">
            <div class="navbar-nav ms-auto p-4 p-lg-0">
                <a href="index.html" class="nav-item nav-link active">INICIO</a>
                <div class="nav-item dropdown">
                    <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">INSTITUCIONAL</a>
                    <div class="dropdown-menu fade-up m-0">
                        <a href="mision-vision" class="dropdown-item">MISION Y VISION</a>
                        <a href="resena-histotica" class="dropdown-item">RESEÑA HISTORICA</a>
                        <a href="consejo-directivo" class="dropdown-item">CONSEJO DIRECTIVO</a>
                        <a href="mensaje-decano" class="dropdown-item">MENSAJE DECANO</a>
                        <a href="ley-economista" class="dropdown-item">LEY ECONOMISTA</a>
                    </div>
                </div>
                <div class="nav-item dropdown">
                    <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">COLEGIADO</a>
                    <div class="dropdown-menu fade-up m-0">
                        <a href="consulta-habilitacion" class="dropdown-item">CONSULTA DE HABILITACION</a>
                        <a href="actividad-deportiva" class="dropdown-item">ACTIVIDAD DEPORTIVA</a>
                    </div>
                </div> 
                <div class="nav-item dropdown">
                    <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">NUEVO COLEGIADO</a>
                    <div class="dropdown-menu fade-up m-0">
                        <a href="requisitos" class="dropdown-item">REQUISITOS</a>
                        <a href="colegiaturas-presenciales" class="dropdown-item">COLEGIATURAS PRESENCIALES</a>
                        <a href="cronogramas-colegiaturas" class="dropdown-item">CRONOGRAMAS DE COLEGIATURAS</a>
                    </div>
                </div>
                <div class="nav-item dropdown">
                    <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">SERVICIO</a>
                    <div class="dropdown-menu fade-up m-0">
                        <a href="evento-institucional" class="dropdown-item">EVENTO INSTITUCIONAL</a>
                        <a href="bolsa-trabajo" class="dropdown-item">BOLSA DE TRABAJO</a>
                        <a href="revista-economica" class="dropdown-item">REVISTA ECONOMICA</a>
                    </div>
                </div>
                <div class="nav-item dropdown">
                    <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">CURSOS</a>
                    <div class="dropdown-menu fade-up m-0">
                        <a href="cursos-eventos" class="dropdown-item">CURSOS Y EVENTOS</a>
                        <a href="diplomados" class="dropdown-item">DIPLOMADOS</a>
                    </div>
                </div>
                <a href="contacto" class="nav-item nav-link">CONTACTO</a>
            </div>
            <a href="quote.html" class="btn btn-primary py-4 px-lg-5 d-none d-lg-block">Solicitar Colegiatura<i
                    class="fa fa-arrow-right ms-3"></i></a>
        </div>
    </nav> --}}
    <!-- Navbar End -->
