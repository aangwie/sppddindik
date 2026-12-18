<?php

namespace App\Http\Controllers;

use App\Http\Requests\MaintenanceRequest;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Log;

class AppUpdateController extends Controller
{
    public function index()
    {
        return view('admin.update.index');
    }

    /**
     * Maintenance actions yang aman (tanpa shell_exec / git reset / copy public_html).
     * Setiap aksi wajib konfirmasi password superadmin.
     */
    public function maintenance(MaintenanceRequest $request)
    {
        $validated = $request->validated();

        $logs = [];
        $status = 'success';

        try {
            switch ($validated['action']) {
                case 'clear-config':
                    Artisan::call('config:clear');
                    $logs[] = 'Config cache berhasil dihapus.';
                    break;

                case 'clear-cache':
                    Artisan::call('cache:clear');
                    Artisan::call('view:clear');
                    Artisan::call('route:clear');
                    $logs[] = 'Cache berhasil dihapus (cache, view, route).';
                    break;

                case 'migrate':
                    Artisan::call('migrate', ['--force' => true]);
                    $logs[] = 'Database migration berhasil dijalankan.';
                    $output = trim(Artisan::output());
                    if ($output !== '') {
                        $logs[] = $output;
                    }
                    break;
            }
        } catch (\Throwable $e) {
            $status = 'error';
            Log::error('Maintenance action gagal.', [
                'action' => $validated['action'],
                'exception' => get_class($e),
            ]);
            $logs[] = 'Operasi gagal. Periksa log server untuk detail.';
        }

        return redirect()->route('app.update.index')->with([
            'update_status' => $status,
            'logs' => $logs,
        ]);
    }
}
