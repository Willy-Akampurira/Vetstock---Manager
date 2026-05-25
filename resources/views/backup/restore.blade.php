<x-app-layout>
    
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Restore Backup
        </h2>

    <div class="py-6">
        <div class="w-full mx-auto sm:px-6 lg:px-8">

            <!-- Flash messages -->
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4 text-xs">
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4 text-xs">
                    {{ session('error') }}
                </div>
            @endif

            <!-- Restore Backup Card -->
            <div class="bg-white shadow rounded-lg p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-2">Restore Database Backup</h3>
                <p class="text-l text-gray-600 mb-4">
                    Upload a backup file (.sql) to restore the system.
                    <strong class="text-red-600">Warning:</strong> This will overwrite current data.
                </p>

                <!-- ✅ Corrected form action -->
                <form action="{{ route('backup.restore') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-4">
                        <label for="backup_file" class="block text-sm font-medium text-gray-700">
                            Choose Backup File (.sql)
                        </label>
                        <input type="file" name="backup_file" id="backup_file"
                               class="mt-1 block w-full text-sm text-gray-900 border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500"
                               required>
                    </div>
                    <button type="submit"
                            class="inline-flex items-center px-4 py-2 bg-yellow-600 border border-transparent rounded-md font-semibold text-sm text-white uppercase tracking-widest hover:bg-yellow-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-yellow-500">
                        Restore Backup
                    </button>
                </form>
            </div>

        </div>
    </div>
</x-app-layout>
