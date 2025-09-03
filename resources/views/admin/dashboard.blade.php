{{-- Admin Dashboard --}}
<!DOCTYPE html>
<html lang="en" class="min-h-full bg-[#1a1a1a] text-[#f5deb3]">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@600;700&display=swap" rel="stylesheet">
    @vite('resources/css/app.css')
</head>

<body class="m-0 p-0 min-h-screen bg-cover bg-center font-sans flex flex-col">
    
    {{-- Header --}}
    <header class="flex justify-between items-center px-24 py-9 bg-transparent">
        <h1 class="font-['Fredoka',sans-serif] text-3xl font-bold text-[#f5deb3]">Beige Pages</h1>
        <nav class="flex items-center gap-8 font-bold text-[#f5deb3]">

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" 
                    class="py-2 px-4 text-[#f5deb3] hover:bg-[#f5deb3] hover:text-black rounded-t-lg">
                        Logout
                </button>
            </form>
            
        </nav>
    </header>
    
    <div class="font-['Fredoka',sans-serif] p-6 space-y-6" style="text-shadow:none;">
        <h1 class="text-3xl font-bold text-[#f5deb3]">Admin Dashboard</h1>
        <p class="text-lg font-semibold text-[#f5deb3]/80">Welcome, {{ auth()->user()->name }}.</p>

        {{-- KPI cards --}}
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 text-[#bea87f]">
            <!-- Card 1 -->
            <div class="bg-white rounded-xl p-5 shadow">
                <div class="text-gray-500 text-sm">Total Registered Users</div>
                <div class="text-2xl font-bold">{{ $totalUsers }}</div>
            </div>

            <!-- Card 2 -->
            <div class="bg-white rounded-xl p-5 shadow">
                <div class="text-gray-500 text-sm">Total Posts</div>
                <div class="text-2xl font-bold">{{ $totalPosts }}</div>
            </div>

            <!-- Card 3 -->
            <div class="bg-white rounded-xl p-5 shadow">
                <div class="text-gray-500 text-sm">You are</div>
                <div class="text-2xl font-bold">Admin</div>
            </div>

            <!-- Card 4 -->
            <div class="bg-white rounded-xl p-5 shadow">
                <div class="text-gray-500 text-sm">Tabs</div>
                <div class="flex space-x-4 mt-2 border-b border-[#1a1a1a]">
                    <!-- Users Button -->
                    <button onclick="window.location.href='{{ route('admin.users') }}'" 
                            class="py-2 px-4 hover:bg-[#1a1a1a] hover:text-[#f5deb3] rounded-t-lg">
                        Users
                    </button>

                    <!-- System Logs Button -->
                    <button onclick="window.location.href='{{ route('admin.logs') }}'" 
                            class="py-2 px-4 hover:bg-[#1a1a1a] hover:text-[#f5deb3] rounded-t-lg">
                        System Logs
                    </button>
                </div>
            </div>
        </div>



        {{-- Posts table --}}
        <div class="bg-white rounded-xl p-5 shadow overflow-x-auto text-[#bea87f]">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-xl font-semibold text-gray-500">All Posts</h2>
                <div id="admin-modal"></div> {{-- Radix modal trigger mount --}}
            </div>

            <table class="min-w-full text-left text-sm">
                <thead>
                    <tr class="border-b text-gray-500">
                        <th class="py-2 px-3">Title</th>
                        <th class="py-2 px-3">Author</th>
                        <th class="py-2 px-3">Created</th>
                        <th class="py-2 px-3">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($posts as $post)
                        <tr class="border-b">
                            <td class="py-2 px-3 font-medium">{{ $post->title }}</td>
                            <td class="py-2 px-3">{{ $post->user->name }}</td>
                            <td class="py-2 px-3">{{ $post->created_at->format('M d, Y') }}</td>
                            <td class="py-2 px-3 space-x-2">

                                <a href="{{ route('admin.posts.edit', $post) }}"
                                class="inline-block px-3 py-1 rounded bg-[#4F709C] text-white">Edit</a>

                                <form action="{{ route('admin.posts.delete', $post) }}" method="POST" class="inline"
                                    onsubmit="return confirm('Delete this post?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-3 py-1 rounded bg-red-600 text-white">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach

                    @if($posts->isEmpty())
                        <tr>
                            <td colspan="4" class="py-4 text-center text-gray-500">No posts yet.</td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>

    {{-- Footer --}}
    @include('template.footer')

</body>
</html>

