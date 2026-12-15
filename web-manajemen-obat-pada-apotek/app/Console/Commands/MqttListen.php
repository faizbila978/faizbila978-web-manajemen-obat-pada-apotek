<?php

namespace App\Console\Commands;

use App\Models\DataSensor;
use App\Models\Perangkat;
use Illuminate\Console\Command;
use PhpMqtt\Client\ConnectionSettings;
use PhpMqtt\Client\MqttClient;

class MqttListen extends Command
{
    protected $signature = 'mqtt:listen
                            {--kirim-uji= : Kirim satu data uji lalu berhenti, format suhu,kelembapan (mis. 24.5,55)}
                            {--id=1 : id_perangkat untuk data uji}';

    protected $description = 'Menerima data sensor dari broker MQTT dan menyimpannya ke tabel data_sensors';

    /** @var array<int,int> timestamp terakhir yang diterima per perangkat (mencegah data ulangan) */
    private array $terakhir = [];

    public function handle(): int
    {
        $c = config('mqtt');

        if (empty($c['host']) || empty($c['username']) || empty($c['password'])) {
            $this->error('MQTT_HOST, MQTT_USERNAME, dan MQTT_PASSWORD belum diisi di .env (broker private EMQX Cloud).');
            return self::FAILURE;
        }
        if (empty($c['prefix'])) {
            $this->error('MQTT_PREFIX belum diisi di .env (contoh: apotek57).');
            return self::FAILURE;
        }
        if (empty($c['secret'])) {
            $this->warn('MQTT_SECRET kosong: data TANPA tanda tangan ikut diterima. Isi MQTT_SECRET agar data palsu ditolak.');
        }

        if ($this->option('kirim-uji') !== null) {
            return $this->kirimUji($c);
        }

        while (true) { // otomatis menyambung ulang jika koneksi putus
            try {
                $mqtt = $this->klien($c, 'listener');
                $mqtt->connect($this->pengaturan($c), true);
                $this->info("Terhubung ke {$c['host']}:{$c['port']}. Menunggu data di {$c['prefix']}/sensor/+/data ...");

               $mqtt->subscribe("{$c['prefix']}/sensor/+/data", function (string $topik, string $pesan) use ($c) {
    try {
        $this->terima($topik, $pesan, $c);
    } catch (\Throwable $e) {
        $this->error(now()->format('H:i:s') . ' GAGAL: ' . $e->getMessage());
    }
}, 1);

                $mqtt->loop(true);
            } catch (\Throwable $e) {
                $this->error('Terputus: ' . $e->getMessage() . ' (mencoba lagi dalam 5 detik)');
                sleep(5);
            }
        }
    }

    private function klien(array $c, string $peran): MqttClient
    {
        // ID klien harus unik per koneksi; dibuat dari awalan topik
        $id = 'lv-' . substr(sha1($c['prefix'] . $peran), 0, 12);
        return new MqttClient($c['host'], $c['port'], $id, MqttClient::MQTT_3_1_1);
    }

    private function pengaturan(array $c): ConnectionSettings
    {
        $s = (new ConnectionSettings)
            ->setUseTls((bool) $c['tls'])
            ->setTlsVerifyPeer(true)
            ->setUsername($c['username'])
            ->setPassword($c['password'])
            ->setConnectTimeout(10)
            ->setKeepAliveInterval(60);

        // Sertifikat CA dari EMQX Cloud (Deployment Overview > CA Certificate)
        if (!empty($c['ca_file'])) {
            $s = $s->setTlsCertificateAuthorityFile($c['ca_file']);
        }

        return $s;
    }

    private function terima(string $topik, string $pesan, array $c): void
    {
        $this->line(now()->format('H:i:s') . " pesan masuk: {$topik}"); // bukti pesan benar-benar sampai

        $hasil = $this->periksaPesan($topik, $pesan, $c);
        if (is_string($hasil)) {
            $this->warn(now()->format('H:i:s') . " ditolak: {$hasil}");
            return;
        }

        $p = Perangkat::find($hasil['id']);
        if (!$p || $p->status !== 'Aktif') {
            $this->warn(now()->format('H:i:s') . " ditolak: perangkat {$hasil['id']} tidak ada atau tidak aktif");
            return;
        }

        DataSensor::create([
            'id_perangkat' => $p->id_perangkat,
            'suhu'         => $hasil['suhu'],
            'kelembapan'   => $hasil['kelembapan'],
            'waktu_catat'  => now(), // jam server, bukan jam perangkat
        ]);

        $this->line(now()->format('H:i:s') . " tersimpan: {$p->lokasi} {$hasil['suhu']}°C / {$hasil['kelembapan']}%");
    }

    /**
     * Memeriksa satu pesan. Mengembalikan array data yang valid, atau string alasan penolakan.
     * (Murni PHP tanpa database agar mudah diuji.)
     *
     * Format pesan: {"s":"24.5","k":"55.2","ts":1763600000,"sig":"<hmac-sha256>"}
     * sig = HMAC-SHA256(secret, "{id}|{s}|{k}|{ts}")
     */
    private function periksaPesan(string $topik, string $pesan, array $c): array|string
    {
        $awal = preg_quote((string) $c['prefix'], '#');
        if (!preg_match("#^{$awal}/sensor/(\\d+)/data$#", $topik, $m)) {
            return 'topik tidak dikenal';
        }
        $id = (int) $m[1];

        $d = json_decode($pesan, true);
        if (!is_array($d)) {
            return 'isi pesan bukan JSON';
        }

        $suhuTeks = isset($d['s']) ? (string) $d['s'] : '';
        $lembapTeks = isset($d['k']) ? (string) $d['k'] : '';
        if (!is_numeric($suhuTeks) || !is_numeric($lembapTeks)) {
            return 'suhu/kelembapan bukan angka';
        }

        $suhu = (float) $suhuTeks;
        $lembap = (float) $lembapTeks;
        if ($suhu < -40 || $suhu > 85 || $lembap < 0 || $lembap > 100) {
            return 'nilai di luar jangkauan sensor';
        }

        if (!empty($c['secret'])) {
            $ts = (int) ($d['ts'] ?? 0);
            $sig = (string) ($d['sig'] ?? '');
            $benar = hash_hmac('sha256', "{$id}|{$suhuTeks}|{$lembapTeks}|{$ts}", (string) $c['secret']);

            if ($sig === '' || !hash_equals($benar, $sig)) {
                return 'tanda tangan tidak cocok';
            }
            if (abs(time() - $ts) > 300) {
                return 'data kedaluwarsa (jam perangkat tidak sinkron?)';
            }
            if ($ts <= ($this->terakhir[$id] ?? 0)) {
                return 'data ulangan';
            }
            $this->terakhir[$id] = $ts;
        }

        return ['id' => $id, 'suhu' => $suhu, 'kelembapan' => $lembap];
    }

    // Untuk menguji tanpa ESP32: php artisan mqtt:listen --kirim-uji=24.5,55 --id=1
    private function kirimUji(array $c): int
    {
        [$s, $k] = array_pad(array_map('trim', explode(',', (string) $this->option('kirim-uji'))), 2, '');
        if (!is_numeric($s) || !is_numeric($k)) {
            $this->error('Format salah. Contoh: --kirim-uji=24.5,55');
            return self::FAILURE;
        }

        $id = (int) $this->option('id');
        $suhuTeks = number_format((float) $s, 1, '.', '');
        $lembapTeks = number_format((float) $k, 1, '.', '');
        $ts = time();

        $muatan = ['s' => $suhuTeks, 'k' => $lembapTeks, 'ts' => $ts];
        if (!empty($c['secret'])) {
            $muatan['sig'] = hash_hmac('sha256', "{$id}|{$suhuTeks}|{$lembapTeks}|{$ts}", (string) $c['secret']);
        }

        $mqtt = $this->klien($c, 'uji');
        $mqtt->connect($this->pengaturan($c), true);
        $mqtt->publish("{$c['prefix']}/sensor/{$id}/data", json_encode($muatan), 1);
        $mqtt->disconnect();

        $this->info("Data uji terkirim ke {$c['prefix']}/sensor/{$id}/data: {$suhuTeks}°C / {$lembapTeks}%");
        $this->line('Jika mqtt:listen sedang berjalan di terminal lain, datanya akan muncul di sana.');
        return self::SUCCESS;
    }
}