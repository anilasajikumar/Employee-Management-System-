<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title','Employees')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 min-h-screen flex flex-col">
    <!-- Navbar / Header -->
    <header class="bg-white shadow-sm">
        <div class="max-w-6xl mx-auto px-6 py-4 flex flex-col md:flex-row items-center justify-between">
            <h1 class="text-2xl md:text-3xl font-bold text-gray-800">@yield('title','Employees')</h1>
            <div class="mt-3 md:mt-0">
                @auth
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button class="px-4 py-2 rounded-xl bg-gray-200 hover:bg-gray-300 transition">
                            Logout
                        </button>
                    </form>
                @endauth
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-grow">
        <div class="max-w-6xl mx-auto px-6 py-6">
            @if(session('success'))
                <div class="mb-4 p-4 rounded-xl bg-green-100 text-green-800 shadow-sm">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('import_errors'))
                <div class="mb-4 p-4 rounded-xl bg-yellow-50 text-yellow-800 shadow-sm">
                    <div class="font-medium mb-2">Import errors:</div>
                    <pre class="whitespace-pre-wrap text-sm">{{ json_encode(session('import_errors'), JSON_PRETTY_PRINT) }}</pre>
                </div>
            @endif

            @yield('content')
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-white shadow-inner mt-auto py-4">
        <div class="max-w-6xl mx-auto px-6 text-center text-gray-500 text-sm">
            &copy; {{ date('Y') }} Your Company. All rights reserved.
        </div>
    </footer>
</body>
</html>
