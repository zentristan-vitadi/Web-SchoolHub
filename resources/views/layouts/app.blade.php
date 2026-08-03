<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SchoolHub')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://kit.fontawesome.com/ef1f748698.js" crossorigin="anonymous"></script>
</head>

<body class="bg-slate-50 bg-grid-pattern antialiased font-sans min-h-screen">
    @include('components.navbar')
    <main>
        @yield('content')
    </main>
    @include('components.footer')
</body>

</html>