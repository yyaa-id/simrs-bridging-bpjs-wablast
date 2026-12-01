<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class WABlastController extends Controller
{
    public function index()
    {
        $totalRiwayat = DB::table('wa_blast_logs')->count();
        return view('wablast.index', compact('totalRiwayat'));
    }

    public function riwayat()
    {
        $logs = DB::table('wa_blast_logs')
            ->orderBy('created_at', 'desc')
            ->get();

        // Hitung ringkasan rekap keselamatan & kehadiran pasien untuk RS
        $stats = [
            'total' => $logs->count(),
            'hadir' => $logs->where('status_kedatangan', 'Hadir')->count(),
            'menunggu' => $logs->where('status_kedatangan', 'Belum Datang')->count(),
            'terlambat' => $logs->whereIn('status_kedatangan', ['Terlambat', 'Dijadwal Ulang'])->count(),
            'batal' => $logs->where('status_kedatangan', 'Batal / No-Show')->count(),
        ];

        return view('wablast.riwayat', compact('logs', 'stats'));
    }

    public function send(Request $request)
    {
        $phone = $this->normalizePhone($request->phone);
        $name =$request->name;
        $cabang =$request->cabang ?? 'RSU Queen Latifa Yogyakarta';
        $appointmentDate = Carbon::parse($request->appointment_date);
        $tglFormatted =$appointmentDate->translatedFormat('d M Y \p\u\k\u\l H:i') . ' WIB';

        $pesan = "Halo Bapak/Ibu {$name},\n\n"
            . "Mengingatkan jadwal pemeriksaan Anda di *{$cabang}* pada:\n"
            . "📅 *{$tglFormatted}*\n\n"
            . "Mohon hadir 30 menit sebelum jadwal pelayanan untuk proses verifikasi antrean JKN/BPJS. Terima kasih.";

        $statusKirim =$this->dispatchWhatsApp($phone,$name, $request->appointment_date,$pesan);

        DB::table('wa_blast_logs')->insert([
            'kodebooking' => 'QL-' . $appointmentDate->format('Ymd') . '-' . rand(100, 999),
            'cabang' => $cabang,
            'phone' => $phone,
            'name' => $name,
            'appointment_date' => $appointmentDate->format('Y-m-d H:i:s'),
            'status_kirim' => $statusKirim,
            'status_kedatangan' => 'Belum Datang',
            'reminder_count' => 0,
            'pesan' => $pesan,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $waDirectUrl = 'https://api.whatsapp.com/send?phone=' . $phone . '&text=' . urlencode($pesan);

        return redirect()->route('wablast.index')
            ->with('saved_notification', [
                'name' => $name,
                'phone' => $phone,
                'cabang' => $cabang,
                'jadwal' => $tglFormatted,
                'wa_url' => $waDirectUrl,
            ]);
    }

    public function sendReminder($id)
    {
        $log = DB::table('wa_blast_logs')->where('id',$id)->first();
        if (!$log) {
            return redirect()->route('wablast.riwayat')->with('error', 'Data riwayat tidak ditemukan.');
        }

        $jamPeriksa = Carbon::parse($log->appointment_date)->format('H:i');$pesanReminder = "⏰ *REMINDER H-5 MENIT*\n\n"
            . "Halo Bapak/Ibu {$log->name}, jadwal pemeriksaan Anda di *{$log->cabang}* akan dimulai pada pukul *{$jamPeriksa} WIB* (5 menit lagi).\n"
            . "Mohon segera menuju loket pendaftaran/poli agar nomor antrean Anda tidak terlewat. Terima kasih.";

        $statusKirim =$this->dispatchWhatsApp($log->phone,$log->name, $log->appointment_date,$pesanReminder);

        DB::table('wa_blast_logs')->where('id', $id)->update([
            'reminder_count' => $log->reminder_count + 1, 'status_kirim' =>$statusKirim,
            'pesan' => $pesanReminder,
            'updated_at' => now(),
        ]);

        $waDirectUrl = 'https://api.whatsapp.com/send?phone=' . $log->phone . '&text=' . urlencode($pesanReminder);

        return redirect()->route('wablast.riwayat')
            ->with('success', "Reminder H-5 menit untuk {$log->name} berhasil dicatat & siap dikirim ke WhatsApp.")
            ->with('wa_action_url', $waDirectUrl);
    }

    public function markArrived($id)
    {
        $log = DB::table('wa_blast_logs')->where('id', $id)->first();$waktuHadir = now()->format('H:i') . ' WIB';
        $catatanLama =$log && $log->tindakan_terlambat ? $log->tindakan_terlambat . " | " : "";

        DB::table('wa_blast_logs')->where('id', $id)->update([
            'status_kedatangan' => 'Hadir',
            'tindakan_terlambat' => $catatanLama . "Check-in hadir pukul {$waktuHadir}",
            'updated_at' => now(),
        ]);

        return redirect()->route('wablast.riwayat')
            ->with('success', "Pasien {$log->name} tercatat Sudah Hadir pada pukul {$waktuHadir}.");
    }

    public function handleLate(Request $request,$id)
    {
        $log = DB::table('wa_blast_logs')->where('id',$id)->first();
        if (!$log) {
            return redirect()->route('wablast.riwayat')->with('error', 'Data tidak ditemukan.');
        }

        $tindakan =$request->tindakan;
        $jadwalLama = Carbon::parse($log->appointment_date);
        $buatJadwalBaru = in_array($tindakan, [
            'Digeser ke Akhir Sesi Antrean Poli',
            'Jadwalkan Ulang ke Sesi Berikutnya'
        ]);

        if ($buatJadwalBaru) {
            $jadwalBaru =$request->filled('jadwal_baru')
                ? Carbon::parse($request->jadwal_baru)
                : $jadwalLama->copy()->addHours(2);

            $jadwalBaruFormatted =$jadwalBaru->translatedFormat('d M Y \p\u\k\u\l H:i') . ' WIB';
            $statusLama =$tindakan === 'Jadwalkan Ulang ke Sesi Berikutnya' ? 'Dijadwal Ulang' : 'Terlambat';
            $catatanAuditLama = "{$tindakan} → Dialihkan ke jadwal baru: {$jadwalBaruFormatted}";

            // 1. Update baris lama sebagai jejak audit keterlambatan
            DB::table('wa_blast_logs')->where('id', $id)->update([
                'status_kedatangan' => $statusLama,
                'tindakan_terlambat' => $catatanAuditLama,
                'updated_at' => now(),
            ]);

            $pesanPenyesuaian = "⚠️ *INFORMASI PENYESUAIAN JADWAL ANTREAN*\n\n"
                . "Halo Bapak/Ibu {$log->name}, jadwal pemeriksaan Anda sebelumnya di *{$log->cabang}* (pukul {$jadwalLama->format('H:i')} WIB) telah melewati batas waktu kedatangan.\n"
                . "📌 *Tindakan Pelayanan:* {$tindakan}\n"
                . "🕒 *Jadwal Pemeriksaan Baru:* *{$jadwalBaruFormatted}*\n\n"
                . "Mohon hadir tepat waktu pada jadwal penyesuaian tersebut demi kelancaran pelayanan medis. Terima kasih.";

            $statusKirim =$this->dispatchWhatsApp($log->phone,$log->name, $jadwalBaru->format('Y-m-d H:i:s'),$pesanPenyesuaian);

            // 2. Otomatis buat baris riwayat baru pada jam yang telah ditentukan untuk pemantauan kehadiran berikutnya
            DB::table('wa_blast_logs')->insert([
                'kodebooking' => ($log->kodebooking ?? 'QL') . '-ADJ',
                'cabang' => $log->cabang,
                'phone' => $log->phone,
                'name' => $log->name,
                'appointment_date' => $jadwalBaru->format('Y-m-d H:i:s'),
                'status_kirim' => $statusKirim,
                'status_kedatangan' => 'Belum Datang',
                'reminder_count' => 0,
                'pesan' => $pesanPenyesuaian,
                'tindakan_terlambat' => "Jadwal Penyesuaian (Dari sesi {$jadwalLama->format('d/m H:i')} WIB)",
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $waDirectUrl = 'https://api.whatsapp.com/send?phone=' . $log->phone . '&text=' . urlencode($pesanPenyesuaian);

            return redirect()->route('wablast.riwayat')
                ->with('success', "Tindakan '{$tindakan}' dicatat & jadwal baru otomatis dibuat pada {$jadwalBaruFormatted} untuk pemantauan kehadiran.")
                ->with('wa_action_url', $waDirectUrl);
        }

        // Jika tindakan adalah Pembatalan Otomatis (No-Show)
        $pesanBatal = "⚠️ *INFORMASI PEMBATALAN ANTREAN (NO-SHOW)*\n\n"
            . "Halo Bapak/Ibu {$log->name}, dikarenakan melewati batas waktu kedatangan pada jadwal pukul {$jadwalLama->format('H:i')} WIB di *{$log->cabang}*, kode booking antrean JKN Anda dibatalkan otomatis oleh sistem.\n"
            . "Silakan melakukan pendaftaran ulang melalui Mobile JKN atau loket Admisi apabila masih membutuhkan pemeriksaan. Terima kasih.";

        $statusKirim =$this->dispatchWhatsApp($log->phone,$log->name, $log->appointment_date,$pesanBatal);

        DB::table('wa_blast_logs')->where('id', $id)->update([
            'status_kedatangan' => 'Batal / No-Show',
            'tindakan_terlambat' => "{$tindakan} (Tercatat pukul " . now()->format('H:i') . " WIB)",
            'status_kirim' => $statusKirim,
            'pesan' => $pesanBatal,
            'updated_at' => now(),
        ]);

        $waDirectUrl = 'https://api.whatsapp.com/send?phone=' . $log->phone . '&text=' . urlencode($pesanBatal);

        return redirect()->route('wablast.riwayat')
            ->with('success', "Pasien {$log->name} ditandai Batal / No-Show dan notifikasi WA disiapkan.")
            ->with('wa_action_url', $waDirectUrl);
    }

    public function destroy($id)
    {
        DB::table('wa_blast_logs')->where('id', $id)->delete();

        return redirect()->route('wablast.riwayat')
            ->with('success', 'Riwayat pesan WhatsApp berhasil dihapus.');
    }

    private function normalizePhone($phone)
    {
        $clean = preg_replace('/[^0-9]/', '',$phone);
        if (str_starts_with($clean, '0')) {
            return '62' . substr($clean, 1);
        }
        return $clean;
    }

    private function dispatchWhatsApp($phone,$name, $appointmentDate,$message)
    {
        $client = new \GuzzleHttp\Client(['timeout' => 3]);

        $fonnteToken = env('FONNTE_TOKEN');
        if (!empty($fonnteToken)) {
            try {
                $client->post('https://api.fonnte.com/send', [
                    'headers' => ['Authorization' => $fonnteToken],
                    'form_params' => [
                        'target' => $phone,
                        'message' => $message,
                    ]
                ]);
                return 'Terkirim via Gateway';
            } catch (\Exception $e) {
            }
        }

        try {
            $client->post('http://localhost:3000/send-message', [
                'json' => [
                    'phone' => $phone,
                    'name' => $name,
                    'appointment_date' => $appointmentDate,
                    'message' => $message,
                ]
            ]);
            return 'Terkirim via Server Lokal';
        } catch (\Exception $e) {
            return 'Terkirim via WhatsApp Web/App';
        }
    }
}