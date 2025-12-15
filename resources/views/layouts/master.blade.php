<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('aww')</title>

  
    <style>
        html {
            opacity: 0;
            /* visibility: hidden; */
            transition: opacity .25s ease-in-out;
        }
    </style>



    <!-- BOOTSTRAP CDN -->
    <link rel="preload" 
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" 
          as="style">
    <link rel="stylesheet" 
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

    <!-- TEMPLATE CUSTOM CSS -->
    <link rel="preload" 
          href="{{ asset('template/template1/src/assets/css/styles.min.css') }}" 
          as="style">
    <link rel="stylesheet" 
          href="{{ asset('template/template1/src/assets/css/styles.min.css') }}">

          <!-- AOS -->
<link rel="stylesheet" href="https://unpkg.com/aos@2.3.1/dist/aos.css">

    @include('styles.headerstyle')
    @include('styles.aboutmestyle')
    @include('styles.footerstyle')
    @include('styles.magangstyle')
    @include('styles.profilestyle')
    @include('styles.projectstyle')
    @include('styles.sertifikatstyle')
    @include('styles.skillstyle')
    @include('styles.toolsstyle')

</head>

<body>

    <!-- HEADER -->
     

    <!-- CONTENT -->
    @yield('content')

    <!-- FOOTER (Optional) -->
    {{-- @include('partials.footer') --}}

    <!-- ============================
            JAVASCRIPT FILES
       ============================ -->

    <!-- BOOTSTRAP JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- SCRIPTS -->
    @include('script.scriptgam')

    <!-- ============================
            ANTI FLICKER ACTIVATION
       ============================ -->
    {{-- <script>
        window.addEventListener("load", function () {
            document.documentElement.style.visibility = "visible";
            document.documentElement.style.opacity = "1";
        });
    </script> --}}


</body>
</html>
