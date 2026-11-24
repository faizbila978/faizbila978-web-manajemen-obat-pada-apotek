<?php

namespace App\Http\Controllers;

use App\Models\DataSensor;
use App\Models\Medicine;
use App\Models\MedicineBatch;
use App\Models\Penjualan;
use App\Models\Perangkat;
use App\Models\ScreeningAlergi;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    private const STOK_MENIPIS   = 5;   // sama dengan halaman Stok & Mutasi
    private const HARI_HAMPIR_EXP = 60; // sama dengan halaman Stok & Mutasi
    private const STOK_NORMAL    = 50;  // stok yang dianggap "penuh" untuk bar di tabel
    private const BARIS_TABEL    = 10;

    public function index()
    {
        $hariIni = Carbon::today();
        $batasHampir = $hariIni->copy()->addDays(self::HARI_HAMPIR_EXP);
        $hari = $hariIni->toDateString();
        $batas = $batasHampir->toDateString();

        // ---------- 4 kartu ringkas ----------
        // Tabel/model penjualan bisa saja belum ada (migration belum dijalankan): jangan sampai dashboard error
        $adaPenjualan = Schema::hasTable('penjualans') && class_exists(Penjualan::class);

        $penjualanHariIni = $adaPenjualan
            ? Penjualan::whereDate('tgl_transaksi', $hari)
                ->selectRaw('COALESCE(SUM(total), 0) as total, COUNT(*) as jumlah')->first()
            : null;

        $ringkas = [
            'totalObat' => Medicine::count(),
            'kategori'  => Medicine::whereNotNull('kategori')->where('kategori', '!=', '')->distinct()->count('kategori'),
            'habis'     => Medicine::where('stok', 0)->count(),
            'menipis'   => Medicine::where('stok', '>', 0)->where('stok', '<=', self::STOK_MENIPIS)->count(),
            'sudahExp'  => MedicineBatch::where('current_stock', '>', 0)
                ->whereDate('expired_date', '<', $hari)->distinct()->count('id_obat'),
            'hampirExp' => MedicineBatch::where('current_stock', '>', 0)
                ->whereDate('expired_date', '>=', $hari)->whereDate('expired_date', '<=', $batas)->distinct()->count('id_obat'),
            'penjualan' => (float) ($penjualanHariIni->total ?? 0),
            'transaksi' => (int) ($penjualanHariIni->jumlah ?? 0),
        ];

        // ---------- Tabel: obat yang perlu perhatian ----------
        $kandidat = Medicine::query()
            ->select('obats.*')
            ->selectSub(
                MedicineBatch::query()->selectRaw('MIN(expired_date)')
                    ->whereColumn('medicine_batches.id_obat', 'obats.id_obat')
                    ->where('current_stock', '>', 0),
                'exp_terdekat'
            )
            ->where(function ($q) use ($batas) {
                $q->where('stok', '<=', self::STOK_MENIPIS)
                  ->orWhereExists(function ($s) use ($batas) {
                      $s->select(DB::raw(1))->from('medicine_batches')
                        ->whereColumn('medicine_batches.id_obat', 'obats.id_obat')
                        ->where('current_stock', '>', 0)
                        ->whereDate('expired_date', '<=', $batas);
                  });
            })
            ->limit(1000)->get()->all();

        $perhatian = $this->susunBaris($kandidat, $hariIni, $batasHampir);

        // ---------- Penjualan 7 hari ----------
        $mulai = $hariIni->copy()->subDays(6);
        $perHari = [];
        if ($adaPenjualan) {
            $baris = Penjualan::whereDate('tgl_transaksi', '>=', $mulai->toDateString())
                ->selectRaw('DATE(tgl_transaksi) as tgl, SUM(total) as total, COUNT(*) as jumlah')
                ->groupByRaw('DATE(tgl_transaksi)')->get();
            foreach ($baris as $r) {
                $perHari[Carbon::parse($r->tgl)->toDateString()] = (float) $r->total;
            }
        }
        $grafikPenjualan = $this->isiHari($perHari, $mulai, 7);
        $totalMinggu = array_sum($grafikPenjualan['nilai']);

        // ---------- Skrining hari ini ----------
        $skrining = (Schema::hasTable('screening_alergis') && Schema::hasColumn('screening_alergis', 'status'))
            ? ScreeningAlergi::whereDate('tgl_screening', $hari)
                ->selectRaw('status, COUNT(*) as c')->groupBy('status')->pluck('c', 'status')->all()
            : [];
        $skrining = [
            'aman'             => (int) ($skrining['aman'] ?? 0),
            'peringatan'       => (int) ($skrining['peringatan'] ?? 0),
            'perlu_verifikasi' => (int) ($skrining['perlu_verifikasi'] ?? 0),
        ];

        return view('dashboard', [
            'tanggal'         => $hariIni->copy()->locale('id')->translatedFormat('l, d F Y'),
            'ringkas'         => $ringkas,
            'perhatian'       => $perhatian,
            'grafikPenjualan' => $grafikPenjualan,
            'totalMinggu'     => $totalMinggu,
            'skrining'        => $skrining,
            'sensor'          => $this->dataSensor(),
            'stokMenipis'     => self::STOK_MENIPIS,
        ]);
    }

    /**
     * Mengubah daftar obat kandidat menjadi baris tabel berprioritas:
     * 1 Kedaluwarsa, 2 Habis, 3 Hampir exp, 4 Menipis. Mengambil BARIS_TABEL teratas.
     * (Murni PHP tanpa Eloquent agar mudah diuji.)
     */
    private function susunBaris(array $kandidat, \DateTimeInterface $hariIni, \DateTimeInterface $batasHampir): array
    {
        $rows = [];
        foreach ($kandidat as $m) {
            $exp = !empty($m->exp_terdekat) ? new \DateTimeImmutable((string) $m->exp_terdekat) : null;
            $stok = (int) $m->stok;

            $flag = [];
            if ($exp && $exp < $hariIni) {
                $flag['Kedaluwarsa'] = 1;
            }
            if ($stok === 0) {
                $flag['Habis'] = 2;
            }
            if ($exp && $exp >= $hariIni && $exp <= $batasHampir) {
                $flag['Hampir exp'] = 3;
            }
            if ($stok > 0 && $stok <= self::STOK_MENIPIS) {
                $flag['Menipis'] = 4;
            }
            if (!$flag) {
                continue;
            }
            asort($flag);

            $rows[] = [
                'nama'     => $m->nama_obat,
                'jenis'    => $m->jenis,
                'kategori' => $m->kategori,
                'stok'     => $stok,
                'exp'      => $exp,
                'hari'     => $exp ? (int) round(($exp->getTimestamp() - $hariIni->getTimestamp()) / 86400) : null,
                'status'   => array_keys($flag),
                'rank'     => min($flag),
                'persen'   => min(100, (int) round($stok / self::STOK_NORMAL * 100)),
            ];
        }

        // Dalam satu prioritas: Kedaluwarsa/Hampir exp -> yang tanggalnya paling awal dulu;
        // Habis/Menipis -> stok paling sedikit dulu.
        $kunci = function (array $r): array {
            $ts = $r['exp'] ? $r['exp']->getTimestamp() : PHP_INT_MAX;
            return in_array($r['rank'], [1, 3], true)
                ? [$r['rank'], $ts, $r['stok'], $r['nama']]
                : [$r['rank'], $r['stok'], $ts, $r['nama']];
        };
        usort($rows, fn ($a, $b) => $kunci($a) <=> $kunci($b));

        return array_slice($rows, 0, self::BARIS_TABEL);
    }

    // Mengisi 7 hari berurutan (hari tanpa penjualan bernilai 0)
    private function isiHari(array $perHari, \DateTimeInterface $mulai, int $jumlahHari): array
    {
        $labels = [];
        $nilai = [];
        $awal = \DateTimeImmutable::createFromInterface($mulai);
        for ($i = 0; $i < $jumlahHari; $i++) {
            $d = $awal->modify("+{$i} day");
            $labels[] = $d->format('d/m');
            $nilai[] = (float) ($perHari[$d->format('Y-m-d')] ?? 0);
        }
        return ['labels' => $labels, 'nilai' => $nilai];
    }

    // Kondisi ruang penyimpanan (perangkat pertama) + grafik 24 jam terakhir
    private function dataSensor(): ?array
    {
        $p = Perangkat::with('batasan')->orderBy('id_perangkat')->first();
        if (!$p) {
            return null;
        }

        $b = $p->batasan;
        $batas = [
            'suhu'   => [(float) ($b->suhu_minimal ?? 15),   (float) ($b->suhu_maksimal ?? 30)],
            'lembap' => [(float) ($b->lembap_minimal ?? 40), (float) ($b->lembap_maksimal ?? 60)],
        ];

        $dasar = DataSensor::where('id_perangkat', $p->id_perangkat);
        $terkini = (clone $dasar)->orderBy('waktu_catat', 'desc')->first();

        $format = 'H:i';
        $data = (clone $dasar)->where('waktu_catat', '>=', now()->subDay())
            ->orderBy('waktu_catat')->limit(288)->get(['suhu', 'kelembapan', 'waktu_catat']);
        if ($data->isEmpty()) { // data simulasi lama: tampilkan 20 pembacaan terakhir
            $data = (clone $dasar)->orderBy('waktu_catat', 'desc')->limit(20)
                ->get(['suhu', 'kelembapan', 'waktu_catat'])->reverse()->values();
            $format = 'd/m H:i';
        }

        $suhu = $terkini ? (float) $terkini->suhu : null;
        $lembap = $terkini ? (float) $terkini->kelembapan : null;

        return [
            'nama'     => $p->nama_perangkat,
            'lokasi'   => $p->lokasi,
            'suhu'     => $suhu,
            'lembap'   => $lembap,
            'waktu'    => $terkini ? Carbon::parse($terkini->waktu_catat)->format('d/m/Y H:i') : null,
            'batas'    => $batas,
            'suhuOk'   => $suhu === null || ($suhu >= $batas['suhu'][0] && $suhu <= $batas['suhu'][1]),
            'lembapOk' => $lembap === null || ($lembap >= $batas['lembap'][0] && $lembap <= $batas['lembap'][1]),
            'grafik'   => [
                'labels' => $data->map(fn ($r) => Carbon::parse($r->waktu_catat)->format($format))->values()->all(),
                'suhu'   => $data->pluck('suhu')->map(fn ($v) => round((float) $v, 1))->values()->all(),
                'lembap' => $data->pluck('kelembapan')->map(fn ($v) => round((float) $v, 1))->values()->all(),
                'batas'  => $batas,
            ],
        ];
    }
}