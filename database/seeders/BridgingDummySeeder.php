<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Carbon\Carbon;
use Faker\Factory as Faker;

class BridgingDummySeeder extends Seeder
{
    public function run()
    {
        $faker = Faker::create('id_ID');

        DB::table('data_taskids')->truncate();
        DB::table('data_kodebooking')->truncate();
        DB::table('qlkp_data_taskids')->truncate();
        DB::table('qlkp_data_kodebooking')->truncate();

        $poliList = [
            ['kode' => 'INT', 'nama' => 'Poli Penyakit Dalam', 'kodedokter' => '21045', 'dokter' => 'dr. Hendra Wijaya, Sp.PD'],
            ['kode' => 'ANA', 'nama' => 'Poli Anak', 'kodedokter' => '21088', 'dokter' => 'dr. Ratna Sari, Sp.A'],
            ['kode' => 'OBG', 'nama' => 'Poli Kandungan & Kebidanan', 'kodedokter' => '21102', 'dokter' => 'dr. Dimas Prasetyo, Sp.OG'],
            ['kode' => 'SAR', 'nama' => 'Poli Saraf', 'kodedokter' => '21115', 'dokter' => 'dr. Nisa Rahmawati, Sp.N'],
            ['kode' => 'MAT', 'nama' => 'Poli Mata', 'kodedokter' => '21129', 'dokter' => 'dr. Bagus Santoso, Sp.M'],
            ['kode' => 'GIG', 'nama' => 'Poli Gigi & Mulut', 'kodedokter' => '21140', 'dokter' => 'drg. Putri Maharani'],
            ['kode' => 'BED', 'nama' => 'Poli Bedah Umum', 'kodedokter' => '21152', 'dokter' => 'dr. Agung Nugroho, Sp.B'],
            ['kode' => 'ORT', 'nama' => 'Poli Ortopedi', 'kodedokter' => '21168', 'dokter' => 'dr. Rendra Pratama, Sp.OT'],
            ['kode' => 'THT', 'nama' => 'Poli THT-KL', 'kodedokter' => '21174', 'dokter' => 'dr. Maya Kusuma, Sp.THT-KL'],
            ['kode' => 'JAN', 'nama' => 'Poli Jantung & Pembuluh Darah', 'kodedokter' => '21190', 'dokter' => 'dr. Surya Mahendra, Sp.JP'],
        ];

        $errorBookingMessages = [
            'Nomor referensi sudah terbit SEP pada kunjungan sebelumnya',
            'Rujukan untuk tanggal periksa tidak valid / masa berlaku habis',
            'Kuota antrean JKN poli pada jam praktek tersebut sudah penuh',
            'Timeout koneksi ke Web Service BPJS (Menunggu Auto-Retry)',
            'Peserta tidak terdaftar / status kepesertaan BPJS tidak aktif',
            'Jadwal praktek dokter pada hari tersebut belum tersedia di HFIS',
        ];

        $cabangConfigs = [
            [
                'prefix' => 'QLJ',
                'tabel_booking' => 'data_kodebooking',
                'tabel_taskid' => 'data_taskids',
                'jumlah' => 750, // Total gabungan dengan QLKP = 1.250 Kode Booking
            ],
            [
                'prefix' => 'QLKP',
                'tabel_booking' => 'qlkp_data_kodebooking',
                'tabel_taskid' => 'qlkp_data_taskids',
                'jumlah' => 500,
            ],
        ];

        foreach ($cabangConfigs as $cabang) {
            $bookingRows = [];
            $taskidRows = [];
            $hasStatusColumn = Schema::hasColumn($cabang['tabel_booking'], 'statuspemeriksaan');

            for ($i = 1; $i <= $cabang['jumlah']; $i++) {
                // 85 data pertama diset hari ini agar grafik dashboard hari ini langsung ramai, sisanya tersebar 1-29 hari lalu
                $daysAgo = $i <= 85 ? 0 : rand(1, 29);
                $tanggalPeriksa = Carbon::now()->subDays($daysAgo);
                $tglStr = $tanggalPeriksa->format('Y-m-d');
                $tglCompact = $tanggalPeriksa->format('Ymd');

                $poli = $poliList[array_rand($poliList)];
                $noAntrian = rand(1, 60);
                $kodeBooking = $cabang['prefix'] . '-' . $tglCompact . '-' . str_pad($i, 4, '0', STR_PAD_LEFT);
                $idPendaftaran = 'REG' . $tglCompact . str_pad($i, 4, '0', STR_PAD_LEFT);
                $norm = str_pad(rand(10000, 999999), 6, '0', STR_PAD_LEFT);

                // 78% Sukses (200 ok), 22% Error/Retry (201 / 500)
                $isSuccess = rand(1, 100) <= 78;
                if ($isSuccess) {
                    $code = '200';
                    $message = 'ok';
                    $reupload = 0;
                    $statusPemeriksaan = $daysAgo > 0 ? 'Selesai' : 'Sedang Dilayani';
                } else {
                    $code = rand(0, 1) ? '201' : '500';
                    $message = $errorBookingMessages[array_rand($errorBookingMessages)];
                    $reupload = 1;
                    $statusPemeriksaan = 'Belum Dilayani';
                }

                $caraBayar = rand(1, 10) <= 8 ? 'BPJS KESEHATAN' : 'UMUM';
                $noJkn = $caraBayar === 'BPJS KESEHATAN' ? '000' . $faker->numerify('##########') : null;
                $nik = '340' . $faker->numerify('#############');
                $noTelpon = '08' . $faker->numerify('##########');
                $noReferensi = $caraBayar === 'BPJS KESEHATAN'
                    ? '1201R001' . $tanggalPeriksa->format('my') . 'B' . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT)
                    : null;

                $estimasiDilayani = $tanggalPeriksa->copy()->setTime(8, 0, 0)->addMinutes($noAntrian * 5)->timestamp * 1000;

                $payloadRequest = [
                    'kodebooking' => $kodeBooking,
                    'jenispasien' => $caraBayar === 'BPJS KESEHATAN' ? 'JKN' : 'NON JKN',
                    'nomorkartu' => $noJkn ?? '',
                    'nik' => $nik,
                    'nohp' => $noTelpon,
                    'kodepoli' => $poli['kode'],
                    'namapoli' => $poli['nama'],
                    'pasienbaru' => rand(0, 1),
                    'norm' => $norm,
                    'tanggalperiksa' => $tglStr,
                    'kodedokter' => $poli['kodedokter'],
                    'namadokter' => $poli['dokter'],
                    'jampraktek' => '08:00-14:00',
                    'jeniskunjungan' => rand(1, 4),
                    'nomorreferensi' => $noReferensi ?? '',
                    'nomorantrean' => $poli['kode'] . '-' . str_pad($noAntrian, 3, '0', STR_PAD_LEFT),
                    'angkaantrean' => $noAntrian,
                    'estimasidilayani' => $estimasiDilayani,
                    'sisakuotajkn' => max(0, 40 - $noAntrian),
                    'kuotajkn' => 40,
                    'sisakuotanonjkn' => 20,
                    'kuotanonjkn' => 20,
                    'keterangan' => 'Peserta harap 30 menit lebih awal guna pencatatan administrasi.',
                ];

                $payloadResponse = [
                    'metadata' => [
                        'code' => (int) $code,
                        'message' => $message,
                    ],
                ];

                $createdAt = $tanggalPeriksa->copy()->setTime(rand(7, 13), rand(0, 59), rand(0, 59));

                $row = [
                    'idpendaftaran' => $idPendaftaran,
                    'norm' => $norm,
                    'kodebooking' => $kodeBooking,
                    'carabayar' => $caraBayar,
                    'noantrian' => $noAntrian,
                    'idjeniskunjungan' => rand(1, 4),
                    'tanggalperiksa' => $tglStr,
                    'ispasienlama' => rand(0, 1),
                    'nojkn' => $noJkn,
                    'nik' => $nik,
                    'notelpon' => $noTelpon,
                    'nomorreferensi' => $noReferensi,
                    'quota_jkn' => 40,
                    'quota_jkn_sisa' => max(0, 40 - $noAntrian),
                    'quota_nonjkn' => 20,
                    'quota_nonjkn_sisa' => 20,
                    'estimasidilayani' => $estimasiDilayani,
                    'bpjs_kodedokter' => $poli['kodedokter'],
                    'namadokter' => $poli['dokter'],
                    'kodeunit' => $poli['kode'],
                    'namaunit' => $poli['nama'],
                    'jammulai' => '08:00:00',
                    'jamakhir' => '14:00:00',
                    'code' => $code,
                    'message' => $message,
                    'request' => json_encode($payloadRequest),
                    'response' => json_encode($payloadResponse),
                    'reupload' => $reupload,
                    'created_at' => $createdAt,
                    'updated_at' => $createdAt,
                ];

                if ($hasStatusColumn) {
                    $row['statuspemeriksaan'] = $statusPemeriksaan;
                }

                $bookingRows[] = $row;

                // Generate Task ID 1 s/d 5 untuk masing-masing Kode Booking
                $maxTask = $isSuccess ? 5 : rand(1, 3);
                $waktuTask = $createdAt->copy();

                for ($task = 1; $task <= $maxTask; $task++) {
                    $waktuTask = $waktuTask->copy()->addMinutes(rand(4, 15));
                    $timestampMs = $waktuTask->timestamp * 1000;

                    $taskOk = ($isSuccess || $task < $maxTask);
                    $taskCode = $taskOk ? '200' : '201';
                    $taskMsg = $taskOk ? 'success' : 'Task ID ' . ($task - 1) . ' belum terkirim (Retry)';

                    $taskidRows[] = [
                        'kodebooking' => $kodeBooking,
                        'waktu' => $timestampMs,
                        'taskid' => $task,
                        'idpendaftaran' => $idPendaftaran,
                        'code' => $taskCode,
                        'message' => $taskMsg,
                        'tanggal' => $waktuTask->format('Y-m-d'),
                        'jam' => $waktuTask->format('H:i:s'),
                        'request' => json_encode([
                            'kodebooking' => $kodeBooking,
                            'taskid' => $task,
                            'waktu' => $timestampMs,
                        ]),
                        'response' => json_encode([
                            'metadata' => [
                                'code' => (int) $taskCode,
                                'message' => $taskMsg,
                            ],
                        ]),
                        'reupload' => $taskOk ? 0 : 1,
                        'created_at' => $waktuTask,
                        'updated_at' => $waktuTask,
                    ];
                }
            }

            // Bulk Insert per 250 baris dalam 1 transaksi agar super cepat
            DB::transaction(function () use ($cabang, $bookingRows, $taskidRows) {
                foreach (array_chunk($bookingRows, 250) as $bookingChunk) {
                    DB::table($cabang['tabel_booking'])->insert($bookingChunk);
                }
                foreach (array_chunk($taskidRows, 250) as $taskChunk) {
                    DB::table($cabang['tabel_taskid'])->insert($taskChunk);
                }
            });
        }
    }
}