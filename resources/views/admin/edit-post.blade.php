<!DOCTYPE html>
<html lang="en" class="min-h-full bg-[#1a1a1a] text-[#f5deb3]">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Post | Admin</title>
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

    <!-- Main Content -->
    <main class="p-6 max-w-2xl mx-auto bg-white shadow rounded-lg mt-6">
        <h2 class="text-2xl font-bold mb-4">Edit Post</h2>

        {{-- Show validation errors --}}
        @if ($errors->any())
            <div class="bg-red-100 text-red-600 p-3 rounded mb-4">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.posts.update', $post) }}">
            @csrf
            @method('PUT')

            {{-- Title --}}
            <div class="mb-4">
                <label class="block text-gray-700 font-medium">Title</label>
                <input type="text" name="title" value="{{ old('title', $post->title) }}" 
                    class="w-full border rounded p- text-gray-500">
            </div>

            {{-- Content --}}
            <div class="mb-4">
                <label class="block text-gray-700 font-medium">Content</label>
                <textarea name="content" rows="5" 
                    class="w-full border rounded p-2 text-gray-500">{{ old('content', $post->content) }}</textarea>
            </div>

            <div class="flex gap-4">
                <button type="submit" 
                    class="px-4 py-2 bg-[#4F709C] text-white rounded hover:bg-[#3d5a7a]">
                    Update Post
                </button>
                <a href="{{ route('admin.dashboard') }}" 
                    class="px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600">
                    Cancel
                </a>
            </div>
        </form>
    </main>

</body>
</html>
