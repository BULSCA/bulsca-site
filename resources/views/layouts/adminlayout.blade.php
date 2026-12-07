<!DOCTYPE html>
<html lang="en" class="">

<head>
    <meta charset="UTF-8" />
    <link rel="icon" type="image/png" href="{{ \App\Support\SiteBranding::logoPath() }}" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?{{ config('version.hash') }}">
    <title>@yield('title') BULSCA</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="https://cdn.ckeditor.com/ckeditor5/42.0.1/ckeditor5.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet">
    <script defer src="https://cdn.jsdelivr.net/npm/@alpinejs/sort@3.x.x/dist/cdn.min.js"></script>

    <!-- Alpine Core -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>

<body class="overflow-x-hidden flex flex-col min-h-screen">
    @section('nav-style')
        nav-scrolled nav-scrolled-blue relative
    @endsection
    @include('layouts.navigation')





    @yield('content')



    <footer class="bg-black w-full flex flex-col items-center justify-center mt-auto">
        <div class="p-6 px-32 flex flex-row items-center justify-center space-x-4">

            <a href="https://www.facebook.com/BULSCA/" rel="noopener noreferrer" target="_blank"><img
                    src="/storage/logo/f_logo_RGB-Blue_1024.png" loading="lazy" class="w-12 h-12" alt=""></a>
            <a href="https://www.instagram.com/bulsca" rel="noopener noreferrer" target="_blank"><img
                    src="/storage/logo/Instagram_Glyph_Gradient_RGB.png" loading="lazy" class="w-12 h-12"
                    alt=""></a>

        </div>
        <small class="text-white pb-4">
            Made with ☕ by Noah
        </small>
    </footer>


    <x-notification-sliver>{{ session('message') }}</x-notification-sliver>

</body>

<script>
    window.onload = function() {
        initMobileNav()


    }


    function initMobileNav() {
        let mn = document.getElementById('mobile-nav');
        let mno = document.getElementById('mobile-nav-opener');
        let mnc = document.getElementById('mobile-nav-closer');


        mno.onclick = () => {
            mn.classList.add('open')
        }

        mnc.onclick = () => {
            mn.classList.remove('open')
        }
    }
</script>

</html>
