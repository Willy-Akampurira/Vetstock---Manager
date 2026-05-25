<x-app-layout>
    
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Download Backup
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

            <!-- Download Backup Card -->
            <div class="bg-white shadow rounded-lg p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-2">Download Database Backup</h3>
                <p class="text-l text-gray-600 mb-4">
                    Click the button below to download a full database backup file (.sql).
                </p>
                <a href="{{ route('backup.download') }}"
                   class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-sm text-white uppercase tracking-widest hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    Download Backup
                </a>
            </div>

        </div>
    </div>
</x-app-layout>
