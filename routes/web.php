<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\RolController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\AuditController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\PasswordController;

use App\Http\Controllers\SettingController;


Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

// Ruta después de login
Route::get('/home', [HomeController::class, 'index'])->name('home');

// Grupo protegido con auth
Route::group(['middleware' => ['auth']], function () {
    
    // Roles y usuarios
    Route::resource('roles', RolController::class);
    Route::resource('usuarios', UsuarioController::class);


    // Tickets
    Route::resource('tickets', TicketController::class);
    Route::post('/tickets/{ticket}/asignar', [TicketController::class, 'asignar'])->name('tickets.asignar');

    // Exportaciones
    
    
    Route::get('/export/tickets', [TicketController::class, 'exportar'])->name('exportar.tickets');
    

    Route::get('/export/usuarios', [UsuarioController::class, 'exportar'])->name('exportar.usuarios');
    Route::get('/export/auditorias', [ExportController::class, 'exportLogs'])->name('export.auditorias');

    // Auditorías
    Route::get('/audits', [AuditController::class, 'index'])->name('audits.index');

    // Cambio de contraseña
    Route::get('cambiar-password', [PasswordController::class, 'form'])->name('password.cambiar');
    Route::post('cambiar-password', [PasswordController::class, 'update'])->name('password.actualizar');


    
// Para editar perfil
Route::get('/profile/{id}/edit_profile', [UsuarioController::class, 'edit'])->name('profile.edit_profile');

});

Route::get('/tickets/{ticket}/auditoria', [TicketController::class, 'auditoria'])->name('tickets.auditorias_ticket');


Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
Route::post('/settings', [SettingController::class, 'store'])->name('settings.store');

