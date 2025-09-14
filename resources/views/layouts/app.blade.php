<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Laravel Registration')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <header class="text-center mb-4">
            <h1>@yield('header', 'User Registration')</h1>
        </header>

        <main>
            @yield('content')
        </main>

        <footer class="text-center mt-5">
            <p>&copy; {{ date('Y') }} Laravel Registration System</p>
        </footer>
    </div>
</body>
</html>
