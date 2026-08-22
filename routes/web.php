<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/birthday', function () {
    return view('birthday', [
        'name' => 'Maria Chatrin Bunaen', // Ganti dengan nama pasangan
        'age' => 25,       // Umur
        'message' => 'Selamat ulang tahun yang ke-25 ya! Semoga makin menggemaskan, sehat selalu, dan semua cita-citamu tercapai. Terima Kasih sudah bertahan sampai sejauh ini! 💖🌸'
    ]);
});
