<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('katalog.index');
});

require __DIR__.'/profil.php';
require __DIR__.'/katalog.php';
require __DIR__.'/transaksi.php';
