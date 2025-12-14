<?php

use App\Http\Controllers\PengajuanGadaiController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Models\PengajuanGadai;
use App\Http\Controllers\PengajuanPengembalianController;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/logout', [UserController::class, 'logout'])->name('logout');

Route::middleware('isGuest')->group(function () {
    Route::prefix('auth')->name('auth.')->group(function () {
        Route::get('/signup', function () {
            return view('auth.signup');
        })->name('signup');

        Route::get('/login', function () {
            return view('auth.login');
        })->name('login');
    });

    Route::post('/signup', [UserController::class, 'register'])->name('signup_sendData');
    Route::post('/auth', [UserController::class, 'authentication'])->name('auth');
});


Route::prefix('users')->name('user.')->group(function () {
    Route::prefix('/ajukan_gadai')->name('ajukan_gadai.')->group(function () {
        Route::get('/index', [PengajuanGadaiController::class, 'index'])->name('index');
        Route::get('/create', [PengajuanGadaiController::class, 'create'])->name('create');
        Route::post('/store', [PengajuanGadaiController::class, 'store'])->name('store');
        Route::get('/edit/{id}', [PengajuanGadaiController::class, 'edit'])->name('edit');
        Route::put('/update/{id}', [PengajuanGadaiController::class, 'update'])->name('update');
        Route::delete('/delete/{id}', [PengajuanGadaiController::class, 'destroy'])->name('delete');
    });
    Route::prefix('/notifikasi')->name('notifikasi.')->group(function () {});
});


Route::middleware('isStaff')->prefix('staff')->name('staff.')->group(function () {
    //dashboard
    Route::get('/dashboard', function () {
        return view('staff.dashboard');
    })->name('dashboard');


    //data nasabah
    Route::prefix('dataNasabah')->name('dataNasabah.')->group(function () {
        Route::get('/index', [UserController::class, 'index'])->name('index');
        Route::get('/create', [UserController::class, 'create'])->name('create');
        Route::post('/store', [UserController::class, 'store'])->name('store');
        Route::get('/edit/{id}', [UserController::class, 'edit'])->name('edit');
        Route::put('/update/{id}', [UserController::class, 'update'])->name('update');
        Route::delete('/delete/{id}', [UserController::class, 'destroy'])->name('delete');
        Route::get('/trash', [UserController::class, 'trash'])->name('trash');
        Route::patch('/restore/{id}', [UserController::class, 'restore'])->name('restore');
        Route::delete('/delete-permanent/{id}', [UserController::class, 'deletePermanent'])->name('deletePermanent');
        Route::get('/export', [UserController::class, 'export'])->name('export');
    });

    Route::prefix('/pengajuanGadai')->name('pengajuanGadai.')->group(function () {
        Route::get('/index', [PengajuanGadaiController::class, 'pengajuanGadai'])->name('index');
        Route::post('/terima/{id}', [PengajuanGadaiController::class, 'terima'])->name('terima');
        Route::post('/tolak/{id}', [PengajuanGadaiController::class, 'tolak'])->name('tolak');
        Route::delete('/delete/{id}', [PengajuanGadaiController::class, 'delete'])->name('delete');
        Route::get('/respon', [PengajuanGadaiController::class, 'seeResponse'])->name('response');
        Route::put('/updateRespon/{id}', [PengajuanGadaiController::class, 'updateRespone'])->name('updateRespon');
        Route::get('/edit/{id}', [PengajuanGadaiController::class, 'editPengajuan'])->name('edit');
        Route::put('/update/{id}', [PengajuanGadaiController::class, 'updatePengajuan'])->name('update');
        Route::get('/export-excel', [PengajuanGadaiController::class, 'exportExcel'])->name('exportExcel');
    });
});

Route::middleware('isAdmin')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');

    Route::prefix('/user')->name('user.')->group(function () {
        Route::get('/index', [UserController::class, 'dataUser'])->name('index');
        Route::get('/create', [UserController::class, 'tambah'])->name('create');
        Route::post('/store', [UserController::class, 'kirim'])->name('store');
        Route::get('/edit/{id}', [UserController::class, 'editData'])->name('edit');
        Route::put('/update/{id}', [UserController::class, 'updateData'])->name('update');
        Route::delete('/delete/{id}', [UserController::class, 'delete'])->name('delete');
        Route::get('/export', [UserController::class, 'export'])->name('export');
        Route::get('/trash', [UserController::class, 'sampah'])->name('trash');
        Route::patch('/restore/{id}', [UserController::class, 'kembalikan'])->name('restore');
        Route::delete('/delete-permanent/{id}', [UserController::class, 'hapusPermanent'])->name('deletePermanent');
    });

    Route::prefix('/respon')->name('respon.')->group(function () {
        Route::get('/index', [PengajuanGadaiController::class, 'dataRespon'])->name('index');
        Route::get('/export-excel', [PengajuanGadaiController::class, 'exportExcel'])->name('exportExcel');
        Route::get('/admin/respon/export/pdf', [PengajuanGadaiController::class, 'exportPdf'])->name('exportPdf');
    });
});
