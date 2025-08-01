<?php

use App\Http\Controllers\DataControlleer;
use App\Http\Controllers\LaporanControlleer;
use App\Http\Controllers\StudentController;
use Faker\Guesser\Name;
use Illuminate\Support\Facades\Route;
use Symfony\Component\HttpKernel\DataCollector\DataCollector;

Route::get('/', [StudentController::class, 'index'])->name('/');
Route::get('/laporan', [LaporanControlleer::class, 'index'])->name('laporan');
Route::get('/data', [DataControlleer::class, 'index'])->name('data');

Route::get('/nilai', function () {
    return view('Nilai', ['title' => 'Nilai']);
})->name('nilai');



Route::get('/kelas', function () {
    return view('kelas', ['title' => 'Kelas']);
})->name('kelas');

// Route::get('/laporan', function () {
//     return view('laporan', ['title' => 'Laporan']);
// })->name('laporan');
