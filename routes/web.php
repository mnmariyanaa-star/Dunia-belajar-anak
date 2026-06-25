<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');
Route::view('/kategori', 'kategori')->name('kategori');

Route::view('/materi/huruf', 'materi.huruf')->name('materi.huruf');
Route::view('/materi/angka', 'materi.angka')->name('materi.angka');
Route::view('/materi/warna', 'materi.warna')->name('materi.warna');
Route::view('/materi/hewan', 'materi.hewan')->name('materi.hewan');
Route::view('/materi/matematika', 'materi.matematika')->name('materi.matematika');
Route::view('/materi/english', 'materi.english')->name('materi.english');

Route::view('/game/kodok', 'game.kodok')->name('game.kodok');
Route::view('/kuis', 'kuis')->name('kuis');