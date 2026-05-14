
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Furniture Shop')</title>

@vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 min-h-screen flex flex-col">

{{-- Header --}}
@include('partials.navbar')

{{-- Main Content --}}
<main class="flex-grow">
    @yield('content')
</main>

{{-- Footer --}}
@include('partials.footer')

</body>
</html>
