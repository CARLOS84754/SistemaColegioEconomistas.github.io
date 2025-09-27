<!DOCTYPE html>
<html lang="en">
  
<head>
    <meta charset="utf-8">
    <title>CEP - @yield('title','Puno')</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;500&family=Roboto:wght@500;700;900&display=swap" rel="stylesheet"> 

    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="{{asset('pagina-web/lib/animate/animate.min.css')}}" rel="stylesheet">
    <link href="{{asset('pagina-web/lib/owlcarousel/assets/owl.carousel.min.css')}}" rel="stylesheet">
    <link href="{{asset('pagina-web/lib/lightbox/css/lightbox.min.css')}}" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="{{asset('pagina-web/css/bootstrap.min.css')}}" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="{{asset('pagina-web/css/style.css')}}" rel="stylesheet">

    <!-- En el <head> de tu página -->
    {{-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css"> --}}


    @stack('css')
</head>

<body>
    <!-- Spinner Start -->
    @include('pagina-web.layouts.spinner')
    <!-- Spinner End -->


    <!-- Topbar Start -->
    @include('pagina-web.layouts.topbar')
    <!-- Topbar End -->


    <!-- Navbar Start -->
    @include('pagina-web.layouts.navbar')
    <!-- Navbar End -->

    {{-- contenido de pagina --}}
    @yield('content')

    {{-- fin contenido --}}



    <!-- Footer Start -->
    @include('pagina-web.layouts.footer')
    <!-- Footer End -->


    <!-- Back to Top -->
    <a href="#" class="btn btn-lg btn-primary btn-lg-square rounded-0 back-to-top"><i class="bi bi-arrow-up"></i></a>


    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{asset('pagina-web/lib/wow/wow.min.js')}}"></script>
    <script src="{{asset('pagina-web/lib/easing/easing.min.js')}}"></script>
    <script src="{{asset('pagina-web/lib/waypoints/waypoints.min.js')}}"></script>
    <script src="{{asset('pagina-web/lib/counterup/counterup.min.js')}}"></script>
    <script src="{{asset('pagina-web/lib/owlcarousel/owl.carousel.min.js')}}"></script>
    <script src="{{asset('pagina-web/lib/isotope/isotope.pkgd.min.js')}}"></script>
    <script src="{{asset('pagina-web/lib/lightbox/js/lightbox.min.js')}}"></script>

    <!-- Template Javascript -->
    <script src="{{asset('pagina-web/js/main.js')}}"></script>

    {{-- plantillas de complementos --}}
    @stack('js')
</body>

</html>