<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Struk {{ $penjualan->no_transaksi }}</title>
<style>
    @page { margin: 0; }
    * { margin: 0; padding: 0; box-sizing: border-box; }
    /* Kertas 58mm, area cetak efektif sekitar 48mm */
    body { width: 48mm; font-family: 'Courier New', monospace; font-size: 11px; line-height: 1.3; color: #000; background: #fff; padding: 2mm 0 6mm; }
    .tengah { text-align: center; }
    .tebal { font-weight: bold; }
    hr { border: 0; border-top: 1px dashed #000; margin: 4px 0; }
    .baris { display: flex; justify-content: space-between; gap: 4px; }
    .nama { overflow-wrap: anywhere; }
</style>
</head>
<body>
@php $rp = fn ($n) => number_format((float) $n, 0, ',', '.'); @endphp

<div class="tengah tebal">{{ config('app.name') }}</div>
<div class="tengah">Alamat apotek Anda</div>
<hr>
<div>{{ $penjualan->no_transaksi }}</div>
<div>{{ $penjualan->tgl_transaksi->format('d/m/Y H:i') }}</div>
<hr>
@foreach ($penjualan->details as $d)
    <div class="nama">{{ $d->nama_obat }}</div>
    <div class="baris"><span>{{ $d->jumlah }} x {{ $rp($d->harga) }}</span><span>{{ $rp($d->subtotal) }}</span></div>
@endforeach
<hr>
<div class="baris tebal"><span>TOTAL</span><span>{{ $rp($penjualan->total) }}</span></div>
<div class="baris"><span>{{ $penjualan->metode_bayar }}</span><span>{{ $rp($penjualan->dibayar) }}</span></div>
<div class="baris"><span>Kembali</span><span>{{ $rp($penjualan->kembalian) }}</span></div>
<hr>
<div class="tengah">Terima kasih<br>Semoga lekas sembuh</div>

<script>
    window.addEventListener('load', () => window.print());
</script>
</body>
</html>
