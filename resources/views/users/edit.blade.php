<x-app-layout>
    
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit User') }}
        </h2>

    <div class="py-6">
        <div class="w-full mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                {{-- Validation errors --}}
                @if ($errors->any())
                    <div class="mb-4 p-3 bg-red-100 text-red-700 rounded text-xs">
                        <ul class="list-disc list-inside">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('users.update', $user->id) }}" class="space-y-4">
                    @csrf
                    @method('PATCH')

                    {{-- Name --}}
                    <div>
                        <label for="name" class="block text-lg font-medium text-gray-700">Name</label>
                        <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}"
                               class="mt-1 block w-full border-gray-300 rounded-md shadow-sm text-l focus:border-green-500 focus:ring-green-500"
                               required autofocus>
                    </div>

                    {{-- Email --}}
                    <div>
                        <label for="email" class="block text-lg font-medium text-gray-700">Email</label>
                        <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}"
                               class="mt-1 block w-full border-gray-300 rounded-md shadow-sm text-l focus:border-green-500 focus:ring-green-500"
                               required>
                    </div>

                    {{-- Password + Confirm (optional) --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="password" class="block text-lg font-medium text-gray-700">New Password</label>
                            <input id="password" type="password" name="password"
                                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm text-l focus:border-green-500 focus:ring-green-500">
                        </div>
                        <div>
                            <label for="password_confirmation" class="block text-lg font-medium text-gray-700">Confirm Password</label>
                            <input id="password_confirmation" type="password" name="password_confirmation"
                                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm text-l focus:border-green-500 focus:ring-green-500">
                        </div>
                    </div>

                    {{-- Role dropdown --}}
                    <div>
                        <label for="role_id" class="block text-lg font-medium text-gray-700">Role</label>
                        <select id="role_id" name="role_id"
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm text-l focus:border-green-500 focus:ring-green-500"
                                required>
                            <option value="">-- Select Role --</option>
                            @foreach ($roles as $id => $name)
                                <option value="{{ $id }}" 
                                    {{ old('role_id', $user->roles->first()->id ?? '') == $id ? 'selected' : '' }}>
                                    {{ $name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Submit + Cancel --}}
                    <div class="flex items-center gap-3 text-l">
                        <button type="submit"
                                class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">
                            Update User
                        </button>
                        <a href="{{ route('users.index') }}"
                           class="px-4 py-2 bg-gray-200 text-gray-800 rounded hover:bg-gray-300">
                            Cancel
                        </a>
                    </div>
                </form>

                {{-- Reset Password Shortcut --}}
                <div class="mt-6">
                    <a href="{{ route('users.reset-password', $user->id) }}"
                       class="px-4 py-2 bg-yellow-600 text-white rounded hover:bg-yellow-700">
                        Reset Password
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
