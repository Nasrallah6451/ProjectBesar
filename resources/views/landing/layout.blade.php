<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Guest.Ent')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-slate-50 text-slate-800">

    {{-- Navbar --}}
    <nav class="flex items-center justify-between px-8 py-5 bg-white shadow-sm">
        <div class="font-bold text-xl text-indigo-600">GUEST.ENT</div>
        <div class="space-x-6 font-medium">
            <a href="/" class="hover:text-indigo-600">Home</a>
            <a href="/fitur" class="hover:text-indigo-600">Fitur</a>
            <a href="/faq" class="hover:text-indigo-600">FAQ</a>
            <a href="/login" class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700">Login</a>
        </div>
    </nav>

    @yield('content')

</body>
</html>