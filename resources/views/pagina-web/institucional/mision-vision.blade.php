@extends('pagina-web.layouts.master')

@section('title', 'Inicio')

@push('css')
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
    <!-- Misión, Visión y Valores Start -->
    <div class="container-fluid bg-light overflow-hidden my-5 px-lg-0">
        <div class="container about px-lg-0">
            <div class="row g-0 mx-lg-0">
                <!-- Imagen de introducción -->
                <div class="col-lg-6 ps-lg-0" style="min-height: 400px;">
                    <div class="position-relative h-100">
                        <img class="position-absolute img-fluid w-100 h-100"
                            src="{{ asset('pagina-web/img/fotogrupo.jpeg') }}" style="object-fit: cover;"
                            alt="Imagen de Misión y Visión">
                    </div>
                </div>

                <!-- Texto de Misión, Visión y Valores -->
                <div class="col-lg-6 about-text py-5 wow fadeIn" data-wow-delay="0.5s">
                    <div class="p-lg-5 pe-lg-0">
                        <!-- Título Principal -->
                        <div class="section-title text-start">
                            <h1 class="display-5 mb-4">Misión, Visión y Valores</h1>
                        </div>

                        <!-- Misión -->
                        <div class="mb-4 pb-2">
                            <h3 class="text-primary">Nuestra Misión</h3>
                            <p>Comprometidos en proporcionar servicios de calidad, promoviendo el desarrollo económico
                                sostenible y el bienestar de nuestros miembros y la comunidad.</p>
                        </div>

                        <!-- Visión -->
                        <div class="mb-4 pb-2">
                            <h3 class="text-primary">Nuestra Visión</h3>
                            <p>Ser una institución de referencia en la región, impulsando la excelencia profesional en
                                economía y contribuyendo al crecimiento integral de la sociedad.</p>
                        </div>

                        <!-- Valores -->
                        <div class="mb-4 pb-2">
                            <h3 class="text-primary">Nuestros Valores</h3>
                            <ul>
                                <li>Integridad</li>
                                <li>Responsabilidad</li>
                                <li>Innovación</li>
                                <li>Compromiso Social</li>
                                <li>Transparencia</li>
                            </ul>
                        </div>

                        <a href="#" class="btn btn-primary py-3 px-5">Conoce más</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Misión, Visión y Valores End -->

@endsection

@push('js')
@endpush
