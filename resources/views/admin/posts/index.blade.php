<x-admin-layout title="Posts">
    <div class="bg-white p-6 rounded-xl shadow">
        <h2 class="text-xl font-semibold mb-4">All Posts</h2>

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
                @forelse($posts as $post)
                    <tr class="border-b">
                        <td class="py-2 px-3 font-medium">{{ $post->title }}</td>
                        <td class="py-2 px-3">{{ $post->user->name }}</td>
                        <td class="py-2 px-3">{{ $post->created_at->format('M d, Y') }}</td>
                        <td class="py-2 px-3 space-x-2">
                            <a href="{{ route('admin.posts.edit', $post) }}"
                                class="inline-block px-3 py-1 rounded bg-[#4F709C] text-white">
                                Edit
                            </a>

                            <form action="{{ route('admin.posts.delete', $post) }}" method="POST" class="inline"
                                  onsubmit="return confirm('Delete this post?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="px-3 py-1 rounded bg-red-600 text-white">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="py-4 text-center text-gray-500">No posts yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-admin-layout>
