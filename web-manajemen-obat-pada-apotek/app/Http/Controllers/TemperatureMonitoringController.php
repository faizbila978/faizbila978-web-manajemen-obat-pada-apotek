<?php

namespace App\Http\Controllers;

use App\Models\DataSensor;
use App\Models\PengaturanBatasan;
use App\Models\Perangkat;
use Carbon\Carbon;
use Illuminate\Http\Request;
use PhpMqtt\Client\ConnectionSettings;
use PhpMqtt\Client\MqttClient;

class TemperatureMonitoringController extends Controller
{
    // Pilih perangkat dari ?lokasi=, kalau tidak ada pakai perangkat pertama
    private function pilihPerangkat($perangkats, $id)
    {
        return $perangkats->firstWhere('id_perangkat', (int) $id) ?? $perangkats->first();
    }

    private function batas(Perangkat $p): array
    {
        $b = $p->batasan;
        return [
            'suhu'   => [(float) ($b->suhu_minimal ?? 15),   (float) ($b->suhu_maksimal ?? 30)],
            'lembap' => [(float) ($b->lembap_minimal ?? 40), (float) ($b->lembap_maksimal ?? 60)],
        ];
    }

    public function index(Request $request)
    {
        $perangkats = Perangkat::with('batasan')->orderBy('id_perangkat')->get();
        $perangkat  = $this->pilihPerangkat($perangkats, $request->input('lokasi'));

        if (!$perangkat) {
            return view('monitoring.index', ['perangkat' => null, 'perangkats' => $perangkats]);
        }

        $batas  = $this->batas($perangkat);
        $rentang = in_array($request->input('rentang'), ['hari', 'minggu', 'bulan'], true)
            ? $request->input('rentang') : 'hari';

        try {
            $tanggal = $request->filled('tanggal')
                ? Carbon::createFromFormat('Y-m-d', $request->input('tanggal'))->startOfDay()
                : Carbon::today();
        } catch (\Throwable $e) {
            $tanggal = Carbon::today();
        }

        $dasar = DataSensor::where('id_perangkat', $perangkat->id_perangkat);

        // ---- Data grafik ----
        if ($rentang === 'hari') {
            $rows = (clone $dasar)
                ->whereDate('waktu_catat', $tanggal->toDateString())
                ->orderBy('waktu_catat')->limit(1000)
                ->get(['suhu', 'kelembapan', 'waktu_catat']);

            $grafik = [
                'labels' => $rows->map(fn ($r) => Carbon::parse($r->waktu_catat)->format('H:i'))->values(),
                'suhu'   => $rows->pluck('suhu')->map(fn ($v) => round($v, 1))->values(),
                'lembap' => $rows->pluck('kelembapan')->map(fn ($v) => round($v, 1))->values(),
            ];
        } else {
            $jumlahHari = $rentang === 'minggu' ? 7 : 30;
            $dari = $tanggal->copy()->subDays($jumlahHari - 1)->toDateString();

            $rows = (clone $dasar)
                ->whereDate('waktu_catat', '>=', $dari)
                ->whereDate('waktu_catat', '<=', $tanggal->toDateString())
                ->selectRaw('DATE(waktu_catat) as tgl, AVG(suhu) as suhu, AVG(kelembapan) as kelembapan')
                ->groupByRaw('DATE(waktu_catat)')
                ->orderByRaw('DATE(waktu_catat)')
                ->get();

            $grafik = [
                'labels' => $rows->map(fn ($r) => Carbon::parse($r->tgl)->format('d/m'))->values(),
                'suhu'   => $rows->pluck('suhu')->map(fn ($v) => round($v, 1))->values(),
                'lembap' => $rows->pluck('kelembapan')->map(fn ($v) => round($v, 1))->values(),
            ];
        }
        $grafik['batas'] = $batas;

        // ---- Pembacaan terbaru (untuk kartu & peringatan) ----
        $terkini = (clone $dasar)->orderBy('waktu_catat', 'desc')->first();

        // ---- Riwayat (10 per halaman) ----
        $riwayat = (clone $dasar)->orderBy('waktu_catat', 'desc')->orderBy('id_sensor', 'desc')
            ->paginate(10)->withQueryString();

        return view('monitoring.index', [
            'perangkats'   => $perangkats,
            'perangkat'    => $perangkat,
            'batas'        => $batas,
            'rentang'      => $rentang,
            'tanggal'      => $tanggal,
            'grafik'       => $grafik,
            'terkini'      => $terkini,
            'riwayat'      => $riwayat,
            'jumlahSensor' => $perangkats->where('status', 'Aktif')->count(),
        ]);
    }

    // Unduh seluruh riwayat sebagai CSV (bisa dibuka di Excel)
    public function export(Request $request)
    {
        $perangkats = Perangkat::with('batasan')->orderBy('id_perangkat')->get();
        $perangkat  = $this->pilihPerangkat($perangkats, $request->input('lokasi'));
        abort_if(!$perangkat, 404, 'Belum ada perangkat.');

        $batas = $this->batas($perangkat);
        $nama  = 'riwayat-monitoring-' . now()->format('Ymd-His') . '.csv';

        return response()->streamDownload(function () use ($perangkat, $batas) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // agar Excel membaca UTF-8
            fputcsv($out, ['Waktu', 'Suhu (C)', 'Kelembapan (%)', 'Status'], ',', '"', '');

            DataSensor::where('id_perangkat', $perangkat->id_perangkat)
                ->orderBy('waktu_catat', 'desc')->orderBy('id_sensor', 'desc')
                ->chunk(1000, function ($rows) use ($out, $batas) {
                    foreach ($rows as $r) {
                        $aman = $r->suhu >= $batas['suhu'][0] && $r->suhu <= $batas['suhu'][1]
                             && $r->kelembapan >= $batas['lembap'][0] && $r->kelembapan <= $batas['lembap'][1];
                        fputcsv($out, [
                            Carbon::parse($r->waktu_catat)->format('Y-m-d H:i:s'),
                            $r->suhu, $r->kelembapan, $aman ? 'Normal' : 'Bahaya',
                        ], ',', '"', '');
                    }
                });
            fclose($out);
        }, $nama, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    // Mengubah ambang batas suhu & kelembapan sebuah perangkat (dibaca juga oleh Dashboard dan ekspor)
    public function updateBatas(Request $request, int $perangkat)
    {
        $p = Perangkat::findOrFail($perangkat);

        $data = $request->validate([
            'suhu_minimal'    => ['required', 'numeric', 'between:-30,60'],
            'suhu_maksimal'   => ['required', 'numeric', 'between:-30,60', 'gt:suhu_minimal'],
            'lembap_minimal'  => ['required', 'numeric', 'between:0,100'],
            'lembap_maksimal' => ['required', 'numeric', 'between:0,100', 'gt:lembap_minimal'],
        ], [
            'required'             => ':attribute wajib diisi.',
            'numeric'              => ':attribute harus berupa angka.',
            'between'              => ':attribute harus di antara :min dan :max.',
            'suhu_maksimal.gt'     => 'Suhu maksimal harus lebih besar dari suhu minimal.',
            'lembap_maksimal.gt'   => 'Kelembapan maksimal harus lebih besar dari kelembapan minimal.',
        ], [
            'suhu_minimal'    => 'Suhu minimal',
            'suhu_maksimal'   => 'Suhu maksimal',
            'lembap_minimal'  => 'Kelembapan minimal',
            'lembap_maksimal' => 'Kelembapan maksimal',
        ]);

        PengaturanBatasan::updateOrCreate(
            ['id_perangkat' => $p->id_perangkat],
            [
                'suhu_minimal'    => (float) $data['suhu_minimal'],
                'suhu_maksimal'   => (float) $data['suhu_maksimal'],
                'lembap_minimal'  => (float) $data['lembap_minimal'],
                'lembap_maksimal' => (float) $data['lembap_maksimal'],
            ]
        );

        // Teruskan ke ESP32 lewat MQTT agar buzzer ikut memakai batas baru
        $terkirim = $this->kirimBatasKeAlat($p->id_perangkat, $data);

        return back()->with('success', sprintf(
            'Ambang batas %s diperbarui: suhu %s–%s°C, kelembapan %s–%s%%.',
            $p->lokasi,
            (float) $data['suhu_minimal'], (float) $data['suhu_maksimal'],
            (float) $data['lembap_minimal'], (float) $data['lembap_maksimal']
        ) . ($terkirim
            ? ' Alat ikut diperbarui.'
            : ' Namun pengiriman ke alat gagal (cek koneksi MQTT).'));
    }

    // Kirim ambang batas ke ESP32 lewat MQTT.
    // Retained: ESP32 yang baru menyala tetap menerima nilai terakhir.
    // Format: {"smin":"15.0","smax":"30.0","kmin":"40.0","kmax":"60.0","ts":1763600000,"sig":"<hmac-sha256>"}
    // sig = HMAC-SHA256(secret, "{id}|{smin}|{smax}|{kmin}|{kmax}|{ts}")
    private function kirimBatasKeAlat(int $idPerangkat, array $d): bool
    {
        $c = config('mqtt');
        if (empty($c['host']) || empty($c['username']) || empty($c['prefix']) || empty($c['secret'])) {
            return false;
        }

        $f    = fn ($v) => number_format((float) $v, 1, '.', '');
        $smin = $f($d['suhu_minimal']);
        $smax = $f($d['suhu_maksimal']);
        $kmin = $f($d['lembap_minimal']);
        $kmax = $f($d['lembap_maksimal']);
        $ts   = time();
        $sig  = hash_hmac('sha256', "{$idPerangkat}|{$smin}|{$smax}|{$kmin}|{$kmax}|{$ts}", (string) $c['secret']);

        $muatan = json_encode([
            'smin' => $smin, 'smax' => $smax, 'kmin' => $kmin, 'kmax' => $kmax,
            'ts'   => $ts,   'sig'  => $sig,
        ]);

        try {
            $id   = 'lv-' . substr(sha1($c['prefix'] . 'batas'), 0, 12);
            $mqtt = new MqttClient($c['host'], $c['port'], $id, MqttClient::MQTT_3_1_1);
            $pengaturan = (new ConnectionSettings)
                ->setUseTls((bool) $c['tls'])
                ->setTlsVerifyPeer(true)
                ->setUsername($c['username'])
                ->setPassword($c['password'])
                ->setConnectTimeout(5);
            if (!empty($c['ca_file'])) {
                $pengaturan = $pengaturan->setTlsCertificateAuthorityFile($c['ca_file']);
            }
            $mqtt->connect($pengaturan, true);
            $mqtt->publish("{$c['prefix']}/batas/{$idPerangkat}", $muatan, 1, true);
            $mqtt->disconnect();
            return true;
        } catch (\Throwable $e) {
            report($e);
            return false;
        }
    }

    // Mendaftarkan perangkat sensor pertama (tanpa data contoh)
    public function buatPerangkat(Request $request)
    {
        if (Perangkat::exists()) {
            return redirect()->route('monitoring.index')->with('error', 'Perangkat sudah terdaftar.');
        }

        $data = $request->validate([
            'nama_perangkat' => ['required', 'string', 'max:100'],
            'lokasi'         => ['required', 'string', 'max:100'],
        ], [
            'nama_perangkat.required' => 'Nama perangkat wajib diisi.',
            'lokasi.required'         => 'Lokasi wajib diisi.',
        ]);

        $p = Perangkat::create([
            'nama_perangkat' => trim($data['nama_perangkat']),
            'lokasi'         => trim($data['lokasi']),
            'status'         => 'Aktif',
        ]);

        PengaturanBatasan::create([
            'id_perangkat'    => $p->id_perangkat,
            'suhu_minimal'    => 15.0,
            'suhu_maksimal'   => 30.0,
            'lembap_minimal'  => 40.0,
            'lembap_maksimal' => 60.0,
        ]);

        return redirect()->route('monitoring.index')->with('success',
            "Perangkat terdaftar dengan ID {$p->id_perangkat}. Pakai angka ini sebagai ID_PERANGKAT pada program ESP32 "
            . "(topik MQTT: .../sensor/{$p->id_perangkat}/data)."
        );
    }
}