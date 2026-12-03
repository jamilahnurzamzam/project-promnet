
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') | SIS</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-100 min-h-screen">

    <div class="flex min-h-screen">

        <!-- SIDEBAR -->
        <aside class="w-64 bg-slate-900 text-white p-6">
            <h1 class="text-2xl font-bold mb-2">SIS</h1>
            <p class="text-sm text-slate-400 mb-8">
                Sistem Informasi Skripsi
            </p>

            <p class="text-xs uppercase text-slate-400 mb-3">
                Menu Utama
            </p>

            @yield('sidebar')
        </aside>

        <!-- KONTEN UTAMA -->
        <div class="flex-1">

            <header class="bg-white shadow-sm p-5 flex justify-between">
                <h2 class="font-semibold text-slate-700">
                    @yield('role')
                </h2>

                <span class="text-sm text-slate-500">
                    Sistem Informasi Skripsi
                </span>
            </header>

            <main class="p-8">
                @yield('content')
            </main>

        </div>
    </div>

</body>
</html>
