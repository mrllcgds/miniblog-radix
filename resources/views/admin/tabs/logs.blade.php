<!DOCTYPE html>
<html lang="en" class="min-h-full bg-[#1a1a1a] text-[#f5deb3]">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logs | Admin</title>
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
        <div class="p-6 bg-white shadow rounded-lg text-black">
            <h2 class="text-xl font-semibold mb-4">System Logs</h2>

            <table class="w-full border border-gray-200">
                <thead>
                    <tr class="bg-gray-100">
                        <th class="px-4 py-2 border">ID</th>
                        <th class="px-4 py-2 border">Action</th>
                        <th class="px-4 py-2 border">User</th>
                        <th class="px-4 py-2 border">Details</th>
                        <th class="px-4 py-2 border">Date</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($logs as $log)
                        <tr>
                            <td class="px-4 py-2 border">{{ $log->id }}</td>
                            <td class="px-4 py-2 border">{{ $log->action }}</td>
                            <td class="px-4 py-2 border">{{ $log->user?->name ?? 'System' }}</td>
                            <td class="px-4 py-2 border">{{ $log->details }}</td>
                            <td class="px-4 py-2 border text-center">
                                {{ $log->created_at->format('M d, Y H:i') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-gray-500 py-4">
                                No logs yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="mt-4">
                {{ $logs->links() }}
            </div>
        </div>
    </main>
</body>
</html>
