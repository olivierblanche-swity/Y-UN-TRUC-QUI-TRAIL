<!DOCTYPE html>
<html lang="fr">

<head>
    @include('templates.partials._head')
</head>

<body class="text-forest min-h-screen">

    <!-- NAV -->
    @include('templates.partials._header')

    <!-- HERO  -->
    @yield('hero')
    


    <!-- MAIN : page composite -->
    <main class="pb-20">



        @yield('content')

    </main>

    <!-- FOOTER -->
    @include('templates.partials._footer')

</body>

</html>
