<x-app-layout>
    
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Reset Password') }}
        </h2>

    <div class="py-6">
        <div class="w-full mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                {{-- Success message --}}
                @if(session('success'))
                    <div class="mb-4 p-3 bg-green-100 text-green-700 rounded text-xs">
                        {{ session('success') }}
                    </div>
                @endif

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

                {{-- Reset password form --}}
                <form method="POST" action="{{ route('users.update-password', $user->id) }}" class="space-y-4">
                    @csrf
                    @method('PATCH')

                    {{-- User info --}}
                    <div>
                        <p class="text-xs text-gray-600">
                            Resetting password for: 
                            <strong>{{ $user->name }}</strong> ({{ $user->email }})
                        </p>
                    </div>

                    {{-- New Password --}}
                    <div>
                        <label for="password" class="block text-lg font-medium text-gray-700">New Password</label>
                        <input id="password" type="password" name="password"
                               class="mt-1 block w-full border-gray-300 rounded-md shadow-sm text-l focus:border-green-500 focus:ring-green-500"
                               required>
                    </div>

                    {{-- Confirm Password --}}
                    <div>
                        <label for="password_confirmation" class="block text-lg font-medium text-gray-700">Confirm Password</label>
                        <input id="password_confirmation" type="password" name="password_confirmation"
                               class="mt-1 block w-full border-gray-300 rounded-md shadow-sm text-l focus:border-green-500 focus:ring-green-500"
                               required>
                    </div>

                    {{-- Submit + Cancel --}}
                    <div class="flex items-center gap-3 text-l">
                        <button type="submit"
                                class="px-4 py-2 bg-yellow-600 text-white rounded hover:bg-yellow-700">
                            Reset Password
                        </button>
                        <a href="{{ route('users.index') }}"
                           class="px-4 py-2 bg-gray-200 text-gray-800 rounded hover:bg-gray-300">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
