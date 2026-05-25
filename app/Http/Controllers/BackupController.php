<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class BackupController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    public function downloadPage()
    {
        // Just return the Blade view
        return view('backup.download');
    }
    
    public function download(): StreamedResponse
    {
        $database = env('DB_DATABASE');
        $user     = env('DB_USERNAME');
        $pass     = env('DB_PASSWORD');
        $host     = env('DB_HOST');
    
        $filename = 'backup_' . $database . '_' . now()->format('Y-m-d_H-i-s') . '.sql';
    
        $command = "mysqldump --user={$user} --password={$pass} --host={$host} {$database}";
    
        return response()->streamDownload(function () use ($command) {
            $process = popen($command, 'r');
            while (!feof($process)) {
                echo fread($process, 4096);
            }
            pclose($process);
        }, $filename);
    }

    /**
     * Restore a backup from an uploaded SQL file.
     */
    public function restore(Request $request)
    {
        $request->validate([
            'backup_file' => 'required|file|mimes:sql,txt',
        ]);

        $path = $request->file('backup_file')->getRealPath();

        $database = env('DB_DATABASE');
        $user     = env('DB_USERNAME');
        $pass     = env('DB_PASSWORD');
        $host     = env('DB_HOST');

        // Run mysql import command
        $command = "mysql --user={$user} --password={$pass} --host={$host} {$database} < {$path}";
        exec($command, $output, $returnVar);

        if ($returnVar !== 0) {
            return back()->with('error', 'Restore failed. Please check the backup file.');
        }

        return back()->with('success', 'Database restored successfully.');
    }
}
