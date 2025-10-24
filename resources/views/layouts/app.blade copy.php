<!DOCTYPE html>
<html lang="en">
@include('partials.header')
<body class="flex flex-col min-h-screen bg-light-bg">
    @include('partials.navbar')

    <main class="grow">
        @yield('content')
    </main>
    
    @include('partials.footer')
</body>
</html>