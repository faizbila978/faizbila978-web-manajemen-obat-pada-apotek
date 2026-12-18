<?php

namespace App\Http\Controllers;

use App\Models\DataSensor;
use App\Models\Perangkat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class SensorController extends Controller
{
    // ESP32 mengirim: {"s":"24.5","k":"55.2","ts":1763600000,"sig":"..."}
    // sig = HMAC-SHA256(MQTT_SECRET, "{id}|{s}|{k}|{ts}")
    public function simpan(Request $request, int $id)
    {
        $s = (string) $request->input('s');
        $k = (string) $request->input('k');

        if (!is_numeric($s) || !is_numeric($k) || $s < -40 || $s > 85 || $k < 0 || $k > 100) {
            return response()->json(['pesan' => 'suhu/kelembapan tidak valid'], 422);
        }

        $secret = (string) config('mqtt.secret');
        if ($secret !== '') {
            $ts = (int) $request->input('ts');
            $benar = hash_hmac('sha256', "{$id}|{$s}|{$k}|{$ts}", $secret);

            if (!hash_equals($benar, (string) $request->input('sig'))) {
                return response()->json(['pesan' => 'tanda tangan tidak cocok'], 401);
            }
            if (abs(time() - $ts) > 300) {
                return response()->json(['pesan' => 'jam perangkat tidak sinkron'], 422);
            }
            if ($ts <= Cache::get("sensor-ts-{$id}", 0)) {
                return response()->json(['pesan' => 'data ulangan'], 409);
            }
            Cache::put("sensor-ts-{$id}", $ts, 600);
        }

        $p = Perangkat::with('batasan')->find($id);
        if (!$p || $p->status !== 'Aktif') {
            return response()->json(['pesan' => 'perangkat tidak ada atau tidak aktif'], 404);
        }

        DataSensor::create([
            'id_perangkat' => $id,
            'suhu'         => (float) $s,
            'kelembapan'   => (float) $k,
            'waktu_catat'  => now(),
        ]);

        return response()->json($this->batas($p, $secret));
    }

    // Balasan berisi ambang batas terbaru, dipakai ESP32 untuk buzzer
    private function batas(Perangkat $p, string $secret): array
    {
        $b = $p->batasan;
        $f = fn ($v) => number_format((float) $v, 1, '.', '');

        $d = [
            'smin' => $f($b->suhu_minimal ?? 15),
            'smax' => $f($b->suhu_maksimal ?? 30),
            'kmin' => $f($b->lembap_minimal ?? 40),
            'kmax' => $f($b->lembap_maksimal ?? 60),
            'ts'   => time(),
        ];
        $d['sig'] = hash_hmac('sha256', "{$p->id_perangkat}|{$d['smin']}|{$d['smax']}|{$d['kmin']}|{$d['kmax']}|{$d['ts']}", $secret);

        return $d;
    }
}
