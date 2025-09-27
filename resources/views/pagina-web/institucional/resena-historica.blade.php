@extends('pagina-web.layouts.master')

@section('title', 'Inicio')

@push('css')
<style>
    /* Estilos mejorados de la línea de tiempo */
    .timeline {
        position: relative;
        padding: 2rem 0;
        margin-top: 3rem;
        border-left: 3px solid #b5820b;
    }
    .timeline-item {
        position: relative;
        padding-left: 2.5rem;
        margin-bottom: 2rem;
    }
    .timeline-item .timeline-icon {
        position: absolute;
        top: 0;
        left: -1.3rem;
        background: #ffffff;
        border: 3px solid #dd980e;
        border-radius: 50%;
        width: 2.5rem;
        height: 2.5rem;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .timeline-content {
        background: #ffffff;
        padding: 1.5rem;
        border-radius: 0.5rem;
        box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
    }
    .timeline-content img {
        border-radius: 0.5rem;
        max-height: 200px;
        object-fit: cover;
        width: 100%;
    }
    .timeline-title {
        font-size: 1.25rem;
        color: #f6b708;
        margin-bottom: 0.5rem;
    }
    .timeline-content p {
        margin: 0;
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

<!-- Reseña Histórica - Línea de Tiempo Mejorada Start -->
<div class="container-fluid bg-light py-5">
    <div class="container">
        <div class="section-title text-center">
            <h1 class="display-5 mb-5">Reseña Histórica</h1>
            <p class="mb-4">Una trayectoria de compromiso y desarrollo en la región de Puno.</p>
        </div>

        <!-- Línea de Tiempo -->
        <div class="timeline">
            <!-- Primer Evento -->
            <div class="timeline-item">
                <div class="timeline-icon">
                    <i class="fa fa-calendar-alt text-primary"></i>
                </div>
                <div class="timeline-content">
                    <img src="{{asset('pagina-web/img/logo.png')}}" class="img-fluid mb-3" alt="Fundación Asociación de Economistas">
                    <h4 class="timeline-title">1990 - Fundación de la Asociación</h4>
                    <p class="mb-2"><strong>Inicio del camino hacia el Colegio de Economistas de Puno</strong></p>
                    <p class="text-muted">El 24 de noviembre de 1990, un grupo de economistas se reunió en el domicilio del Econ. Elisbán Jorge Bedoya Aza para crear la Asociación de Economistas de Puno, estableciendo una red de profesionales en la región.</p>
                </div>
            </div>

            <!-- Segundo Evento -->
            <div class="timeline-item">
                <div class="timeline-icon">
                    <i class="fa fa-calendar-alt text-primary"></i>
                </div>
                <div class="timeline-content">
                    <img src="{{asset('pagina-web/img/logo.png')}}" class="img-fluid mb-3" alt="Creación Colegio de Economistas de Puno">
                    <h4 class="timeline-title">2007 - Creación del Colegio de Economistas</h4>
                    <p class="mb-2"><strong>Consolidación y personería jurídica</strong></p>
                    <p class="text-muted">El 12 de marzo de 2007, se oficializa el Colegio de Economistas de Puno con personería jurídica, unificando a los economistas de la región en una entidad representativa bajo la Ley 15488.</p>
                </div>
            </div>

            <!-- Tercer Evento -->
            <div class="timeline-item">
                <div class="timeline-icon">
                    <i class="fa fa-calendar-alt text-primary"></i>
                </div>
                <div class="timeline-content">
                    <img src="{{asset('pagina-web/img/logo.png')}}" class="img-fluid mb-3" alt="Participación Activa">
                    <h4 class="timeline-title">2020 - Participación Activa en la Región</h4>
                    <p class="mb-2"><strong>Impulso en el desarrollo de la región de Puno</strong></p>
                    <p class="text-muted">El Colegio participa activamente en el desarrollo social y académico de Puno, formando parte de eventos y elecciones, como la elección nacional del Decano del Colegio de Economistas del Perú.</p>
                </div>
            </div>
        </div>

        <!-- Botón para más detalles -->
        <div class="text-center mt-5">
            <a href="#" class="btn btn-primary py-3 px-5">Conoce Más</a>
        </div>
    </div>
</div>
<!-- Reseña Histórica - Línea de Tiempo Mejorada End -->



@endsection

@push('js')
@endpush
