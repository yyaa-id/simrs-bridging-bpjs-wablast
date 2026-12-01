<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminSecurityController;
use App\Http\Controllers\AntrianController;
use App\Exports\DataKodeBookingExport;
use App\Exports\TaskIdExport;
use App\Exports\QlkpDataKodebookingExport;
use App\Exports\QlkpTaskIdExport;
use App\Http\Controllers\WABlastController;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\DataKodebooking;
use App\Models\data_taskid;

/*
|--------------------------------------------------------------------------
| 1. ROUTE PUBLIK (LOGIN & LOGOUT)
|--------------------------------------------------------------------------
*/
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| 2. ROUTE VERIFIKASI 2 FAKTOR (TAHAP 1 LOGIN)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {
    Route::get('/2fa-verify', [AuthController::class, 'show2FA'])->name('2fa.index');
    Route::post('/2fa-verify', [AuthController::class, 'verify2FA'])->name('2fa.verify');
    Route::post('/2fa-resend', [AuthController::class, 'resend2FA'])->name('2fa.resend');
});

/*
|--------------------------------------------------------------------------
| 3. ROUTE TERLINDUNGI PENUH (WAJIB ADMIN RESMI + LOLOS 2FA)
|--------------------------------------------------------------------------
*/
Route::middleware(['admin.2fa'])->group(function () {

    // Dashboard Utama
    Route::get('/', [AntrianController::class, 'index'])->name('dashboard.index');
    Route::get('/dashboard', [AntrianController::class, 'index'])->name('dashboard');

    // API Chart Dashboard
    Route::get('/api/chart-data', function () {
        $dataKodebooking = DataKodebooking::selectRaw('DATE(created_at) as date, COUNT(*) as total')
            ->groupBy('date')
            ->orderBy('date', 'ASC')
            ->get();

        $dataTaskids = data_taskid::selectRaw('DATE(created_at) as date, COUNT(*) as total')
            ->groupBy('date')
            ->orderBy('date', 'ASC')
            ->get();

        return response()->json([
            'data_kodebooking' => $dataKodebooking,
            'taskids' => $dataTaskids,
        ]);
    });

    // ==================== QL YOGYAKARTA ====================
    Route::get('/data_kodebooking', [AntrianController::class, 'data_kodebooking'])->name('data_kodebooking');
    Route::get('/rekap_kodebooking', [AntrianController::class, 'rekapKodebooking'])->name('rekap_kodebooking');
    Route::get('/TaskID', [AntrianController::class, 'TaskID'])->name('TaskID');
    Route::get('/rekap_taskid', [AntrianController::class, 'rekapTaskId'])->name('rekap_taskid');

    Route::get('/get-patient-data', function (\Illuminate\Http\Request $request) {
        $date = $request->query('date', date('Y-m-d'));
        $kb = \Illuminate\Support\Facades\DB::table('data_kodebooking')
            ->whereDate('tanggalperiksa', $date)
            ->count();
        $task = \Illuminate\Support\Facades\DB::table('data_taskids')
            ->whereDate('tanggal', $date)
            ->count();

        return response()->json([
            'labels' => ['Kode Booking', 'Task ID'],
            'values' => [$kb, $task],
        ]);
    });

    // Filter & Reset Task ID
    Route::get('/taskid/filter', [AntrianController::class, 'TaskID'])->name('taskid.filter');
    Route::get('/taskid/reset', [AntrianController::class, 'TaskID'])->name('taskid.reset');

    // Export CSV - QL Yogyakarta
    Route::get('/export-kodebooking', function () {
        return Excel::download(new DataKodeBookingExport, 'QLJ_Data_Kodebooking.csv', \Maatwebsite\Excel\Excel::CSV);
    })->name('export_kodebooking');

    Route::get('/export-taskid', function () {
        return Excel::download(new TaskIdExport, 'QLJ_Taskid.csv', \Maatwebsite\Excel\Excel::CSV);
    })->name('export_taskid');

    // ==================== QL KULON PROGO ====================
    Route::get('/qlkp_data_kodebooking', [AntrianController::class, 'qlkp_datakodebooking'])->name('qlkp_data_kodebooking');
    Route::get('/qlkp_rekap_kodebooking', [AntrianController::class, 'qlkp_rekap_kodebooking'])->name('qlkp_rekap_kodebooking');
    Route::get('/qlkp_TaskID', [AntrianController::class, 'qlkp_TaskID'])->name('qlkp_TaskID');
    Route::get('/qlkp_rekap_taskid', [AntrianController::class, 'qlkp_rekap_taskid'])->name('qlkp_rekap_taskid');
    Route::get('/qlkp-taskid', [AntrianController::class, 'qlkp_TaskID'])->name('qlkp_taskid');

    Route::get('/get-patient-data-kulonprogo', function (\Illuminate\Http\Request $request) {
        $date = $request->query('date', date('Y-m-d'));
        $kb = \Illuminate\Support\Facades\DB::table('qlkp_data_kodebooking')
            ->whereDate('tanggalperiksa', $date)
            ->count();
        $task = \Illuminate\Support\Facades\DB::table('qlkp_data_taskids')
            ->whereDate('tanggal', $date)
            ->count();

        return response()->json([
            'labels' => ['Kode Booking', 'Task ID'],
            'values' => [$kb, $task],
        ]);
    });

    // Export CSV - QL Kulon Progo
    Route::get('/export-qlkp-kodebooking', function () {
        return Excel::download(new QlkpDataKodebookingExport, 'QLKP_Data_Kodebooking.csv', \Maatwebsite\Excel\Excel::CSV);
    })->name('export_qlkp_kodebooking');

    Route::get('/export-qlkp-taskid', function () {
        return Excel::download(new QlkpTaskIdExport, 'QLKP_Task_ID.csv', \Maatwebsite\Excel\Excel::CSV);
    })->name('export_qlkp_taskid');

    // ==================== LAYANAN PASIEN (WA BLAST) ====================
    Route::get('/wablast', [WABlastController::class, 'index'])->name('wablast.index');
    Route::get('/wablast/riwayat', [WABlastController::class, 'riwayat'])->name('wablast.riwayat');
    Route::post('/wablast/send', [WABlastController::class, 'send'])->name('wablast.send');
    Route::post('/wablast/{id}/reminder', [WABlastController::class, 'sendReminder'])->name('wablast.reminder');
    Route::post('/wablast/{id}/hadir', [WABlastController::class, 'markArrived'])->name('wablast.hadir');
    Route::post('/wablast/{id}/terlambat', [WABlastController::class, 'handleLate'])->name('wablast.terlambat');
    Route::delete('/wablast/{id}', [WABlastController::class, 'destroy'])->name('wablast.destroy');

    // ==================== KEAMANAN SISTEM & AUDIT LOG ====================
    Route::get('/security-settings', [AdminSecurityController::class, 'index'])->name('security.index');
    Route::post('/security-settings/profile', [AdminSecurityController::class, 'updateProfile'])->name('security.profile');
    Route::post('/security-settings/admin', [AdminSecurityController::class, 'storeAdmin'])->name('security.store');
    Route::post('/security-settings/admin/{id}/toggle', [AdminSecurityController::class, 'toggleStatus'])->name('security.toggle');
});