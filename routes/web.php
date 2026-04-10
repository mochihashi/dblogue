<?php

use Illuminate\Support\Facades\Route;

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

// Route::get('/', function () {
//     return view('welcome');
// });

Auth::routes();

Route::get('/', [App\Http\Controllers\Home\HomeController::class, 'index'])->name('home.index');

Route::get('/error/expired', [App\Http\Controllers\Error\ErrorController::class, 'expired'])->name('error.expired');

function routeList($dir, $control, $class) {
    Route::get("/$dir", [$class, 'index'])->name("$control.index");
    Route::post("/$dir", [$class, 'index'])->name("$control.list");
    Route::get("/$dir/create", [$class, 'create'])->name("$control.create");
    Route::post("/$dir/confirm", [$class, 'confirm'])->name("$control.confirm");
    Route::post("/$dir/store", [$class, 'store'])->name("$control.store");
    Route::get("/$dir/show/{id}", [$class, 'show'])->name("$control.show");
    Route::get("/$dir/edit/{id}", [$class, 'edit'])->name("$control.edit");
    Route::post("/$dir/echo", [$class, 'echo'])->name("$control.echo");
    Route::post("/$dir/update", [$class, 'update'])->name("$control.update");
    Route::post("/$dir/delete", [$class, 'delete'])->name("$control.delete");
}
routeList('users', 'user', App\Http\Controllers\User\UserController::class);

routeList('tables', 'table', App\Http\Controllers\Table\TableController::class);

