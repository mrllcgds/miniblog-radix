{{-- with user account delete --}}

<table class="w-full border border-gray-200">
    <thead>
        <tr class="bg-gray-100">
            <th class="px-4 py-2 border">ID</th>
            <th class="px-4 py-2 border">Name</th>
            <th class="px-4 py-2 border">Email</th>
            <th class="px-4 py-2 border">Role</th>
            <th class="px-4 py-2 border">Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($users as $user)
        <tr>
            <td class="px-4 py-2 border">{{ $user->id }}</td>
            <td class="px-4 py-2 border">{{ $user->name }}</td>
            <td class="px-4 py-2 border">{{ $user->email }}</td>
            <td class="px-4 py-2 border text-center">
                {{ $user->is_admin ? 'Admin' : 'User' }}
            </td>
            <td class="px-4 py-2 border text-center">
                @if(!$user->is_admin)
                    <form action="{{ route('admin.users.destroy', $user) }}" method="POST"
                          onsubmit="return confirm('Are you sure you want to delete this user?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                            class="px-3 py-1 rounded bg-red-600 text-white">
                            Delete
                        </button>
                    </form>
                @else
                    <span class="text-gray-400">Protected</span>
                @endif
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
