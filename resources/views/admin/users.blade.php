<!DOCTYPE html>
<html lang="en" class="min-h-full bg-[#1a1a1a] text-[#f5deb3]">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Users | Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@600;700&display=swap" rel="stylesheet">
    @vite('resources/css/app.css')
</head>
<body class="m-0 p-0 min-h-screen bg-cover bg-center font-sans flex flex-col">

    <!-- Header -->
    <header class="flex justify-between items-center px-24 py-9 bg-transparent">
        <h1 class="font-['Fredoka',sans-serif] text-3xl font-bold text-[#f5deb3]">Beige Pages</h1>
        <nav class="flex space-x-6 border-b border-[#f5deb3]">
            <a href="{{ route('admin.dashboard') }}" 
               class="py-2 px-4 text-[#f5deb3] hover:bg-[#f5deb3] hover:text-black rounded-t-lg">
                Dashboard
            </a>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" 
                        class="py-2 px-4 text-[#f5deb3] hover:bg-[#f5deb3] hover:text-black rounded-t-lg">
                    Logout
                </button>
            </form>
        </nav>
    </header>

    <!-- Page Content -->
    <main class="flex-1 p-6">
        <div class="p-6 space-y-6 bg-white shadow rounded-lg text-black font-['Fredoka',sans-serif]" style="text-shadow:none;">
            <h1 class="text-3xl font-bold text-[#bea87f]">Users</h1>
            @include('admin.partials.users')
        </div>
    </main>

</body>
</html>
