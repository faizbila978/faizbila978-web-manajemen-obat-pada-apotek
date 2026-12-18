<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/sensor', function (Request $request) {
    $data = $request->validate([
        'suhu' => 'required|numeric',
        'kelembapan' => 'required|numeric',
    ]);

    // simpan $data ke database, sama seperti di command listener

    return response()->json(['ok' => true]);
});