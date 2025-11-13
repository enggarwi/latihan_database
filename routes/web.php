<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MenuController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('menus.index'); // Mengarahkan root ke index menu
});

// Route Resource untuk semua fungsi CRUD
Route::resource('menus', MenuController::class);