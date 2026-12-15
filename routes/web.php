<?php

use App\Http\Controllers\BeritaController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MahasiswaController;


Route::get('/', function () {
    return view('Home',[
        "title"=> "Home",
    ]);

});


Route::get('/contact', function () {
    return view('Contact', [
        "title"=> "Contact",
    ]);

});

Route::get('/profile', function () {
    return view('Profile', [
        "title"=> "Profile",
        "name" => "viky",
        "nim" =>13242520051,
        "prodi" => "Teknologi Informasi",
        "gambar"    => "Eisa1.jpg",
    ]);
    
});



Route::get('/berita', [BeritaController::class, 'tampilBerita']);


Route::get('/berita/{slug}', [BeritaController::class, 'getBerita']); 
     
 Route::get('/mahasiswa', [MahasiswaController::class, 'index'])->name('mahasiswa');   

 Route::get('/tambahmahasiswa', [MahasiswaController::class, 'tambahmahasiswa'])->name('tambahmahasiswa'); 

 Route::post('/insertmahasiswa', [MahasiswaController::class, 'insertmahasiswa'])->name('insertmahasiswa');

 Route::get('/tampildata/{id}',[MahasiswaController::class, 'getMahasiswa'])->name('tampildata');

Route::put('/editdata/{id}', [MahasiswaController::class, 'editdata'])->name('editdata');

Route::get('/hapusdata/{id}', [MahasiswaController::class, 'hapusdata'])->name('hapusdata');
