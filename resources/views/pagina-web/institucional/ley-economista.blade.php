@extends('pagina-web.layouts.master')

@section('title', 'Ley para Economistas')

@push('css')
    <style>
        .pdf-viewer {
            border: 2px solid #007bff;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .pdf-viewer:hover {
            transform: scale(1.02);
            box-shadow: 0px 8px 15px rgba(0, 123, 255, 0.3);
        }

        #pdf-canvas {
            width: 100%;
            height: auto;
        }
    </style>
@endpush

@section('content')
    <!-- Page Header Start -->
    <div class="container-fluid page-header py-5 mb-5">
        <div class="container py-5">
            <h1 class="display-3 text-white mb-3 animated slideInDown">Ley para Economistas</h1>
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

    <!-- Ley para Economistas Section Start -->
    <div class="container-fluid py-5 bg-light">
        <div class="container">
            <div class="section-title text-center mb-5">
                <h1 class="display-5">Ley para Economistas</h1>
                <p class="text-muted">Descubre el documento completo de la Ley para Economistas y explora los detalles sobre las normativas que rigen nuestra profesión.</p>
            </div>

            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="pdf-viewer shadow p-4 bg-white rounded">
                        <h4 class="text-primary mb-3">Visualizar Ley para Economistas</h4>

                        <!-- Contenedor para el visor PDF.js -->
                        <div id="pdf-container">
                            <canvas id="pdf-canvas"></canvas>
                        </div>

                        <div class="text-center mt-4">
                            <!-- Botón para descargar el PDF -->
                            <a href="{{ asset('pdfs/ley.pdf') }}" download="Ley_para_Economistas.pdf" class="btn btn-primary btn-lg px-5">
                                Descargar PDF
                                <i class="fa fa-download ms-2"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Ley para Economistas Section End -->
@endsection

@push('js')
    <!-- Cargar PDF.js desde una CDN -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.10.377/pdf.min.js"></script>
    <script>
        // Ruta al archivo PDF
        const url = "{{ asset('pdfs/ley.pdf') }}";

        // Configuración de PDF.js
        const loadingTask = pdfjsLib.getDocument(url);
        loadingTask.promise.then(function(pdf) {
            console.log('PDF cargado');
            
            // Renderiza la primera página del PDF
            renderPage(pdf, 1);
        }, function(error) {
            console.error('Error al cargar el PDF: ' + error);
        });

        // Función para renderizar una página del PDF
        function renderPage(pdf, pageNum) {
            pdf.getPage(pageNum).then(function(page) {
                const scale = 1.5;
                const viewport = page.getViewport({ scale: scale });
                const canvas = document.getElementById('pdf-canvas');
                const context = canvas.getContext('2d');
                canvas.height = viewport.height;
                canvas.width = viewport.width;

                // Renderizar la página en el canvas
                page.render({
                    canvasContext: context,
                    viewport: viewport
                });
            });
        }
    </script>
@endpush
