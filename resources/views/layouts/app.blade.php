<!DOCTYPE html>
<html>
<head>
    <title>Gauss Jordan Solver</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-100 min-h-screen flex items-center justify-center">

    <div class="w-full max-w-3xl bg-white shadow-xl rounded-2xl p-10">
        <h1 class="text-3xl font-bold text-center text-slate-800 mb-8">
            Gauss-Jordan Matrix Solver
        </h1>

        @yield('content')
    </div>

</body>
</html>