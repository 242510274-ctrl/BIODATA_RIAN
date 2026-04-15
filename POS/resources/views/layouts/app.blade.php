<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <!-- isi title yang kita kirimkan dari views lain -->
    <title>@yield('title')</title>
    <!-- memanggil link bootstraps -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

    <div class="container">
        @if (@session('succes'))
             <div class="alert alert-succes">
            {{ session('succes') }}
            @endif
            
        <!-- Isi konten yang kita kirimkan dari views lain -->
        @yield('content')
    </div>

</body>
</html>