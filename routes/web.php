<?php

use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;


use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ResetPassword;
use App\Http\Controllers\Auth\ChangePassword;
use App\Http\Controllers\Auth\ResetPasswordLogin;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RadnikController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\TagController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\MenadzerOdeljenjaController;
use App\Http\Controllers\ZahtevController;
use App\Http\Controllers\OdgovornoLiceController;
use Illuminate\Support\Facades\Artisan;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Artisan::call('storage:link');

Route::get('/login', [LoginController::class, 'show'])->middleware('guest')->name('login');
Route::post('/login', [LoginController::class, 'login'])->middleware('guest')->name('login.perform');

Route::get('/reset-password', [ResetPassword::class, 'show'])->middleware('guest')->name('reset-password');
Route::post('/reset-password', [ResetPassword::class, 'send'])->middleware('guest')->name('reset.perform');

Route::get('/reset-password-login', [ResetPasswordLogin::class, 'show'])->middleware('guest')->name('reset-password-login');
Route::get('/link-expires', [ResetPasswordLogin::class, 'expire'])->middleware('guest')->name('reset-password-login.expire');
Route::post('/reset-password-login', [ResetPasswordLogin::class, 'update'])->middleware('guest')->name('reset-password-login.perform');


Route::group(['middleware' => 'auth'], function () {

    Route::controller(ProfileController::class)->group(function(){
        Route::get('/profil-info/{sifra_radnika}', [ProfileController::class, 'show'])->name('profil-info');
        Route::get('raspolozivo-dana', [ProfileController::class, 'raspolozivoDana'])->name('raspolozivo-dana');
        Route::get('odabrano-dana', [ProfileController::class, 'odabranoDana'])->name('odabrano-dana');
        Route::get('/profil-dokumenti/{sifra_radnika}',[ProfileController::class, 'dokumenti'])->name('profil-dokumenti');
        Route::post('/profil-dokumenti-download/{file}',[ProfileController::class, 'preuzmiFajl'])->name('profil-dokument-download');
        Route::post('/profil-dokumenti-preview/{file}',[ProfileController::class, 'pogledajFajl'])->name('profil-dokument-preview');
        // Route::get('/profil-bilans/{sifra_radnika}',[ProfileController::class, 'bilans'])->name('profil-bilans');
        Route::get('/profil-zahtevi/{sifra_radnika}',[ProfileController::class, 'zahtevi'])->name('profil-zahtevi');
        Route::get('/profil-istorija/{sifra_radnika}',[ProfileController::class, 'istorija'])->name('profil-istorija');
        Route::post('/profil-upload-image',[ProfileController::class, 'uploadImage'])->name('profil-upload-image');
        Route::patch('/profil-info/lozinka-reset/{sifra_radnika}',[ProfileController::class, 'resetLozinka'])->name('profil-lozinka-reset');
        // Route::post('/radnik-profil', [ProfileController::class, 'update'])->name('user-profile.perform');
    });

    // Route::controller(UserController::class)->group(function() {
    //     Route::get('/user-management', 'index')->name('user-management');
    //     Route::get('/user-management/new', 'create')->name('user-new');
    //     Route::post('/user-management/new', 'store')->name('user-new.store');
    //     Route::get('/user-management/edit/{id}', 'edit')->name('user-edit');
    //     Route::post('/user-management/edit/{id}', 'update')->name('user-edit.update');
    //     Route::post('/user-delete/{id}', 'destroy')->name('user-destroy');
    // });

    Route::controller(ZahtevController::class)->group(function(){
        Route::get('radnik-zahtev', 'index')->name('radnik-zahtev');
        Route::get('radnik-zahtev/nov/{sifra_radnika}', 'create')->name('radnik-zahtev.create');
        Route::post('radnik-zahtev/nov', 'store')->name('radnik-zahtev.store');
        Route::get('radnik-zahtev/izmeni/{id}', 'edit')->name('radnik-zahtev-edit');
        Route::patch('radnik-zahtev/izmeni/{id}', 'update')->name('radnik-zahtev-update');
        // Route::patch('radnik-zahtev/izmeni-status/{id}', 'updateStatus')->name('radnik-zahtev-status');
        Route::delete('radnik-zahtev-obrisi/{id}', 'destroy')->name('radnik-zahtev.destroy');
    });

    Route::controller(RadnikController::class)->group(function(){
        Route::get('/radnik-management', 'index')->name('radnik-management');
    });

    Route::controller(MenadzerOdeljenjaController::class)->group(function(){
        Route::get('/menadzer-odeljenja', 'index')->name('menadzer-odeljenja');
        Route::get('/menadzer-odeljenja/izmeni/{id}', 'edit')->name('menadzer-izmeni');
        Route::patch('/menadzer-odeljenja/izmeni/{id}', 'update')->name('menadzer-izmeni.update');
        Route::patch('/menadzer-odeljenja/obrisi/{id}', 'destroy')->name('menadzer-izmeni-obrisi');
    });

    Route::controller(OdgovornoLiceController::class)->group(function(){
        Route::post('odgovorno-lice/novi', 'store')->name('odgovorno-lice.store');
        Route::get('odgovorno-lice/novi/{sifra_radnika}', 'create')->name('odgovorno-lice.create');
        Route::get('odgovorno-lice/izmeni/{sifra_radnika}', 'edit')->name('odgovorno-lice.edit');
        Route::patch('odgovorno-lice/izmeni/{sifra_radnika}', 'update')->name('odgovorno-lice.update');
        Route::delete('odgovorno-lice/obrisi/{id}', 'destroy')->name('odgovorno-lice.obrisi');
    });

    Route::controller(AdminController::class)->group(function(){
        Route::get('/admin-management', 'index')->name('admin-management');
        Route::patch('/admin-management/obrisi/{id}', 'destroy')->name('admin-management-obrisi');
        Route::patch('/admin-management/nov', 'store')->name('admin-management-snimi');
        Route::get('/admin-management/nov', 'create')->name('admin-management-nov');
    });

    Route::controller(RoleController::class)->group(function() {
        Route::get('/role-management', 'index')->name('role-management');
        Route::get('/role-management/new', 'create')->name('role-new');
        Route::post('/role-management/new', 'store')->name('role-new.store');
        Route::get('/role-management/edit/{id}', 'edit')->name('role-edit');
        Route::post('/role-management/edit/{id}', 'update')->name('role-edit.update');
        Route::post('/role-delete/{id}', 'destroy')->name('role-destroy');
    });

    Route::get('/', function(){
        return redirect()->route('profil-info', auth()->user()->SIFRA_RADNIKA);
    });

    Route::post('logout', [LoginController::class, 'logout'])->name('logout');

    Route::get('change-password', [ChangePassword::class, 'show'])->name('change-password');
    // Route::get('change-password', [ChangePassword::class, 'getHashPass'])->name('change-password');
    Route::post('change-password', [ChangePassword::class, 'update'])->name('change.perform');

});
