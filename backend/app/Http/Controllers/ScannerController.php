<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Mahasiswa;
use App\Models\Presensi;
use App\Models\RiwayatPoin;

class ScannerController extends Controller
{
    public function presensi(Request $request)
    {
        $request->validate([
            'qr_token' => 'required|string',
        ]);

        $mahasiswa = Mahasiswa::where('qr_token', $request->qr_token)->first();

        if (!$mahasiswa) {
            return response()->json([
                'status' => 'error',
                'message' => 'Mahasiswa tidak ditemukan.',
            ], 404);
        }

        Presensi::create([
            'mahasiswa_id' => $mahasiswa->id,
            'status' => 'hadir',
            'waktu_scan' => now(),
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Presensi berhasil dicatat.',
            'data' => [
                'nama_lengkap' => $mahasiswa->nama_lengkap,
                'nim' => $mahasiswa->nim,
            ]
        ], 200);
    }

    public function kelolaPoin(Request $request)
    {
        $request->validate([
            'qr_token' => 'required|string',
            'jenis_poin' => 'required|in:kedisiplinan,keaktifan,penugasan',
            'jumlah_poin' => 'required|integer',
            'alasan' => 'required|string',
        ]);

        $mahasiswa = Mahasiswa::where('qr_token', $request->qr_token)->first();

        if (!$mahasiswa) {
            return response()->json([
                'status' => 'error',
                'message' => 'Mahasiswa tidak ditemukan.',
            ], 404);
        }

        DB::transaction(function () use ($request, $mahasiswa) {
            // 1. Insert ke tabel riwayat_poin
            RiwayatPoin::create([
                'mahasiswa_id' => $mahasiswa->id,
                'penindak_id' => auth()->id(),
                'jenis_poin' => $request->jenis_poin,
                'jumlah_poin' => $request->jumlah_poin,
                'alasan' => $request->alasan,
            ]);

            // 2. Mapping manual ke nama kolom database yang benar
            $kolomPoin = match ($request->jenis_poin) {
                'kedisiplinan' => 'poin_disiplin',
                'keaktifan' => 'poin_keaktifan',
                'penugasan' => 'poin_penugasan',
            };

            // 3. Update poin
            $mahasiswa->increment($kolomPoin, $request->jumlah_poin);
        });

        // Ambil data terbaru setelah diupdate
        $mahasiswa->refresh();
        
        $kolomPoin = match ($request->jenis_poin) {
            'kedisiplinan' => 'poin_disiplin',
            'keaktifan' => 'poin_keaktifan',
            'penugasan' => 'poin_penugasan',
        };

        return response()->json([
            'status' => 'success',
            'message' => 'Poin berhasil dikelola.',
            'data' => [
                'nama_lengkap' => $mahasiswa->nama_lengkap,
                'jenis_poin' => $request->jenis_poin,
                'sisa_poin_terbaru' => $mahasiswa->{$kolomPoin},
                'total_keseluruhan' => $mahasiswa->total_keseluruhan,
            ]
        ], 200);
    }

    public function syncData(Request $request)
    {
        $request->validate([
            'data' => 'required|array',
        ]);

        // Simpan log mentah dulu sebagai audit trail
        $syncLog = \App\Models\SyncLog::create([
            'payload' => $request->data,
            'status' => 'pending',
        ]);

        DB::transaction(function () use ($request) {
            foreach ($request->data as $item) {
                $mahasiswa = Mahasiswa::where('qr_token', $item['qr_token'])->first();
                if (!$mahasiswa) continue;

                // Jika ada data 'jumlah_poin', ini operasi Poin
                if (isset($item['jumlah_poin'])) {
                    RiwayatPoin::create([
                        'mahasiswa_id' => $mahasiswa->id,
                        'penindak_id' => auth()->id(),
                        'jenis_poin' => $item['jenis_poin'],
                        'jumlah_poin' => $item['jumlah_poin'],
                        'alasan' => $item['alasan'] ?? 'Sync Offline',
                    ]);

                    $kolomPoin = match ($item['jenis_poin']) {
                        'kedisiplinan' => 'poin_disiplin',
                        'keaktifan' => 'poin_keaktifan',
                        'penugasan' => 'poin_penugasan',
                    };
                    $mahasiswa->increment($kolomPoin, $item['jumlah_poin']);
                } 
                // Jika tidak ada poin, ini operasi Presensi
                else {
                    Presensi::create([
                        'mahasiswa_id' => $mahasiswa->id,
                        'status' => 'hadir',
                        'waktu_scan' => now(),
                    ]);
                }
            }
        });

        $syncLog->update(['status' => 'synced']);

        return response()->json([
            'status' => 'success',
            'message' => count($request->data) . ' data scan offline berhasil disinkronisasi.',
        ], 200);
    }
}
