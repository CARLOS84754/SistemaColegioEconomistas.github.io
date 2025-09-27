@extends('pagina-web.layouts.master')

@section('title', 'Inicio')

@push('css')
    <style>
        .decano-img img {
            border: 5px solid #007bff;
            transition: transform 0.3s ease;
        }

        .decano-img img:hover {
            transform: scale(1.05);
        }

        .decano-message {
            font-size: 1.1rem;
            color: #333;
            line-height: 1.6;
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

    <!-- Mensaje del Decano Start -->
    <div class="container-fluid py-5 bg-white">
        <div class="container">
            <div class="section-title text-center">
                <h1 class="display-5 mb-4">Mensaje del Decano</h1>
            </div>
            <div class="row align-items-center">
                <div class="col-lg-4 col-md-5">
                    <div class="decano-img text-center mb-4 mb-md-0">
                        <img src="img/decano.jpg" alt="Econ. Elisban Jorge Bedoya Aza"
                            class="img-fluid rounded-circle shadow" style="width: 250px; height: 250px; object-fit: cover;">
                    </div>
                </div>
                <div class="col-lg-8 col-md-7">
                    <div class="decano-message bg-light p-4 rounded shadow-sm">
                        <h5 class="mb-3"><strong>Econ. Elisban Jorge Bedoya Aza</strong></h5>
                        <p class="text-muted"><em>Decano del Colegio de Economistas de Puno</em></p>
                        <p>
                            Es un honor dirigirme a todos los miembros del Colegio de Economistas de Puno y a nuestra
                            comunidad en general.
                            En estos tiempos de cambios, nuestro compromiso con el desarrollo de nuestra región y el
                            fortalecimiento de la
                            profesión económica sigue siendo nuestra prioridad. Agradezco profundamente el apoyo de cada uno
                            de ustedes,
                            y juntos continuaremos trabajando en iniciativas académicas, sociales y de crecimiento económico
                            que fortalezcan
                            nuestro impacto en la sociedad.
                        </p>
                        <p>
                            Les invito a formar parte activa de las actividades y proyectos que hemos planificado, para que
                            juntos logremos
                            los objetivos trazados y sigamos destacando como un colegio comprometido con la excelencia y el
                            servicio.
                        </p>
                        <p class="mt-4"><strong>Con aprecio y respeto,</strong></p>
                        <p><strong>Econ. Elisban Jorge Bedoya Aza</strong></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Mensaje del Decano End -->




@endsection

@push('js')
@endpush
