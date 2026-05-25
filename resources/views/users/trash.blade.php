<x-app-layout>
        
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Trashed Users') }}
        </h2>
        
        <div class="flex justify-between items-center">
            <div class="flex gap-3">
                <a href="{{ route('users.index') }}"
                   class="px-4 py-2 bg-gray-600 text-white rounded hover:bg-gray-700 text-l">
                    Back to User List
                </a>
            </div>
        </div>

    <div class="py-6">
        <div class="w-full mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                {{-- Success message --}}
                @if(session('success'))
                    <div class="mb-4 p-3 bg-green-100 text-green-700 rounded text-xs">
                        {{ session('success') }}
                    </div>
                @endif

                {{-- Trashed users table --}}
                <div class="overflow-x-auto">
                    <table class="min-w-full border border-gray-200">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="px-4 py-2 text-left text-lg font-medium text-gray-700">Name</th>
                                <th class="px-4 py-2 text-left text-lg font-medium text-gray-700">Email</th>
                                <th class="px-4 py-2 text-left text-lg font-medium text-gray-700">Role(s)</th>
                                <th class="px-4 py-2 text-left text-lg font-medium text-gray-700">Deleted At</th>
                                <th class="px-4 py-2 text-left text-lg font-medium text-gray-700">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($users as $user)
                                <tr class="border-t text-l">
                                    <td class="px-4 py-2">{{ $user->name }}</td>
                                    <td class="px-4 py-2">{{ $user->email }}</td>
                                    <td class="px-4 py-2">
                                        @foreach($user->roles as $role)
                                            <span class="inline-block px-2 py-1 text-xs bg-blue-100 text-blue-700 rounded">
                                                {{ $role->name }}
                                            </span>
                                        @endforeach
                                    </td>
                                    <td class="px-4 py-2">{{ $user->deleted_at->format('Y-m-d H:i') }}</td>
                                    <td class="px-4 py-2">
                                        <div class="flex justify-start gap-2">
                                            {{-- Restore --}}
                                            <form action="{{ route('users.restore', $user->id) }}" method="POST"
                                                  onsubmit="return confirm('Restore this user?');">
                                                @csrf
                                                <button type="submit"
                                                        class="px-3 py-1 rounded border text-indigo-600 hover:bg-indigo-50">
                                                    Restore
                                                </button>
                                            </form>

                                            {{-- Force Delete --}}
                                            <form action="{{ route('users.force-delete', $user->id) }}" method="POST"
                                                  onsubmit="return confirm('Permanently delete this user? This cannot be undone.');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="px-3 py-1 rounded border text-red-600 hover:bg-red-50">
                                                    Force Delete
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-4 py-4 text-center text-gray-500 text-xs">
                                        No trashed users found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                <div class="mt-4">
                    {{ $users->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
