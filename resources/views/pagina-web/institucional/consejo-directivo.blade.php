@extends('pagina-web.layouts.master')

@section('title', 'Inicio')

@push('css')
    <style>
        .team-member img {
            border-radius: 0.5rem;
            height: 250px;
            object-fit: cover;
        }

        .team-member .card-body {
            background-color: #fff;
            padding: 1.5rem;
        }

        .team-member h5 {
            color: #007bff;
        }

        .team-member p {
            font-weight: bold;
            color: #333;
        }
    </style>
@endpush

@section('content')
    <!-- Page Header Start -->
    <div class="container-fluid page-header py-5 mb-5">
        <div class="container py-5">
            <h1 class="display-3 text-white mb-3 animated slideInDown">About Us</h1>
            <nav aria-label="breadcrumb animated slideInDown">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a class="text-white" href="#">Home</a></li>
                    <li class="breadcrumb-item"><a class="text-white" href="#">Pages</a></li>
                    <li class="breadcrumb-item text-white active" aria-current="page">About</li>
                </ol>
            </nav>
        </div>
    </div>
    <!-- Page Header End -->


    <!-- Consejo Directivo Start -->
    <div class="container-fluid py-5 bg-light">
        <div class="container">
            <div class="section-title text-center">
                <h1 class="display-5 mb-5">Consejo Directivo</h1>
                <p class="mb-4">Conoce a los líderes que impulsan el Colegio de Economistas de Puno.</p>
            </div>

            <div class="row g-4">
                <!-- Decano -->
                <div class="col-lg-3 col-md-6">
                    <div class="team-member card shadow-sm text-center">
                        <img src="img/decano.jpg" class="card-img-top" alt="Decano Econ. Elisban Jorge Bedoya Aza">
                        <div class="card-body">
                            <h5 class="card-title">Decano</h5>
                            <p class="card-text"><strong>Econ. Elisban Jorge Bedoya Aza</strong></p>
                        </div>
                    </div>
                </div>

                <!-- Vice-Decano -->
                <div class="col-lg-3 col-md-6">
                    <div class="team-member card shadow-sm text-center">
                        <img src="img/vice-decano.jpg" class="card-img-top" alt="Vice-Decano Econ. Eusebio Benique Olivera">
                        <div class="card-body">
                            <h5 class="card-title">Vice-Decano</h5>
                            <p class="card-text"><strong>Econ. Eusebio Benique Olivera</strong></p>
                        </div>
                    </div>
                </div>

                <!-- Secretario -->
                <div class="col-lg-3 col-md-6">
                    <div class="team-member card shadow-sm text-center">
                        <img src="img/secretario.jpg" class="card-img-top"
                            alt="Secretario Ing. Econ. Elizabeth Dianira Castillo Vilca">
                        <div class="card-body">
                            <h5 class="card-title">Secretario</h5>
                            <p class="card-text"><strong>Ing. Econ. Elizabeth Dianira Castillo Vilca</strong></p>
                        </div>
                    </div>
                </div>

                <!-- Director de economía -->
                <div class="col-lg-3 col-md-6">
                    <div class="team-member card shadow-sm text-center">
                        <img src="img/economia.jpg" class="card-img-top"
                            alt="Director de Economía Econ. Jose Alfonso La Torre Enriquez">
                        <div class="card-body">
                            <h5 class="card-title">Director de Economía</h5>
                            <p class="card-text"><strong>Econ. Jose Alfonso La Torre Enriquez</strong></p>
                        </div>
                    </div>
                </div>

                <!-- Director de Prensa y Relaciones Públicas -->
                <div class="col-lg-3 col-md-6">
                    <div class="team-member card shadow-sm text-center">
                        <img src="img/prensa.jpg" class="card-img-top"
                            alt="Director de Prensa y Relaciones Públicas Ing. Econ. John Gerardo Cano Paca">
                        <div class="card-body">
                            <h5 class="card-title">Director de Prensa y Relaciones Públicas</h5>
                            <p class="card-text"><strong>Ing. Econ. John Gerardo Cano Paca</strong></p>
                        </div>
                    </div>
                </div>

                <!-- Director de Defensa Profesional y Actividades Profesionales -->
                <div class="col-lg-3 col-md-6">
                    <div class="team-member card shadow-sm text-center">
                        <img src="img/defensa.jpg" class="card-img-top"
                            alt="Director de Defensa Profesional Econ. Elizabeth Celma Quiroga Gonzalez">
                        <div class="card-body">
                            <h5 class="card-title">Director de Defensa Profesional</h5>
                            <p class="card-text"><strong>Econ. Elizabeth Celma Quiroga Gonzalez</strong></p>
                        </div>
                    </div>
                </div>

                <!-- Director Académico, de Actividades Culturales y Proyección Social -->
                <div class="col-lg-3 col-md-6">
                    <div class="team-member card shadow-sm text-center">
                        <img src="img/academico.jpg" class="card-img-top"
                            alt="Director Académico Ing. Econ. Waldyr Ganoza Anco">
                        <div class="card-body">
                            <h5 class="card-title">Director Académico</h5>
                            <p class="card-text"><strong>Ing. Econ. Waldyr Ganoza Anco</strong></p>
                        </div>
                    </div>
                </div>

                <!-- Director de Estudios Económicos y Relaciones Exteriores -->
                <div class="col-lg-3 col-md-6">
                    <div class="team-member card shadow-sm text-center">
                        <img src="img/estudios.jpg" class="card-img-top"
                            alt="Director de Estudios Económicos Ing. Econ. Luis Fernando Laurente Blanco">
                        <div class="card-body">
                            <h5 class="card-title">Director de Estudios Económicos</h5>
                            <p class="card-text"><strong>Ing. Econ. Luis Fernando Laurente Blanco</strong></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Consejo Directivo End -->





@endsection

@push('js')
@endpush
